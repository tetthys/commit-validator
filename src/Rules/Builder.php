<?php

declare(strict_types=1);

namespace CommitValidator\Rules;

final class Builder
{
    private RuleSet $set;

    public function __construct()
    {
        $this->set = new RuleSet();
    }

    public function required(string $message = 'This field is required.'): self
    {
        $this->set->add(new RequiredRule($message));
        return $this;
    }

    public function minLen(int $min, string $message = 'Too short.'): self
    {
        $this->set->add(new MinLenRule($min, $message));
        return $this;
    }

    public function maxLen(int $max, string $message = 'Too long.'): self
    {
        $this->set->add(new MaxLenRule($max, $message));
        return $this;
    }

    public function regex(string $pattern, string $message = 'Invalid format.'): self
    {
        $this->set->add(new RegexRule($pattern, $message));
        return $this;
    }

    /** @param list<string|int> $values */
    public function inSet(array $values, string $message = 'Invalid value.'): self
    {
        $this->set->add(new InSetRule($values, $message));
        return $this;
    }

    public function count(?int $min = null, ?int $max = null, string $message = 'Invalid item count.'): self
    {
        $this->set->add(new CountRule($min, $max, $message));
        return $this;
    }

    public function build(): RuleSet
    {
        return $this->set;
    }
}
