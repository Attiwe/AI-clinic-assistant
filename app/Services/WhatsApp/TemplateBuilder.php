<?php

namespace App\Services\WhatsApp;

class TemplateBuilder
{
    public static function appointmentConfirmation(string $patientName, string $date, string $time, string $clinicName): array
    {
        return [
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => $patientName],
                    ['type' => 'text', 'text' => $date],
                    ['type' => 'text', 'text' => $time],
                    ['type' => 'text', 'text' => $clinicName],
                ],
            ],
        ];
    }

    public static function followUpPrompt(string $patientName, string $doctorName): array
    {
        return [
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => $patientName],
                    ['type' => 'text', 'text' => $doctorName],
                ],
            ],
        ];
    }

    public static function appointmentReminder(string $patientName, string $time, string $clinicName): array
    {
        return [
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => $patientName],
                    ['type' => 'text', 'text' => $time],
                    ['type' => 'text', 'text' => $clinicName],
                ],
            ],
        ];
    }
}
