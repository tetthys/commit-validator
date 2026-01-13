<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\Result;

final class RuleSet implements RuleInterface
{
    /** @var list<RuleInterface> */
    private array $rules = [];

    public function add(RuleInterface $rule): self
    {
        $this->rules[] = $rule;
        return $this;
    }

    public function validate(mixed $value, string $path, Result $result): void
    {
        foreach ($this->rules as $rule) {
            $rule->validate($value, $path, $result);
        }
    }
}
