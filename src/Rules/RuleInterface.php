<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

use CommitValidator\Result;

interface RuleInterface
{
    public function validate(mixed $value, string $path, Result $result): void;
}
