<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class MinLenRule implements RuleInterface
{
    public function __construct(private int $min, private string $message) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) return;
        if (!is_string($value)) return;

        if (mb_strlen($value) < $this->min) {
            $result->add($path, ErrorCode::Length, $this->message);
        }
    }
}
