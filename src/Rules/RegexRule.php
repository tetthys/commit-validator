<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class RegexRule implements RuleInterface
{
    public function __construct(private string $pattern, private string $message) {}

    public function validate(mixed $value, string $path, Result $result): void
    {
        if ($value === null) return;
        if (!is_string($value)) return;

        // Treat invalid pattern as programmer misconfiguration
        if (@preg_match($this->pattern, '') === false) {
            $result->add($path, ErrorCode::Custom, 'Validator misconfigured (invalid regex).');
            return;
        }

        if (preg_match($this->pattern, $value) !== 1) {
            $result->add($path, ErrorCode::Regex, $this->message);
        }
    }
}
