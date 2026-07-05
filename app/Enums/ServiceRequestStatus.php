<?php

namespace App\Enums;

enum ServiceRequestStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case PendingAcceptance = 'pending_acceptance';
    case Accepted = 'accepted';
    case Scheduled = 'scheduled';
    case SampleCollected = 'sample_collected';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'مسودة',
            self::Sent => 'تم الإرسال',
            self::PendingAcceptance => 'بانتظار القبول',
            self::Accepted => 'مقبول',
            self::Scheduled => 'تم تحديد موعد',
            self::SampleCollected => 'تم سحب العينة',
            self::InProgress => 'قيد التنفيذ',
            self::Completed => 'مكتمل',
            self::Rejected => 'مرفوض',
            self::Cancelled => 'ملغي',
            self::Expired => 'منتهي الصلاحية',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Sent => 'blue',
            self::PendingAcceptance => 'yellow',
            self::Accepted => 'indigo',
            self::Scheduled => 'cyan',
            self::SampleCollected => 'teal',
            self::InProgress => 'orange',
            self::Completed => 'green',
            self::Rejected => 'red',
            self::Cancelled => 'gray',
            self::Expired => 'rose',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Draft => '📝',
            self::Sent => '📤',
            self::PendingAcceptance => '⏳',
            self::Accepted => '✅',
            self::Scheduled => '📅',
            self::SampleCollected => '🧫',
            self::InProgress => '🔄',
            self::Completed => '✔️',
            self::Rejected => '❌',
            self::Cancelled => '🚫',
            self::Expired => '⌛',
        };
    }

    /**
     * Get the allowed transitions from this status.
     *
     * @return array<int, ServiceRequestStatus>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Draft => [self::Sent, self::Cancelled],
            self::Sent => [self::PendingAcceptance, self::Cancelled],
            self::PendingAcceptance => [self::Accepted, self::Rejected, self::Expired, self::Cancelled],
            self::Accepted => [self::Scheduled, self::InProgress, self::Cancelled],
            self::Scheduled => [self::SampleCollected, self::InProgress, self::Cancelled],
            self::SampleCollected => [self::InProgress],
            self::InProgress => [self::Completed],
            self::Completed => [],
            self::Rejected => [],
            self::Cancelled => [],
            self::Expired => [],
        };
    }

    public function canTransitionTo(ServiceRequestStatus $target): bool
    {
        return in_array($target, $this->allowedTransitions());
    }

    /**
     * Check if this status is terminal (no further transitions).
     */
    public function isTerminal(): bool
    {
        return empty($this->allowedTransitions());
    }

    /**
     * Check if this status is active (not terminal).
     */
    public function isActive(): bool
    {
        return in_array($this, [
            self::Draft,
            self::Sent,
            self::PendingAcceptance,
            self::Accepted,
            self::Scheduled,
            self::SampleCollected,
            self::InProgress,
        ]);
    }
}
