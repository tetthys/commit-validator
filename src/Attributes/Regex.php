<?php

declare(strict_types=1);

namespace CommitValidator\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Regex
{
    public function __construct(
        public string $pattern,
        public string $message = 'Invalid format.',
    ) {}
}
