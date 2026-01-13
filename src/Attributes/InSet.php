<?php

declare(strict_types=1);

namespace CommitValidator\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class InSet
{
    /** @param list<string|int> $values */
    public function __construct(
        public array $values,
        public string $message = 'Invalid value.',
    ) {}
}
