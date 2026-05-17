<?php

namespace App\Exceptions;

use Exception;

class WhatsAppApiException extends Exception
{
    public function __construct(
        string $message = 'فشل الاتصال بخدمة واتساب',
        int $code = 0,
        ?\Throwable $previous = null,
        public readonly ?array $apiResponse = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
