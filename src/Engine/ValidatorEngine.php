<?php

declare(strict_types=1);

namespace CommitValidator\Engine;

use CommitValidator\Attributes\Each;
use CommitValidator\Attributes\Nested;
use CommitValidator\ErrorCode;
use CommitValidator\Result;

final readonly class ValidatorEngine
{
    public function __construct(
        private AttributeReader $reader = new AttributeReader(),
    ) {}

    public function validate(object $dto, string $pathPrefix = ''): Result
    {
        $result = Result::ok();

        // Validate attribute rules on direct properties
        $rulesMap = $this->reader->rulesFor($dto::class);
        foreach ($rulesMap as $prop => $rules) {
            $value = $dto->{$prop} ?? null;
            $path  = $pathPrefix === '' ? $prop : "{$pathPrefix}.{$prop}";
            $rules->validate($value, $path, $result);
        }

        // Validate nested structures
        $meta = $this->reader->nestedMetaFor($dto::class);
        foreach ($meta as $prop => $attrInst) {
            $value = $dto->{$prop} ?? null;
            $path  = $pathPrefix === '' ? $prop : "{$pathPrefix}.{$prop}";

            if ($attrInst instanceof Nested) {
                if ($value === null) continue;

                if (!is_object($value) || !$value instanceof $attrInst->dtoClass) {
                    $result->add($path, ErrorCode::Nested, $attrInst->message);
                    continue;
                }

                $child = $this->validate($value, $path);
                $result->merge($child);
                continue;
            }

            if ($attrInst instanceof Each) {
                if ($value === null) continue;

                if (!is_array($value)) {
                    $result->add($path, ErrorCode::Each, $attrInst->message);
                    continue;
                }

                foreach ($value as $i => $item) {
                    $itemPath = "{$path}.{$i}";

                    if (!is_object($item) || !$item instanceof $attrInst->dtoClass) {
                        $result->add($itemPath, ErrorCode::Each, $attrInst->message);
                        continue;
                    }

                    $child = $this->validate($item, $itemPath);
                    $result->merge($child);
                }
            }
        }

        return $result;
    }
}
