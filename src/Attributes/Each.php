<?php

declare(strict_types=1);

namespace CommitValidator\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Each
{
    /** @param class-string $dtoClass */
    public function __construct(
        public string $dtoClass,
        public string $message = 'Invalid array item.',
    ) {}
}
