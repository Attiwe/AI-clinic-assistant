<?php

namespace App\Exceptions;

use Exception;

class AIServiceException extends Exception
{
    public function __construct(
        string $message = 'فشل الاتصال بخدمة الذكاء الاصطناعي',
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Arabic fallback response when AI is unavailable.
     */
    public static function fallbackResponse(): string
    {
        return 'عفواً، الخدمة غير متاحة حالياً. سيتم إبلاغ الطبيب وسيتواصل معك في أقرب وقت. 🙏';
    }
}
