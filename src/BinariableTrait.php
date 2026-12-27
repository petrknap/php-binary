<?php

declare(strict_types=1);

namespace PetrKnap\Binary;

/**
 * @require-implements BinariableInterface
 */
trait BinariableTrait
{
    /**
     * @note unfortunately PHP uses string for binary data, so the magic clashes
     */
    public function __toString(): string
    {
        $binary = $this->toBinary();
        trigger_error(
            sprintf(
                'String conversion of %s via __toString() returned %d binary bytes',
                static::class,
                (new Byter())->size($binary),
            ),
            error_level: E_USER_NOTICE,
        );
        return $binary;
    }
}
