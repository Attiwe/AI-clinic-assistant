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

        $appointments = $this->appointmentRepository->paginateForDoctor(auth()->id());

        return view('appointments.index', compact('appointments'));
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
        $appointment->load(['patient', 'prescriptions']);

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

        $dto = AppointmentDTO::fromArray($request->validated());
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
}
