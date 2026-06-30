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

    public function getNeedsReview(int $doctorId): Collection
    {
        return FollowUp::with(['patient', 'aiConversations'])
            ->where('doctor_id', $doctorId)
            ->needsReview()
            ->orderBy('reply_received_at', 'desc')
            ->get();
    }

    public function paginateNeedsReview(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->needsReview()
            ->orderBy('reply_received_at', 'desc')
            ->paginate($perPage);
    }

    public function paginatePending(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->orderBy('scheduled_at', 'asc')
            ->paginate($perPage);
    }

    public function paginateSent(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'sent')
            ->orderBy('sent_at', 'desc')
            ->paginate($perPage);
    }

    public function paginateReplied(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return FollowUp::with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->where('status', 'replied')
            ->orderBy('reply_received_at', 'desc')
            ->paginate($perPage);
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

    public function paginateCancelled(int $doctorId, int $perPage = 15): LengthAwarePaginator
    {
        return FollowUp::onlyTrashed()
            ->with(['patient', 'appointment'])
            ->where('doctor_id', $doctorId)
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function restore(int $id, int $doctorId): bool
    {
        $followUp = FollowUp::onlyTrashed()
            ->where('doctor_id', $doctorId)
            ->findOrFail($id);

        return $followUp->restore();
    }
}
