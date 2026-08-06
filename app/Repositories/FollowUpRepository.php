<?php

namespace App\Repositories;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Models\FollowUp;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class FollowUpRepository implements FollowUpRepositoryInterface
{
    public function findById(int $id): ?FollowUp
    {
        return FollowUp::with(['patient', 'appointment'])->find($id);
    }

    public function getPending(int $doctorId): Collection
    {
        return FollowUp::with('patient')
            ->where('doctor_id', $doctorId)
            ->pending()
            ->orderBy('scheduled_at')
            ->get();
    }

    public function getNeedsReview(int $doctorId, ?string $search = null): Collection
    {
        $query = FollowUp::with(['patient', 'aiConversations'])
            ->where('doctor_id', $doctorId)
            ->needsReview();

        return $this->applyPatientSearch($query, $search)
            ->orderBy('reply_received_at', 'desc')
            ->get();
    }

    public function paginateNeedsReview(int $doctorId, int $perPage = 15, string $pageName = 'needs_review_page', ?string $search = null): LengthAwarePaginator
    {
        $query = FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->needsReview();

        return $this->applyPatientSearch($query, $search)
            ->orderBy('reply_received_at', 'desc')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    public function paginatePending(int $doctorId, int $perPage = 15, string $pageName = 'pending_page', ?string $search = null): LengthAwarePaginator
    {
        $query = FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'pending');

        return $this->applyPatientSearch($query, $search)
            ->orderBy('scheduled_at', 'asc')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    public function paginateSent(int $doctorId, int $perPage = 15, string $pageName = 'sent_page', ?string $search = null): LengthAwarePaginator
    {
        $query = FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'sent');

        return $this->applyPatientSearch($query, $search)
            ->orderBy('sent_at', 'desc')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    public function paginateReplied(int $doctorId, int $perPage = 15, string $pageName = 'replied_page', ?string $search = null): LengthAwarePaginator
    {
        $query = FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'replied');

        return $this->applyPatientSearch($query, $search)
            ->orderBy('reply_received_at', 'desc')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    public function getByRiskLevel(int $doctorId, string $riskLevel): Collection
    {
        return FollowUp::with('patient')
            ->where('doctor_id', $doctorId)
            ->where('risk_level', $riskLevel)
            ->orderBy('scheduled_at', 'desc')
            ->get();
    }

    public function create(array $data): FollowUp
    {
        return FollowUp::create($data);
    }

    public function update(FollowUp $followUp, array $data): FollowUp
    {
        $followUp->update($data);

        return $followUp->fresh();
    }

    public function paginateCancelled(int $doctorId, int $perPage = 15, string $pageName = 'cancelled_page', ?string $search = null): LengthAwarePaginator
    {
        $query = FollowUp::onlyTrashed()
            ->with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId);

        return $this->applyPatientSearch($query, $search)
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    public function restore(int $id, int $doctorId): bool
    {
        $followUp = FollowUp::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $followUp->restore();
    }

    protected function applyPatientSearch($query, ?string $search)
    {
        if ($search !== null && trim($search) !== '') {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
