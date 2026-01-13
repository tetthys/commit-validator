<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class MaxLenRule implements RuleInterface
{
    public function __construct(private int $max, private string $message) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) return;
        if (!is_string($value)) return;

        if (mb_strlen($value) > $this->max) {
            $result->add($path, ErrorCode::Length, $this->message);
        }
    }
}
