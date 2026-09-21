<?php

namespace App\DTOs;

class TrendItemDTO
{
    /**
     * @param  string  $markerName  Marker name (e.g. 'HbA1c', 'BMI', 'Serum Creatinine')
     * @param  array<int, array{date: string, value: float|int, display: string}>  $dataPoints  Chronological points
     * @param  float|null  $deltaPercentage  Percentage change from baseline to latest
     * @param  string  $direction  'increasing', 'decreasing', 'stable', 'fluctuating'
     * @param  string  $clinicalSignificance  Clinical interpretation of the trend
     */
    public function __construct(
        public string $markerName,
        public array $dataPoints,
        public ?float $deltaPercentage = null,
        public string $direction = 'stable',
        public string $clinicalSignificance = '',
        public ?string $unit = null,
    ) {}

    public function toArray(): array
    {
        return [
            'marker_name' => $this->markerName,
            'data_points' => $this->dataPoints,
            'delta_percentage' => $this->deltaPercentage,
            'direction' => $this->direction,
            'clinical_significance' => $this->clinicalSignificance,
            'unit' => $this->unit,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            markerName: $data['marker_name'] ?? '',
            dataPoints: $data['data_points'] ?? [],
            deltaPercentage: isset($data['delta_percentage']) ? (float) $data['delta_percentage'] : null,
            direction: $data['direction'] ?? 'stable',
            clinicalSignificance: $data['clinical_significance'] ?? '',
            unit: $data['unit'] ?? null,
        );
    }
}
