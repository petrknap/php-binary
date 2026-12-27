<?php

declare(strict_types=1);

namespace PetrKnap\Binary;

use PHPUnit\Framework\Attributes\DataProvider;

final class BinariableTest extends TestCase
{
    public function testStringConversionWorks(): void
    {
        self::assertBinarySame(
            Some\BinariableClass::DATA,
            (string) new Some\BinariableClass(),
        );
    }

    public function testStringConversionTriggersNotice(): void
    {
        $notices = [];
        set_error_handler(static function (int $severity, string $message) use (&$notices): bool {
            if ($severity === E_USER_NOTICE) {
                $notices[] = $message;
                return true;
            }
            return false;
        });

        try {
            (string) new Some\BinariableClass();
        } finally {
            restore_error_handler();
        }

        self::assertSame(
            [sprintf(
                'String conversion of %s via __toString() returned %d binary bytes',
                Some\BinariableClass::class,
                strlen(Some\BinariableClass::DATA),
            )],
            $notices,
        );
    }

    public function testStringComparisonWorks(): void
    {
        self::assertTrue(Some\BinariableClass::DATA == new Some\BinariableClass());
    }

    #[DataProvider('unionTypeDataProvider')]
    public function testConversionHelperWorks(BinariableInterface|string $data): void
    {
        self::assertBinarySame(
            Some\BinariableClass::DATA,
            Binary::asBinary($data),
        );
    }

    public static function unionTypeDataProvider(): array
    {
        $instance = new Some\BinariableClass();
        return [
            BinariableInterface::class => [$instance],
            'binary' => [$instance->toBinary()],
        ];
    }
}
