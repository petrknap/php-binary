<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Serializer\Exception;

use PetrKnap\ExceptionHelpers\WrapsData;

final class SerializerCouldNotUnserializeData extends \RuntimeException implements SerializerException
{
    /** @use WrapsData<string> */
    use WrapsData;
}
