<?php

namespace App\Jobs;

use App\Models\Doctor;
use App\Models\DoctorNotification;
use App\Services\WhatsApp\WhatsAppDriverFactory;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWeeklyDoctorReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Doctor $doctor
    ) {}

    public function handle(): void
    {
        if (! $this->doctor->is_active || ! $this->doctor->hasActiveSubscription()) {
            return;
        }

        $phone = $this->doctor->doctor_phone ?? $this->doctor->phone;

        if (empty($phone)) {
            return;
        }

        $stats = $this->computeWeeklyStats();
        $message = $this->formatReport($stats);

        try {
            $waService = WhatsAppDriverFactory::forDoctor($this->doctor);
            $waService->sendText($phone, $message);

            // Log as notification
            DoctorNotification::create([
                'doctor_id' => $this->doctor->id,
                'type' => 'weekly_report',
                'title' => 'التقرير الأسبوعي',
                'body' => $message,
                'priority' => 'normal',
            ]);

            Log::info("Weekly report sent to doctor {$this->doctor->id}");
        } catch (\Exception $e) {
            Log::error("Failed to send weekly report to doctor {$this->doctor->id}: ".$e->getMessage());
            if (! app()->environment('testing')) {
                throw $e;
            }
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("SendWeeklyDoctorReportJob failed for doctor {$this->doctor->id}: ".$exception->getMessage());
    }

    /**
     * Compute all weekly statistics for the doctor.
     *
     * @return array{completed: int, total_appointments: int, new_patients: int, follow_ups_sent: int, follow_ups_replied: int, critical_cases: int, missed: int, upcoming_next_week: int, response_rate: int, ai_messages_handled: int}
     */
    protected function computeWeeklyStats(): array
    {
        $weekStart = Carbon::now()->subWeek()->startOfDay();
        $weekEnd = Carbon::now()->endOfDay();
        $doctorId = $this->doctor->id;

        $completed = $this->doctor->appointments()
            ->where('status', 'completed')
            ->whereBetween('appointment_date', [$weekStart, $weekEnd])
            ->count();

        $totalAppointments = $this->doctor->appointments()
            ->whereBetween('appointment_date', [$weekStart, $weekEnd])
            ->count();

        $newPatients = $this->doctor->patients()
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();

        $followUpsSent = $this->doctor->followUps()
            ->whereIn('status', ['sent', 'replied', 'escalated'])
            ->whereBetween('sent_at', [$weekStart, $weekEnd])
            ->count();

        $followUpsReplied = $this->doctor->followUps()
            ->where('status', 'replied')
            ->whereBetween('reply_received_at', [$weekStart, $weekEnd])
            ->count();

        $criticalCases = $this->doctor->followUps()
            ->where('risk_level', 'critical')
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();

        $missed = $this->doctor->appointments()
            ->where('status', 'missed')
            ->whereBetween('appointment_date', [$weekStart, $weekEnd])
            ->count();

        $nextWeekStart = Carbon::now()->addDay()->startOfDay();
        $nextWeekEnd = Carbon::now()->addWeek()->endOfDay();

        $upcomingNextWeek = $this->doctor->appointments()
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->whereBetween('appointment_date', [$nextWeekStart, $nextWeekEnd])
            ->count();

        $responseRate = $followUpsSent > 0
            ? (int) round(($followUpsReplied / $followUpsSent) * 100)
            : 0;

        $aiMessagesHandled = $this->doctor->whatsappMessages()
            ->where('is_ai_reply', true)
            ->whereBetween('created_at', [$weekStart, $weekEnd])
            ->count();

        return [
            'completed' => $completed,
            'total_appointments' => $totalAppointments,
            'new_patients' => $newPatients,
            'follow_ups_sent' => $followUpsSent,
            'follow_ups_replied' => $followUpsReplied,
            'critical_cases' => $criticalCases,
            'missed' => $missed,
            'upcoming_next_week' => $upcomingNextWeek,
            'response_rate' => $responseRate,
            'ai_messages_handled' => $aiMessagesHandled,
        ];
    }

    protected function formatReport(array $stats): string
    {
        $clinicName = $this->doctor->clinic_name ?? 'عيادتك';
        $doctorName = $this->doctor->name;

        $report = "📊 *التقرير الأسبوعي — {$clinicName}*\n";
        $report .= "مرحباً د. {$doctorName}، إليك ملخص الأسبوع:\n\n";

        $report .= "━━━━━━━━━━━━━━━━━━\n";
        $report .= "📋 *المواعيد*\n";
        $report .= "✅ {$stats['completed']} كشف مكتمل من أصل {$stats['total_appointments']}\n";

        if ($stats['missed'] > 0) {
            $report .= "❌ {$stats['missed']} موعد فائت\n";
        }

        $report .= "\n🔁 *المتابعات*\n";
        $report .= "📤 {$stats['follow_ups_sent']} متابعة تم إرسالها\n";
        $report .= "💬 {$stats['follow_ups_replied']} مريض رد على المتابعة\n";
        $report .= "📈 نسبة الاستجابة: {$stats['response_rate']}%\n";

        if ($stats['critical_cases'] > 0) {
            $report .= "🔴 {$stats['critical_cases']} حالة حرجة تحتاج مراجعة\n";
        }

        $report .= "\n👥 *المرضى*\n";
        $report .= "🆕 {$stats['new_patients']} مريض جديد هذا الأسبوع\n";

        if ($stats['ai_messages_handled'] > 0) {
            $report .= "\n🤖 *الذكاء الاصطناعي*\n";
            $report .= "💡 رد على {$stats['ai_messages_handled']} رسالة واتساب بدلاً منك\n";
        }

        $report .= "\n━━━━━━━━━━━━━━━━━━\n";
        $report .= "📅 *الأسبوع القادم*\n";
        $report .= "📌 {$stats['upcoming_next_week']} موعد مجدول\n\n";

        $report .= "أسبوع موفق إن شاء الله! 💪\n";
        $report .= '_مساعد العيادة الذكي_';

        return $report;
    }
}
