<?php

namespace App\Exceptions;

use RuntimeException;

/** Business-rule violation of the irrigation domain, rendered as HTTP 422. */
class IrrigationException extends RuntimeException
{
}
