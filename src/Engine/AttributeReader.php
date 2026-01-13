<?php

declare(strict_types=1);

namespace CommitValidator\Engine;

use CommitValidator\Attributes\Count;
use CommitValidator\Attributes\Each;
use CommitValidator\Attributes\InSet;
use CommitValidator\Attributes\Length;
use CommitValidator\Attributes\Nested;
use CommitValidator\Attributes\Regex;
use CommitValidator\Attributes\Required;
use CommitValidator\Rules\CountRule;
use CommitValidator\Rules\InSetRule;
use CommitValidator\Rules\MaxLenRule;
use CommitValidator\Rules\MinLenRule;
use CommitValidator\Rules\RegexRule;
use CommitValidator\Rules\RequiredRule;
use CommitValidator\Rules\RuleSet;
use ReflectionClass;
use ReflectionProperty;

final class AttributeReader
{
    /** @var array<class-string, array<string, RuleSet>> */
    private static array $rulesCache = [];

    /** @var array<class-string, array<string, Nested|Each>> */
    private static array $nestedCache = [];

    /**
     * @param class-string $dtoClass
     * @return array<string, RuleSet>
     */
    public function rulesFor(string $dtoClass): array
    {
        if (isset(self::$rulesCache[$dtoClass])) {
            return self::$rulesCache[$dtoClass];
        }

        $ref = new ReflectionClass($dtoClass);
        $map = [];

        foreach ($ref->getProperties(ReflectionProperty::IS_PUBLIC) as $prop) {
            $set = new RuleSet();

            foreach ($prop->getAttributes() as $attr) {
                $name = $attr->getName();

                if ($name === Required::class) {
                    $inst = $attr->newInstance();
                    $set->add(new RequiredRule($inst->message));
                    continue;
                }

                if ($name === Length::class) {
                    $inst = $attr->newInstance();
                    if ($inst->min !== null) $set->add(new MinLenRule($inst->min, $inst->message));
                    if ($inst->max !== null) $set->add(new MaxLenRule($inst->max, $inst->message));
                    continue;
                }

                if ($name === Regex::class) {
                    $inst = $attr->newInstance();
                    $set->add(new RegexRule($inst->pattern, $inst->message));
                    continue;
                }

                if ($name === InSet::class) {
                    $inst = $attr->newInstance();
                    $set->add(new InSetRule($inst->values, $inst->message));
                    continue;
                }

                if ($name === Count::class) {
                    $inst = $attr->newInstance();
                    $set->add(new CountRule($inst->min, $inst->max, $inst->message));
                    continue;
                }

                // Nested/Each are handled in ValidatorEngine (recursive).
            }

            $map[$prop->getName()] = $set;
        }

        return self::$rulesCache[$dtoClass] = $map;
    }

    /**
     * @param class-string $dtoClass
     * @return array<string, Nested|Each> property => attribute instance
     */
    public function nestedMetaFor(string $dtoClass): array
    {
        if (isset(self::$nestedCache[$dtoClass])) {
            return self::$nestedCache[$dtoClass];
        }

        $ref = new ReflectionClass($dtoClass);
        $out = [];

        foreach ($ref->getProperties(ReflectionProperty::IS_PUBLIC) as $prop) {
            foreach ($prop->getAttributes() as $attr) {
                $name = $attr->getName();
                if ($name === Nested::class || $name === Each::class) {
                    $out[$prop->getName()] = $attr->newInstance();
                }
            }
        }

        return self::$nestedCache[$dtoClass] = $out;
    }
}
