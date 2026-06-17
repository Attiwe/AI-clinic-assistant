<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\AppointmentDTO;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Pharmacy;
use App\Services\AccountingService;
use App\Services\AppointmentService;
use App\Services\CsvExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected AppointmentService $appointmentService,
        protected PatientRepositoryInterface $patientRepository,
        protected CsvExportService $csvExportService
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        $filter = $this->getFilter($request);
        $search = $request->query('search');

        $appointments = $this->appointmentRepository->paginateForDoctor(auth()->id(), 15, $filter, $search);

        if ($request->ajax()) {
            return view('appointments.partials.table', compact('appointments', 'filter', 'search'))->render();
        }

        return view('appointments.index', compact('appointments', 'filter', 'search'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Appointment::class);

        $patientId = $request->query('patient_id');
        $patients = $this->patientRepository->paginateForDoctor(auth()->id(), 100);

        return view('appointments.create', compact('patients', 'patientId'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        Gate::authorize('create', Appointment::class);

        $dto = AppointmentDTO::fromArray($request->validated());
        $this->appointmentService->createAppointment($dto);

        return redirect()->route('appointments.index')->with('success', 'تم حجز الموعد بنجاح.');
    }

    public function show(Appointment $appointment)
    {
        Gate::authorize('view', $appointment);
        $appointment->load(['patient.medicalInfo', 'patient.conditions', 'prescriptions']);

        $pharmacies = Pharmacy::orderBy('name', 'asc')->get();

        return view('appointments.show', compact('appointment', 'pharmacies'));
    }

    public function edit(Appointment $appointment)
    {
        Gate::authorize('update', $appointment);
        $patients = $this->patientRepository->paginateForDoctor(auth()->id(), 100);

        return view('appointments.edit', compact('appointment', 'patients'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        $data = array_merge($request->validated(), [
            'status' => 'scheduled',
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ]);

        $this->appointmentRepository->update($appointment, $data);

        return redirect()->route('appointments.show', $appointment)->with('success', 'تم تحديث بيانات الموعد بنجاح.');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        Gate::authorize('cancel', $appointment);
        $request->validate(['reason' => 'required|string|max:255']);

        $this->appointmentService->cancelAppointment($appointment, $request->reason);

        return back()->with('success', 'تم إلغاء الموعد.');
    }

    public function complete(Request $request, Appointment $appointment)
    {
        Gate::authorize('complete', $appointment);
        $request->validate([
            'diagnosis' => 'required|string',
            'notes' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|in:cash,card,bank_transfer,mobile_wallet',
        ]);

        $this->appointmentService->markCompleted($appointment, $request->diagnosis, $request->notes ?? '');

        // Record payment if fee is provided
        $fee = $request->input('fee');
        $paidAmount = $request->input('paid_amount', $fee);
        $paymentMethod = $request->input('payment_method', 'cash');

        if ($fee !== null && (float) $fee > 0) {
            $appointment->update([
                'fee' => $fee,
                'paid_amount' => $paidAmount,
                'payment_method' => $paymentMethod,
                'payment_status' => (float) $paidAmount >= (float) $fee ? 'paid' : ((float) $paidAmount > 0 ? 'partial' : 'unpaid'),
            ]);

            if ((float) $paidAmount > 0) {
                app(AccountingService::class)
                    ->recordAppointmentPayment($appointment->fresh(), (float) $paidAmount, $paymentMethod);
            }
        }

        return back()->with('success', 'تم إكمال الموعد وحفظ التشخيص.');
    }

    public function updatePayment(Request $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);
        $request->validate([
            'fee' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,card,bank_transfer,mobile_wallet',
        ]);

        $fee = $request->input('fee');
        $paidAmount = $request->input('paid_amount');
        $paymentMethod = $request->input('payment_method');

        $appointment->update([
            'fee' => $fee,
            'paid_amount' => $paidAmount,
            'payment_method' => $paymentMethod,
            'payment_status' => (float) $paidAmount >= (float) $fee ? 'paid' : ((float) $paidAmount > 0 ? 'partial' : 'unpaid'),
        ]);

        // Delete previous polymorphic transactions for this appointment to avoid duplication
        $appointment->transactions()->delete();

        if ((float) $paidAmount > 0) {
            app(AccountingService::class)
                ->recordAppointmentPayment($appointment->fresh(), (float) $paidAmount, $paymentMethod);
        }

        return back()->with('success', 'تم تحديث تفاصيل الدفع بنجاح.');
    }

    public function reschedule(StoreAppointmentRequest $request, Appointment $appointment)
    {
        Gate::authorize('update', $appointment);

        $dto = AppointmentDTO::fromArray($request->validated());
        $newAppointment = $this->appointmentService->rescheduleAppointment($appointment, $dto);

        return redirect()->route('appointments.show', $newAppointment)->with('success', 'تم إعادة جدولة الموعد بنجاح.');
    }

    public function destroy(Appointment $appointment)
    {
        Gate::authorize('delete', $appointment);

        $this->appointmentRepository->delete($appointment);

        return redirect()->route('appointments.index')->with('success', 'تم نقل الموعد إلى الأرشيف بنجاح.');
    }

    public function restore(Request $request, $id)
    {
        // First retrieve the soft deleted appointment
        $appointment = Appointment::onlyTrashed()->where('doctor_id', auth()->id())->findOrFail($id);

        // Authorize using the update policy since it represents editing/restoring the appointment
        Gate::authorize('update', $appointment);

        $this->appointmentRepository->restore($id, auth()->id());

        return redirect()->route('appointments.index', ['filter' => 'archived'])->with('success', 'تم استعادة الموعد بنجاح.');
    }

    public function forceDelete(Request $request, $id)
    {
        // First retrieve the soft deleted appointment
        $appointment = Appointment::onlyTrashed()->where('doctor_id', auth()->id())->findOrFail($id);

        // Authorize using the delete policy
        Gate::authorize('delete', $appointment);

        $this->appointmentRepository->forceDelete($id, auth()->id());

        return redirect()->route('appointments.index', ['filter' => 'archived'])->with('success', 'تم حذف الموعد نهائياً.');
    }

    public function checkConflict(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => 'required|date_format:Y-m-d',
            'appointment_time' => 'required|date_format:H:i',
            'exclude_id' => 'nullable|integer',
        ]);

        $hasConflict = Appointment::hasConflict(
            auth()->id(),
            $validated['appointment_date'],
            $validated['appointment_time'],
            $validated['exclude_id'] ?? null,
            current_branch_id()
        );

        return response()->json(['conflict' => $hasConflict]);
    }

    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'exclude_id' => 'nullable|integer',
        ]);

        $date = $validated['date'];
        $excludeId = $validated['exclude_id'] ?? null;

        $doctor = auth()->user();
        $workingHours = $doctor->working_hours;

        if (! $workingHours) {
            return response()->json([
                'closed' => false,
                'no_working_hours' => true,
                'slots' => [],
            ]);
        }

        $dayName = strtolower(date('l', strtotime($date)));
        $dayConfig = $workingHours[$dayName] ?? null;

        if (! $dayConfig || ! ($dayConfig['is_open'] ?? false)) {
            return response()->json(['closed' => true, 'slots' => []]);
        }

        $openStr = $dayConfig['open'] ?? '09:00';
        $closeStr = $dayConfig['close'] ?? '17:00';

        $openTime = Carbon::parse($date.' '.$openStr);
        $closeTime = Carbon::parse($date.' '.$closeStr);

        $slots = [];
        $current = $openTime->copy();

        $isToday = ($date === today()->toDateString());
        $nowTimeStr = now()->format('H:i');

        while ($current->lt($closeTime)) {
            $timeStr = $current->format('H:i');
            $hasConflict = Appointment::hasConflict($doctor->id, $date, $timeStr, $excludeId, current_branch_id());
            $isPastTime = $isToday && ($timeStr < $nowTimeStr);

            $timeFormatted = $current->format('h:i');
            $ampm = $current->format('A') === 'AM' ? 'ص' : 'م';
            $formattedTime = "{$timeFormatted} {$ampm}";

            $slots[] = [
                'time' => $timeStr,
                'formatted_time' => $formattedTime,
                'is_available' => ! $hasConflict && ! $isPastTime,
            ];

            $current->addMinutes($doctor->appointmentDurationMinutes());
        }

        return response()->json([
            'closed' => false,
            'slots' => $slots,
        ]);
    }

    /**
     * Export appointments list as CSV file (for Excel).
     */
    public function exportExcel(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        $filter = $this->getFilter($request);
        $search = $request->query('search');

        $doctorId = auth()->id();
        $appointments = $this->appointmentRepository->getFilteredForDoctor($doctorId, $filter, $search);

        return $this->csvExportService->export(
            $appointments,
            [
                'المريض',
                'رقم الهاتف',
                'تاريخ الموعد',
                'توقيت الموعد',
                'نوع الزيارة',
                'الحالة',
                'ملاحظات',
            ],
            function ($apt) {
                return [
                    $apt->patient->name,
                    $apt->patient->phone,
                    $apt->appointment_date->format('Y-m-d'),
                    Carbon::parse($apt->appointment_time)->format('h:i A'),
                    $apt->type_label,
                    $apt->trashed() ? 'محذوف/مؤرشف' : $apt->status_label,
                    $apt->notes,
                ];
            },
            'appointments_'.date('Y-m-d').'.csv'
        );
    }

    /**
     * Export appointments list as elegant PDF printable report.
     */
    public function exportPdf(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        $filter = $this->getFilter($request);
        $search = $request->query('search');

        $doctorId = auth()->id();
        $appointments = $this->appointmentRepository->getFilteredForDoctor($doctorId, $filter, $search);

        $doctor = auth()->user();

        return view('appointments.export-pdf', compact('appointments', 'filter', 'search', 'doctor'));
    }

    /**
     * Get validated filter from query parameters.
     */
    private function getFilter(Request $request): string
    {
        $filter = $request->query('filter', 'active');
        $allowedFilters = ['active', 'archived', 'all', 'today_waiting', 'today_completed', 'cancelled_missed'];
        if (! in_array($filter, $allowedFilters)) {
            $filter = 'active';
        }

        return $filter;
    }
}
