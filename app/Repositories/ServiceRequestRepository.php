<?php

namespace App\Repositories;

use App\Enums\ServiceRequestStatus;
use App\Models\ServiceRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ServiceRequestRepository
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getForDoctor(int $doctorId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ServiceRequest::with(['patient', 'provider', 'files'])
            ->where('doctor_id', $doctorId);

        $this->applyFilters($query, $filters);

        return $query->latest()->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getForProvider(int $providerId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ServiceRequest::withoutGlobalScopes()
            ->with(['patient', 'doctor', 'files', 'catalogItem'])
            ->where('provider_id', $providerId);

        $this->applyFilters($query, $filters);

        return $query->latest()->paginate($perPage);
    }

    public function getForPatient(int $patientId, ?int $doctorId = null): Collection
    {
        $query = ServiceRequest::with(['provider', 'files', 'doctor'])
            ->where('patient_id', $patientId)
            ->whereNot('status', ServiceRequestStatus::Draft);

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        return $query->latest()->get();
    }

    /**
     * @return array{total: int, draft: int, pending: int, in_progress: int, completed: int, rejected: int, cancelled: int}
     */
    public function getStatsForDoctor(int $doctorId): array
    {
        $counts = ServiceRequest::where('doctor_id', $doctorId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'total' => array_sum($counts),
            'draft' => $counts[ServiceRequestStatus::Draft->value] ?? 0,
            'pending' => ($counts[ServiceRequestStatus::Sent->value] ?? 0) + ($counts[ServiceRequestStatus::PendingAcceptance->value] ?? 0),
            'in_progress' => ($counts[ServiceRequestStatus::Accepted->value] ?? 0)
                + ($counts[ServiceRequestStatus::Scheduled->value] ?? 0)
                + ($counts[ServiceRequestStatus::SampleCollected->value] ?? 0)
                + ($counts[ServiceRequestStatus::InProgress->value] ?? 0),
            'completed' => $counts[ServiceRequestStatus::Completed->value] ?? 0,
            'rejected' => $counts[ServiceRequestStatus::Rejected->value] ?? 0,
            'cancelled' => $counts[ServiceRequestStatus::Cancelled->value] ?? 0,
        ];
    }

    /**
     * @return array{total: int, new: int, accepted: int, in_progress: int, completed: int, completed_today: int}
     */
    public function getStatsForProvider(int $providerId): array
    {
        $counts = ServiceRequest::withoutGlobalScopes()
            ->where('provider_id', $providerId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $completedToday = ServiceRequest::withoutGlobalScopes()
            ->where('provider_id', $providerId)
            ->where('status', ServiceRequestStatus::Completed)
            ->whereDate('completed_at', today())
            ->count();

        return [
            'total' => array_sum($counts),
            'new' => ($counts[ServiceRequestStatus::Sent->value] ?? 0) + ($counts[ServiceRequestStatus::PendingAcceptance->value] ?? 0),
            'accepted' => ($counts[ServiceRequestStatus::Accepted->value] ?? 0) + ($counts[ServiceRequestStatus::Scheduled->value] ?? 0),
            'in_progress' => ($counts[ServiceRequestStatus::SampleCollected->value] ?? 0) + ($counts[ServiceRequestStatus::InProgress->value] ?? 0),
            'completed' => $counts[ServiceRequestStatus::Completed->value] ?? 0,
            'completed_today' => $completedToday,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applyFilters(mixed $query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $status = ServiceRequestStatus::tryFrom($filters['status']);
            if ($status) {
                $query->where('status', $status);
            }
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['urgency'])) {
            $query->where('urgency', $filters['urgency']);
        }

        if (! empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($q) use ($term) {
                $q->where('request_number', 'LIKE', "%{$term}%")
                    ->orWhere('title', 'LIKE', "%{$term}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'LIKE', "%{$term}%"));
            });
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (! empty($filters['provider_id'])) {
            $query->where('provider_id', $filters['provider_id']);
        }

        if (! empty($filters['patient_id'])) {
            $query->where('patient_id', $filters['patient_id']);
        }
    }
}
