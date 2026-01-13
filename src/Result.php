<?php

declare(strict_types=1);

namespace CommitValidator;

use JsonSerializable;

final class Result implements JsonSerializable
{
    /** @var array<string, list<array{code: ErrorCode, message: string}>> */
    private array $errors = [];

    public static function ok(): self
    {
        return new self();
    }

    public function add(string $path, ErrorCode $code, string $message): void
    {
        $this->errors[$path] ??= [];
        $this->errors[$path][] = ['code' => $code, 'message' => $message];
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string, list<array{code: ErrorCode, message: string}>> */
    public function errors(): array
    {
        return $this->errors;
    }

    public function merge(Result $other): void
    {
        foreach ($other->errors as $path => $errs) {
            $this->errors[$path] ??= [];
            array_push($this->errors[$path], ...$errs);
        }
    }

    public function jsonSerialize(): mixed
    {
        // Convert enums to scalar for JSON
        $out = [];
        foreach ($this->errors as $path => $errs) {
            foreach ($errs as $e) {
                $out[$path][] = ['code' => $e['code']->value, 'message' => $e['message']];
            }
        }
        return $out;
    }
}
