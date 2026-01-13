<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class InSetRule implements RuleInterface
{
    /** @param list<string|int> $values */
    public function __construct(private array $values, private string $message) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) return;

        foreach ($this->values as $allowed) {
            if ($value === $allowed) return;
        }

        $result->add($path, ErrorCode::InSet, $this->message);
    }
}
