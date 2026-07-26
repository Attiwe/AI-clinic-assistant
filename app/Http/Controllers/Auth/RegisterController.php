<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ApprovalStatus;
use App\Enums\SpecialtyType;
use App\Events\DoctorRegistered;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Doctor::class, 'unique:staff_members,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'clinic_name' => ['required', 'string', 'max:255'],
            'clinic_address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'specialty' => ['required', 'string', Rule::in(array_column(SpecialtyType::cases(), 'value'))],
        ]);

        $doctor = Doctor::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'clinic_name' => $request->clinic_name,
            'clinic_address' => $request->clinic_address,
            'phone' => $request->phone,
            'specialty' => $request->specialty,
            'subscription_plan' => 'trial',
            'subscription_ends_at' => now()->addDays(14),
            'approval_status' => ApprovalStatus::Pending,
            'is_active' => false,
            'working_hours' => [
                'saturday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'sunday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'monday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'tuesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'wednesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'thursday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                'friday' => ['open' => null, 'close' => null, 'is_open' => false], // Closed on Fridays
            ],
        ]);

        $doctor->branches()->create([
            'name' => $doctor->clinic_name,
            'phone' => $doctor->phone,
            'address' => $doctor->clinic_address,
            'specialty' => $doctor->specialty,
            'working_hours' => $doctor->working_hours,
            'is_active' => true,
            'is_default' => true,
        ]);

        DoctorRegistered::dispatch($doctor);

        return redirect()->route('approval.pending')
            ->with('success', 'تم إنشاء حسابك بنجاح! يرجى انتظار موافقة الإدارة.');
    }
}
