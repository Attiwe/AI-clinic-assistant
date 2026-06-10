<?php

namespace App\Contracts\Services;

interface WhatsAppServiceInterface
{
    public function sendTemplate(string $to, string $templateName, array $components): array;

    public function sendText(string $to, string $message): array;

    public function sendInteractive(string $to, array $buttons, string $body): array;

    public function markAsRead(string $messageId): void;

    public function sendImage(string $to, string $mediaIdOrUrl, bool $isId = true): array;

    public function uploadMedia(string $filePath, string $mimeType): string;
}
