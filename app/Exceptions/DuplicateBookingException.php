<?php

namespace App\Exceptions;

use Exception;

class DuplicateBookingException extends Exception
{
    public function __construct(
        string $message = 'لديك حجز بالفعل مع هذا الطبيب في هذا اليوم.',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
