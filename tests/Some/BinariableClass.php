<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Some;

use PetrKnap\Binary\BinariableInterface;
use PetrKnap\Binary\BinariableTrait;

final class BinariableClass implements BinariableInterface
{
    use BinariableTrait;

    public const DATA = b'binary';

    public function toBinary(): string
    {
        return self::DATA;
    }
}
