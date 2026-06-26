<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicBookingRequest;
use App\Models\Appointment;
use App\Services\PublicBookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        protected PublicBookingService $bookingService
    ) {}

    /**
     * GET /book/{doctor_slug}
     * GET /book/{doctor_slug}/{branch_id}
     * Display the public booking page for a doctor (optionally scoped to a branch).
     */
    public function show(Request $request, string $doctorSlug, ?int $branchId = null)
    {
        $doctor = $this->bookingService->findDoctorBySlug($doctorSlug);

        if (! $doctor) {
            abort(404);
        }

        // Check doctor's subscription
        if (! $doctor->hasActiveSubscription()) {
            return view('public.booking.unavailable', compact('doctor'));
        }

        $branch = $this->bookingService->resolveBranch($doctor, $branchId);

        if (! $branch) {
            abort(404);
        }

        $slots = $this->bookingService->getAvailableSlots($doctor, $branch);

        $branches = $doctor->branches()->where('is_active', true)->get();

        return view('public.booking.show', compact('doctor', 'branch', 'slots', 'branches'));
    }

    /**
     * POST /book/{doctor_slug}
     * POST /book/{doctor_slug}/{branch_id}
     * Handle the booking form submission.
     */
    public function store(PublicBookingRequest $request, string $doctorSlug, ?int $branchId = null)
    {
        $doctor = $this->bookingService->findDoctorBySlug($doctorSlug);

        if (! $doctor) {
            abort(404);
        }

        if (! $doctor->hasActiveSubscription()) {
            return view('public.booking.unavailable', compact('doctor'));
        }

        $branch = $this->bookingService->resolveBranch($doctor, $branchId);

        if (! $branch) {
            abort(404);
        }

        $phone = $request->input('phone');
        $date = $request->input('appointment_date');
        $time = $request->input('appointment_time');

        // Find or create patient (multi-tenancy: scoped to this doctor)
        $patient = $this->bookingService->findPatientByPhone($doctor, $phone);

        if (! $patient) {
            $name = trim($request->input('name', ''));
            if (empty($name)) {
                return back()
                    ->withInput()
                    ->withErrors(['name' => 'الاسم مطلوب عند تسجيل رقم هاتف جديد.']);
            }
            $address = trim($request->input('address', ''));
            if (empty($address)) {
                return back()
                    ->withInput()
                    ->withErrors(['address' => 'العنوان مطلوب عند تسجيل رقم هاتف جديد.']);
            }
            $gender = trim($request->input('gender', ''));
            if (empty($gender)) {
                return back()
                    ->withInput()
                    ->withErrors(['gender' => 'الجنس (النوع) مطلوب عند تسجيل رقم هاتف جديد.']);
            }
            $patient = $this->bookingService->createPatient($doctor, $branch, $phone, $name, $address, $gender);
        }

        // One appointment per day per patient per doctor
        if ($this->bookingService->hasAppointmentOnDate($doctor, $patient, $date)) {
            return back()
                ->withInput()
                ->withErrors(['appointment_date' => 'لديك موعد آخر بالفعل في نفس اليوم عند هذا الطبيب.']);
        }

        try {
            $appointment = $this->bookingService->book(
                doctor: $doctor,
                branch: $branch,
                patient: $patient,
                date: $date,
                time: $time,
                type: $request->input('type'),
                notes: $request->input('notes'),
            );
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'slot_taken') {
                return back()
                    ->withInput()
                    ->withErrors(['appointment_time' => 'عذراً، هذا الموعد تم حجزه للتو. اختر وقتاً آخر.']);
            }
            throw $e;
        }

        return redirect()->route('public.booking.confirm', [
            'doctor_slug' => $doctor->booking_slug,
            'appointment' => $appointment->id,
            'token' => $appointment->share_token,
        ]);
    }

    /**
     * GET /book/{doctor_slug}/confirm/{appointment}/{token}
     * Display the booking confirmation page.
     */
    public function confirm(Request $request, string $doctorSlug, Appointment $appointment, string $token)
    {
        $doctor = $this->bookingService->findDoctorBySlug($doctorSlug);

        if (! $doctor || $appointment->doctor_id !== $doctor->id) {
            abort(404);
        }

        if ($appointment->share_token !== $token) {
            abort(403);
        }

        $branch = $appointment->branch;
        $patient = $appointment->patient;

        return view('public.booking.confirm', [
            'doctor' => $doctor,
            'branch' => $branch,
            'patient' => $patient,
            'appointment' => $appointment,
            'date' => Carbon::parse($appointment->appointment_date)->locale('ar'),
            'time' => Carbon::parse($appointment->appointment_time),
        ]);
    }
}
