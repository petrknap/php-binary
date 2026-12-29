<?php

declare(strict_types=1);

namespace PetrKnap\Binary;

final class Binary
{
    public static function encode(string $data): Encoder
    {
        return new Encoder($data);
    }

    public static function decode(string $data): Decoder
    {
        return new Decoder($data);
    }

    /**
     * @see Serializer::serialize()
     */
    public static function serialize(mixed $data): string
    {
        return (new Serializer())->serialize(serializable: $data);
    }

    /**
     * @see Serializer::unserialize()
     */
    public static function unserialize(string $data): mixed
    {
        return (new Serializer())->unserialize(serialized: $data);
    }

    /**
     * @see Serializer\OneWaySelfSerializerInterface::toBinary()
     */
    public static function asBinary(Serializer\OneWaySelfSerializerInterface|string $data): string
    {
        if ($data instanceof Serializer\OneWaySelfSerializerInterface) {
            return $data->toBinary();
        }
        return $data;
    }

    /**
     * @see Byter::bite()
     *
     * @return array<string>
     */
    public static function bite(string $data, int $size1, int ...$sizeN): array
    {
        return (new Byter())->bite($data, $size1, ...$sizeN);
    }

    /**
     * @see Byter::size()
     */
    public static function size(string $data): int
    {
        return (new Byter())->size($data);
    }

    /**
     * @see Byter::unbite()
     */
    public static function unbite(string $bite1, string ...$biteN): string
    {
        return (new Byter())->unbite($bite1, ...$biteN);
    }
}
