<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\AppointmentRepositoryInterface;
use App\Contracts\Repositories\PatientRepositoryInterface;
use App\DTOs\AppointmentDTO;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected AppointmentService $appointmentService,
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Appointment::class);

        $filter = $request->query('filter', 'active');
        if (! in_array($filter, ['active', 'archived', 'all'])) {
            $filter = 'active';
        }

        $appointments = $this->appointmentRepository->paginateForDoctor(auth()->id(), 15, $filter);

        if ($request->ajax()) {
            return view('appointments.partials.table', compact('appointments', 'filter'))->render();
        }

        return view('appointments.index', compact('appointments', 'filter'));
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

        return view('appointments.show', compact('appointment'));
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

        $this->appointmentRepository->update($appointment, $request->validated());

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
        ]);

        $this->appointmentService->markCompleted($appointment, $request->diagnosis, $request->notes ?? '');

        return back()->with('success', 'تم إكمال الموعد وحفظ التشخيص.');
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
}
