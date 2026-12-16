<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Serializer;

use PetrKnap\HasRequirements\HasRequirements;
use PetrKnap\Optional\Optional;

/**
 * @see igbinary_serialize()
 * @see igbinary_unserialize()
 */
final class Igbinary extends Serializer
{
    use HasRequirements;

    public function __construct()
    {
        self::checkRequirements(
            functions: [
                'igbinary_serialize',
                'igbinary_unserialize',
            ],
        );
    }

    protected function doSerialize(mixed $serializable): string
    {
        return Optional::ofFalsable(igbinary_serialize($serializable) ?? false)->orElseThrow(
            static fn () => new Exception\SerializerCouldNotSerializeData($serializable, reason: 'igbinary_serialize(%s) failed'),
        );
    }

    protected function doUnserialize(string $serialized): mixed
    {
        return Optional::ofFalsable(igbinary_unserialize($serialized) ?? false)->orElseThrow(
            static fn () => new Exception\SerializerCouldNotUnserializeData($serialized, reason: 'igbinary_unserialize(%s) failed'),
        );
    }
}
