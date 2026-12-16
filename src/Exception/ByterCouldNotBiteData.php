<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Exception;

use PetrKnap\ExceptionHelpers\WrapsData;

final class ByterCouldNotBiteData extends \RuntimeException implements ByterException
{
    /** @use WrapsData<string> */
    use WrapsData;
}
