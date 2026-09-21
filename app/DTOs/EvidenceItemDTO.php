<?php

namespace App\DTOs;

class EvidenceItemDTO
{
    /**
     * @param  string  $factorName  Name of the biomarker or factor (e.g. 'HbA1c', 'BMI', 'Fasting Glucose')
     * @param  string  $currentValue  Current recorded value
     * @param  string|null  $previousValue  Baseline or previous measurement
     * @param  string  $trendDirection  Direction: 'increasing', 'decreasing', 'stable', 'abnormal'
     * @param  string  $sourceType  Source table: 'radiology' (lab), 'appointment', 'prescription', 'nutrition_session', 'medical_info'
     * @param  int|string|null  $sourceId  Record ID in database
     * @param  string|null  $sourceDate  Date of measurement (Y-m-d)
     * @param  bool  $isAbnormal  Flag if out of normal reference range
     */
    public function __construct(
        public string $factorName,
        public string $currentValue,
        public ?string $previousValue = null,
        public string $trendDirection = 'stable',
        public string $sourceType = 'laboratory',
        public int|string|null $sourceId = null,
        public ?string $sourceDate = null,
        public bool $isAbnormal = false,
        public ?string $sourceUrl = null,
    ) {}

    public function toArray(): array
    {
        return [
            'factor_name' => $this->factorName,
            'current_value' => $this->currentValue,
            'previous_value' => $this->previousValue,
            'trend_direction' => $this->trendDirection,
            'source_type' => $this->sourceType,
            'source_id' => $this->sourceId,
            'source_date' => $this->sourceDate,
            'is_abnormal' => $this->isAbnormal,
            'source_url' => $this->sourceUrl,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            factorName: $data['factor_name'] ?? '',
            currentValue: $data['current_value'] ?? '',
            previousValue: $data['previous_value'] ?? null,
            trendDirection: $data['trend_direction'] ?? 'stable',
            sourceType: $data['source_type'] ?? 'laboratory',
            sourceId: $data['source_id'] ?? null,
            sourceDate: $data['source_date'] ?? null,
            isAbnormal: (bool) ($data['is_abnormal'] ?? false),
            sourceUrl: $data['source_url'] ?? null,
        );
    }
}
