<?php

declare(strict_types=1);

namespace CommitValidator\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Count
{
    public function __construct(
        public ?int $min = null,
        public ?int $max = null,
        public string $message = 'Invalid item count.',
    ) {}
}
