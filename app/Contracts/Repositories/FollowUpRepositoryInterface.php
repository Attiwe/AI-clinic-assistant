<?php

namespace App\Contracts\Repositories;

use App\Models\FollowUp;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface FollowUpRepositoryInterface
{
    public function findById(int $id): ?FollowUp;

    public function getPending(int $doctorId): Collection;

    public function getNeedsReview(int $doctorId, ?string $search = null): Collection;

    public function paginateNeedsReview(int $doctorId, int $perPage = 15, string $pageName = 'needs_review_page', ?string $search = null): LengthAwarePaginator;

    public function paginatePending(int $doctorId, int $perPage = 15, string $pageName = 'pending_page', ?string $search = null): LengthAwarePaginator;

    public function paginateSent(int $doctorId, int $perPage = 15, string $pageName = 'sent_page', ?string $search = null): LengthAwarePaginator;

    public function paginateReplied(int $doctorId, int $perPage = 15, string $pageName = 'replied_page', ?string $search = null): LengthAwarePaginator;

    public function getByRiskLevel(int $doctorId, string $riskLevel): Collection;

    public function create(array $data): FollowUp;

    public function update(FollowUp $followUp, array $data): FollowUp;

    public function paginateCancelled(int $doctorId, int $perPage = 15, string $pageName = 'cancelled_page', ?string $search = null): LengthAwarePaginator;

    public function restore(int $id, int $doctorId): bool;
}
