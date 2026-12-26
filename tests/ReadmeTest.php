<?php

declare(strict_types=1);

namespace PetrKnap\Binary;

use PetrKnap\Shorts\PhpUnit\MarkdownFileTestInterface;
use PetrKnap\Shorts\PhpUnit\MarkdownFileTestTrait;
use PHPUnit\Framework\TestCase;

class ReadmeTest extends TestCase implements MarkdownFileTestInterface
{
    use MarkdownFileTestTrait;

    public static function getPathToMarkdownFile(): string
    {
        return __DIR__ . '/../README.md';
    }

    public static function getExpectedOutputsOfPhpExamples(): iterable
    {
        return [
            'coder' => self::OUTPUT_IN_MARKDOWN,
            'serializer' => self::OUTPUT_IN_MARKDOWN,
            'self-serializer' => self::OUTPUT_IN_MARKDOWN,
            'byter' => self::OUTPUT_IN_MARKDOWN,
            'ascii' => '200' . Ascii::UNIT_SEPARATOR . 'EUR' . Ascii::UNIT_SEPARATOR . 'Maya Wilson' . Ascii::RECORD_SEPARATOR . '1600' . Ascii::UNIT_SEPARATOR . 'USD' . Ascii::UNIT_SEPARATOR . 'Quinton Rice',
        ];
    }
}
