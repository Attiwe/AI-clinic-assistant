<?php

namespace App\Contracts\Repositories;

use App\Models\FollowUp;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface FollowUpRepositoryInterface
{
    public function findById(int $id): ?FollowUp;

    public function getPending(int $doctorId): Collection;

    public function getNeedsReview(int $doctorId): Collection;

    public function paginateNeedsReview(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function paginatePending(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function paginateSent(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function paginateReplied(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function getByRiskLevel(int $doctorId, string $riskLevel): Collection;

    public function create(array $data): FollowUp;

    public function update(FollowUp $followUp, array $data): FollowUp;

    public function paginateCancelled(int $doctorId, int $perPage = 15): LengthAwarePaginator;

    public function restore(int $id, int $doctorId): bool;
}
