<?php

namespace App\Notifications;

use App\Models\Doctor;
use App\Models\ServiceRequest;
use App\Notifications\Channels\DoctorDatabaseChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRequestStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ServiceRequest $serviceRequest,
        public string $changeType,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        if ($notifiable instanceof Doctor) {
            return [DoctorDatabaseChannel::class];
        }

        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->getSubject(),
            'body' => $this->getMessage(),
            'priority' => 'normal',
            'data' => [
                'service_request_id' => $this->serviceRequest->id,
                'request_number' => $this->serviceRequest->request_number,
                'title' => $this->serviceRequest->title,
                'status' => $this->serviceRequest->status->value,
                'change_type' => $this->changeType,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'service_request_id' => $this->serviceRequest->id,
            'request_number' => $this->serviceRequest->request_number,
            'title' => $this->serviceRequest->title,
            'status' => $this->serviceRequest->status->value,
            'change_type' => $this->changeType,
            'message' => $this->getMessage(),
            'patient_name' => $this->serviceRequest->patient?->name,
            'provider_name' => $this->serviceRequest->provider?->name,
            'doctor_name' => $this->serviceRequest->doctor?->name,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->getSubject())
            ->line($this->getMessage())
            ->line("رقم الطلب: {$this->serviceRequest->request_number}")
            ->line("الخدمة: {$this->serviceRequest->title}");
    }

    private function getMessage(): string
    {
        $requestNumber = $this->serviceRequest->request_number;
        $patientName = $this->serviceRequest->patient?->name ?? '';
        $providerName = $this->serviceRequest->provider?->name ?? '';

        return match ($this->changeType) {
            'new_request' => "طلب خدمة جديد #{$requestNumber} من د. {$this->serviceRequest->doctor?->name} للمريض {$patientName}",
            'accepted' => "تم قبول طلب الخدمة #{$requestNumber} بواسطة {$providerName}",
            'rejected' => "تم رفض طلب الخدمة #{$requestNumber} بواسطة {$providerName}",
            'scheduled' => "تم تحديد موعد لطلب الخدمة #{$requestNumber} — {$this->serviceRequest->scheduled_at?->format('Y-m-d H:i')}",
            'started' => "بدأ تنفيذ طلب الخدمة #{$requestNumber} بواسطة {$providerName}",
            'completed' => "تم إكمال طلب الخدمة #{$requestNumber} — النتائج جاهزة",
            'cancelled' => "تم إلغاء طلب الخدمة #{$requestNumber}",
            default => "تحديث على طلب الخدمة #{$requestNumber}",
        };
    }

    private function getSubject(): string
    {
        return match ($this->changeType) {
            'new_request' => 'طلب خدمة جديد',
            'accepted' => 'تم قبول الطلب',
            'rejected' => 'تم رفض الطلب',
            'scheduled' => 'تم تحديد موعد',
            'started' => 'بدأ التنفيذ',
            'completed' => 'النتائج جاهزة',
            'cancelled' => 'تم إلغاء الطلب',
            default => 'تحديث على طلب الخدمة',
        };
    }
}
