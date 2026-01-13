<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class RequiredRule implements RuleInterface
{
    public function __construct(private string $message) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) {
            $result->add($path, ErrorCode::Required, $this->message);
            return;
        }

        if (is_string($value) && trim($value) === '') {
            $result->add($path, ErrorCode::Required, $this->message);
        }
    }
}
