<?php

declare(strict_types=1);

namespace CommitValidator;

enum ErrorCode: string
{
    case Required = 'required';
    case Type     = 'type';
    case Length   = 'length';
    case Regex    = 'regex';
    case InSet    = 'in_set';
    case Min      = 'min';
    case Max      = 'max';
    case Nested   = 'nested';
    case Each     = 'each';
    case Custom   = 'custom';
}
