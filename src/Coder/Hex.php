<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Coder;

use PetrKnap\Optional\Optional;

/**
 * @see bin2hex()
 * @see hex2bin()
 */
final class Hex extends Coder
{
    protected function doEncode(string $decoded): string
    {
        return bin2hex($decoded);
    }

    protected function doDecode(string $encoded): string
    {
        return Optional::ofFalsable(hex2bin($encoded))->orElseThrow(
            static fn () => new Exception\CoderCouldNotDecodeData($encoded, reason: 'hex2bin(%s) failed'),
        );
    }
}
