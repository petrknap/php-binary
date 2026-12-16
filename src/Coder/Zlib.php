<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Coder;

use PetrKnap\HasRequirements\HasRequirements;
use PetrKnap\Optional\Optional;

/**
 * @see zlib_encode()
 * @see zlib_decode()
 */
final class Zlib extends Coder
{
    use HasRequirements;

    private int $encoding;
    private int|null $level;
    private int|null $maxLength;

    public function __construct()
    {
        self::checkRequirements(
            functions: [
                'zlib_encode',
                'zlib_decode',
            ],
            constants: [
                'ZLIB_ENCODING_RAW',
            ],
        );
    }

    public function encode(string $decoded, int|null $encoding = null, int|null $level = null): string
    {
        $this->encoding = $encoding ?? ZLIB_ENCODING_RAW;
        $this->level = $level;
        return parent::encode($decoded);
    }

    public function decode(string $encoded, int|null $maxLength = null): string
    {
        $this->maxLength = $maxLength;
        return parent::decode($encoded);
    }

    protected function doEncode(string $decoded): string
    {
        $encodeArgs = [
            'data' => $decoded,
            'encoding' => $this->encoding,
        ];
        if ($this->level !== null) {
            $encodeArgs['level'] = $this->level;
        }
        return Optional::ofFalsable(zlib_encode(...$encodeArgs))->orElseThrow(
            fn () => new Exception\CoderCouldNotEncodeData($decoded, reason: sprintf(
                'zlib_encode(data: %%s, encoding: %d, level: %s) failed',
                $this->encoding,
                $this->level ?? 'null',
            )),
        );
    }

    protected function doDecode(string $encoded): string
    {
        $decodeArgs = [
            'data' => $encoded,
        ];
        if ($this->maxLength !== null) {
            $decodeArgs['max_length'] = $this->maxLength;
        }
        return Optional::ofFalsable(zlib_decode(...$decodeArgs))->orElseThrow(
            fn () => new Exception\CoderCouldNotDecodeData($encoded, reason: sprintf(
                'zlib_decode(data: %%s, max_length: %s) failed',
                $this->maxLength ?? 'null',
            )),
        );
    }
}
