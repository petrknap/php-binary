<?php

declare(strict_types=1);

namespace PetrKnap\Binary\Coder\Exception;

use PetrKnap\ExceptionHelpers\WrapsData;

final class CoderCouldNotDecodeData extends \RuntimeException implements CoderException
{
    /** @use WrapsData<string> */
    use WrapsData;
}
