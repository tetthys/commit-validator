<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class CountRule implements RuleInterface
{
    public function __construct(
        private ?int $min = null,
        private ?int $max = null,
        private string $message = 'Invalid item count.',
    ) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) return;

        if (!is_array($value)) {
            $result->add($path, ErrorCode::Type, 'Must be an array.');
            return;
        }

        $count = count($value);

        if ($this->min !== null && $count < $this->min) {
            $result->add($path, ErrorCode::Min, $this->message);
        }

        if ($this->max !== null && $count > $this->max) {
            $result->add($path, ErrorCode::Max, $this->message);
        }
    }
}
