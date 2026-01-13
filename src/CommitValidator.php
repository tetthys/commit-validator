<?php

declare(strict_types=1);

namespace CommitValidator;

use CommitValidator\Engine\ValidatorEngine;
use CommitValidator\Rules\RuleSet;

final class CommitValidator
{
    /** @var array<string, RuleSet> */
    private array $extra = [];

    private function __construct(
        private readonly string $dtoClass,
        private readonly ValidatorEngine $engine,
    ) {}

    /** @param class-string $dtoClass */
    public static function for(string $dtoClass): self
    {
        return new self($dtoClass, new ValidatorEngine());
    }

    public function with(string $property, RuleSet $rules): self
    {
        $clone = clone $this;
        $clone->extra[$property] = $rules;
        return $clone;
    }

    public function validate(object $dto): Result
    {
        // Validate DTO attributes
        $result = $this->engine->validate($dto);

        // Apply extra commit-time rules (DSL)
        foreach ($this->extra as $prop => $rules) {
            $value = $dto->{$prop} ?? null;
            $rules->validate($value, $prop, $result);
        }

        return $result;
    }
}
