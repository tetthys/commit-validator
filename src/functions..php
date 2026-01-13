<?php

declare(strict_types=1);

namespace CommitValidator;

use CommitValidator\Rules\Builder;

function v(): Builder
{
    return new Builder();
}
