<?php

namespace App\Services\Predictive;

use App\DTOs\EvidenceItemDTO;

class EvidenceCollector
{
    /**
     * Build anchored EvidenceItemDTO items with verified database provenance.
     *
     * @param  array<string, mixed>  $factorConfig
     */
    public function collectItem(
        string $factorName,
        string $currentValue,
        ?string $previousValue = null,
        string $trendDirection = 'stable',
        string $sourceType = 'laboratory',
        int|string|null $sourceId = null,
        ?string $sourceDate = null,
        bool $isAbnormal = false,
    ): EvidenceItemDTO {
        $sourceUrl = $this->resolveSourceUrl($sourceType, $sourceId);

        return new EvidenceItemDTO(
            factorName: $factorName,
            currentValue: $currentValue,
            previousValue: $previousValue,
            trendDirection: $trendDirection,
            sourceType: $sourceType,
            sourceId: $sourceId,
            sourceDate: $sourceDate,
            isAbnormal: $isAbnormal,
            sourceUrl: $sourceUrl,
        );
    }

    /**
     * Resolve direct clickable route for physician to review the original record.
     */
    protected function resolveSourceUrl(string $sourceType, int|string|null $sourceId): ?string
    {
        if (! $sourceId) {
            return null;
        }

        try {
            return match ($sourceType) {
                'appointment', 'clinical_visit' => route('appointments.show', $sourceId),
                'radiology', 'laboratory' => route('radiologies.show', $sourceId),
                'medical_request' => route('medical-requests.show', $sourceId),
                default => null,
            };
        } catch (\Throwable) {
            return null;
        }
    }
}
