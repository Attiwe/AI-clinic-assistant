<?php

namespace App\Http\Controllers\Public;

use App\Exceptions\DuplicateBookingException;
use App\Exceptions\SlotUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\PublicBookingRequest;
use App\Models\Appointment;
use App\Services\IdempotencyService;
use App\Services\PublicBookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function __construct(
        protected PublicBookingService $bookingService,
        protected IdempotencyService $idempotencyService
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

        if (empty($slots)) {
            for ($i = 0; $i < 7; $i++) {
                $d = now()->addDays($i)->toDateString();
                $slots[$d] = [];
            }
        }

        $branches = $doctor->branches()->where('is_active', true)->get();

        return view('public.booking.show', compact('doctor', 'branch', 'slots', 'branches'));
    }

    /**
     * GET /book/{doctor_slug}/check-active
     * AJAX endpoint to check if the patient has an active booking.
     */
    public function checkActive(Request $request, string $doctorSlug)
    {
        $doctor = $this->bookingService->findDoctorBySlug($doctorSlug);
        if (! $doctor) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }

        $phone = $request->query('phone');
        $date = $request->query('appointment_date');

        if (empty($phone) || empty($date)) {
            return response()->json(['error' => 'Phone and date are required'], 400);
        }

        $patient = $this->bookingService->findPatientByPhone($doctor, $phone);

        if (! $patient) {
            return response()->json(['has_active' => false]);
        }

        $appointment = $this->bookingService->getActiveAppointmentForDate($doctor, $patient, $date);

        if (! $appointment) {
            return response()->json(['has_active' => false]);
        }

        // Mask patient name for security/privacy reasons (e.g. أح*** م***)
        $maskedName = '';
        if ($patient->name) {
            $words = explode(' ', trim($patient->name));
            $maskedWords = array_map(function ($word) {
                $len = mb_strlen($word);
                if ($len <= 2) {
                    return mb_substr($word, 0, 1).'*';
                }

                return mb_substr($word, 0, 1).str_repeat('*', $len - 2).mb_substr($word, -1);
            }, $words);
            $maskedName = implode(' ', $maskedWords);
        }

        return response()->json([
            'has_active' => true,
            'appointment' => [
                'id' => $appointment->id,
                'patient_name_masked' => $maskedName,
                'date' => $appointment->appointment_date->toDateString(),
                'date_formatted' => Carbon::parse($appointment->appointment_date)->locale('ar')->isoFormat('dddd D MMMM'),
                'time' => $appointment->appointment_time,
                'time_formatted' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
                'status' => $appointment->status,
                'status_label' => $appointment->status_label,
                'share_token' => $appointment->share_token,
            ],
            'urls' => [
                'view' => route('public.booking.confirm', [
                    'doctor_slug' => $doctor->booking_slug,
                    'appointment' => $appointment->id,
                    'token' => $appointment->share_token,
                ]),
                'cancel' => route('public.booking.cancel', [
                    'doctor_slug' => $doctor->booking_slug,
                    'appointment' => $appointment->id,
                    'token' => $appointment->share_token,
                ]),
            ],
        ]);
    }

    /**
     * POST /book/{doctor_slug}/cancel/{appointment}/{token}
     * Cancel an active booking.
     */
    public function cancel(Request $request, string $doctorSlug, Appointment $appointment, string $token)
    {
        $doctor = $this->bookingService->findDoctorBySlug($doctorSlug);
        if (! $doctor || $appointment->doctor_id !== $doctor->id) {
            return response()->json(['error' => 'Doctor or appointment mismatch'], 404);
        }

        if ($appointment->share_token !== $token) {
            return response()->json(['error' => 'Unauthorized token'], 403);
        }

        if (! in_array($appointment->status, ['scheduled', 'confirmed'])) {
            return response()->json(['error' => 'Appointment is not active'], 422);
        }

        try {
            $this->bookingService->cancel($appointment, 'تم إلغاء الموعد بواسطة المريض عبر بوابة الحجز الإلكتروني.');

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء موعدك بنجاح.',
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to cancel public booking ID {$appointment->id}: ".$e->getMessage());

            return response()->json(['error' => 'حدث خطأ أثناء إلغاء الموعد.'], 500);
        }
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

        if (empty($time)) {
            $time = '12:00:00';
        }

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

        // Idempotency check key
        $idempotencyKey = $request->input('idempotency_key');
        if (! $idempotencyKey) {
            $idempotencyKey = md5($patient->id.'_'.$date.'_'.$time);
        }

        try {
            $redirectUrl = $this->idempotencyService->handle($idempotencyKey, function () use ($request, $doctor, $branch, $patient, $date, $time) {
                // If rescheduling mode
                if ($request->filled('reschedule_appointment_id')) {
                    $oldAppointment = Appointment::findOrFail($request->input('reschedule_appointment_id'));
                    if ($oldAppointment->share_token !== $request->input('reschedule_token') || $oldAppointment->doctor_id !== $doctor->id) {
                        abort(403);
                    }

                    $appointment = $this->bookingService->reschedule(
                        oldAppointment: $oldAppointment,
                        doctor: $doctor,
                        branch: $branch,
                        patient: $patient,
                        date: $date,
                        time: $time,
                        type: $request->input('type'),
                        notes: $request->input('notes'),
                        referredByDoctor: $request->input('referred_by_doctor'),
                    );
                } else {
                    $appointment = $this->bookingService->book(
                        doctor: $doctor,
                        branch: $branch,
                        patient: $patient,
                        date: $date,
                        time: $time,
                        type: $request->input('type'),
                        notes: $request->input('notes'),
                        referredByDoctor: $request->input('referred_by_doctor'),
                    );
                }

                return route('public.booking.confirm', [
                    'doctor_slug' => $doctor->booking_slug,
                    'appointment' => $appointment->id,
                    'token' => $appointment->share_token,
                ]);
            });

            if ($redirectUrl === null) {
                return back()->withInput()->withErrors(['appointment_time' => 'طلبك قيد المعالجة حالياً. يرجى الانتظار.']);
            }

            return redirect($redirectUrl);

        } catch (DuplicateBookingException $e) {
            return back()
                ->withInput()
                ->withErrors(['appointment_date' => $e->getMessage()]);
        } catch (SlotUnavailableException $e) {
            return back()
                ->withInput()
                ->withErrors(['appointment_time' => $e->getMessage()]);
        } catch (\Exception $e) {
            Log::error('Failed booking appointment: '.$e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['appointment_time' => 'حدث خطأ غير متوقع أثناء الحجز. يرجى المحاولة مرة أخرى.']);
        }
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
