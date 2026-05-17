<?php

namespace App\Services;

use App\Contracts\Repositories\FollowUpRepositoryInterface;
use App\Contracts\Services\AIServiceInterface;
use App\DTOs\FollowUpDTO;
use App\Models\FollowUp;
use Illuminate\Support\Facades\DB;

class FollowUpService
{
    public function __construct(
        protected FollowUpRepositoryInterface $followUpRepository,
        // AIServiceInterface will be used in Phase 4 for processReply()
    ) {}

    public function scheduleFollowUp(FollowUpDTO $dto): FollowUp
    {
        return $this->followUpRepository->create([
            'appointment_id' => $dto->appointment_id,
            'patient_id' => $dto->patient_id,
            'doctor_id' => $dto->doctor_id,
            'scheduled_at' => $dto->scheduled_at,
            'status' => 'pending',
            'risk_level' => 'normal',
        ]);
    }

    public function markReviewed(FollowUp $followUp): void
    {
        $this->followUpRepository->update($followUp, [
            'requires_doctor_review' => false,
            'doctor_reviewed_at' => now(),
        ]);
    }

    // Process reply and AI analysis will be handled here via Jobs/Listeners
}
