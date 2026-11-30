<?php
declare(strict_types=1);

namespace Kooditorm\Hyperf\Validation\Exception;

use RuntimeException;
use Throwable;
use function Hyperf\Config\config;

class ValidationException extends RuntimeException
{
    public function __construct(
        string     $message = '',
        int        $code = 422,
        ?Throwable $previous = null
    )
    {
        $code = config('validation.exception_handler.status_code', $code);
        parent::__construct($message, $code, $previous);
    }
}