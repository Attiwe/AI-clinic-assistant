<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Mail\DoctorApprovedMail;
use App\Mail\DoctorRejectedMail;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter');
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');

        $allowedSorts = ['name', 'clinic_name', 'subscription_plan', 'created_at', 'is_active'];
        if (! in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }
        if (! in_array($direction, ['asc', 'desc'])) {
            $direction = 'desc';
        }

        if ($filter === 'deleted') {
            $query = Doctor::onlyTrashed()->withCount(['patients', 'appointments', 'favoriteProviders']);
        } else {
            $query = Doctor::query()->withCount(['patients', 'appointments', 'favoriteProviders']);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('clinic_name', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sort, $direction);

        $doctors = $query->paginate(8)->withQueryString();

        return view('admin.doctors.index', compact('doctors', 'search', 'filter', 'sort', 'direction'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->loadCount(['patients', 'appointments', 'followUps', 'whatsappMessages', 'favoriteProviders']);

        return view('admin.doctors.show', compact('doctor'));
    }

    public function toggleActive(Doctor $doctor)
    {
        $doctor->update(['is_active' => ! $doctor->is_active]);

        $status = $doctor->is_active ? 'تفعيل' : 'تعطيل';

        return back()->with('success', "تم {$status} حساب الدكتور {$doctor->name} بنجاح.");
    }

    public function approve(Doctor $doctor)
    {
        $doctor->update([
            'approval_status' => ApprovalStatus::Approved,
            'approved_at' => now(),
            'is_active' => true,
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        try {
            if (app()->environment('local')) {
                Mail::to($doctor->email)->send(new DoctorApprovedMail($doctor));
            } else {
                Mail::to($doctor->email)->queue(new DoctorApprovedMail($doctor));
            }
        } catch (\Exception $e) {
            logger()->error("Failed to send approval email to doctor {$doctor->email}: ".$e->getMessage());
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "تمت الموافقة على حساب الدكتور {$doctor->name} بنجاح.",
            ]);
        }

        return back()->with('success', "تمت الموافقة على حساب الدكتور {$doctor->name} بنجاح وتم إرسال إيميل التفعيل.");
    }

    public function reject(Request $request, Doctor $doctor)
    {
        $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor->update([
            'approval_status' => ApprovalStatus::Rejected,
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason,
            'is_active' => false,
        ]);

        try {
            if (app()->environment('local')) {
                Mail::to($doctor->email)->send(new DoctorRejectedMail($doctor, $request->rejection_reason));
            } else {
                Mail::to($doctor->email)->queue(new DoctorRejectedMail($doctor, $request->rejection_reason));
            }
        } catch (\Exception $e) {
            logger()->error("Failed to send rejection email to doctor {$doctor->email}: ".$e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "تم رفض حساب الدكتور {$doctor->name}.",
            ]);
        }

        return back()->with('success', "تم رفض حساب الدكتور {$doctor->name} وتم إرسال إيميل الإشعار.");
    }

    /**
     * Poll endpoint for real-time pending doctors count (used by Alpine.js).
     *
     * @return JsonResponse
     */
    public function pollPending()
    {
        $pendingDoctors = Doctor::pending()
            ->select('id', 'name', 'email', 'specialty', 'clinic_name', 'created_at')
            ->latest()
            ->get()
            ->map(fn (Doctor $doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->name,
                'email' => $doctor->email,
                'specialty' => $doctor->specialty,
                'clinic_name' => $doctor->clinic_name,
                'registered_at' => $doctor->created_at->diffForHumans(),
                'registered_at_formatted' => $doctor->created_at->format('Y-m-d h:i A'),
            ]);

        return response()->json([
            'count' => $pendingDoctors->count(),
            'doctors' => $pendingDoctors,
        ]);
    }

    public function extendTrial(Request $request, Doctor $doctor)
    {
        $request->validate(['days' => 'required|integer|min:1']);

        $currentEnd = $doctor->subscription_ends_at ?? now();
        $newEnd = $currentEnd->copy()->addDays((int) $request->days);

        $doctor->update([
            'subscription_ends_at' => $newEnd,
            'subscription_plan' => $doctor->subscription_plan === 'trial' ? 'trial' : $doctor->subscription_plan,
        ]);

        return back()->with('success', "تم تمديد الفترة للدكتور {$doctor->name} لمدة {$request->days} يوم.");
    }

    public function updatePlan(Request $request, Doctor $doctor)
    {
        $request->validate([
            'plan' => 'required|in:trial,basic,pro,clinic',
            'subscription_ends_at' => 'nullable|date',
            'billing_cycle' => 'nullable|in:monthly,quarterly',
        ]);

        $oldPlan = $doctor->subscription_plan;
        $newPlan = $request->plan;
        $oldCycle = $doctor->billing_cycle ?? 'monthly';
        $newCycle = $request->billing_cycle ?? $doctor->billing_cycle ?? 'monthly';

        $planData = [
            'subscription_plan' => $newPlan,
            'billing_cycle' => $newCycle,
        ];

        if ($request->filled('subscription_ends_at')) {
            $oldEndsAt = $doctor->subscription_ends_at?->format('Y-m-d');
            $dateInputMatchesOld = $request->subscription_ends_at === $oldEndsAt;

            if (($oldPlan !== $newPlan || $oldCycle !== $newCycle) && $dateInputMatchesOld) {
                if ($newPlan === 'trial') {
                    $planData['subscription_ends_at'] = now()->addDays(14);
                } elseif ($newCycle === 'quarterly') {
                    $planData['subscription_ends_at'] = now()->addMonths(3);
                } else {
                    $planData['subscription_ends_at'] = now()->addMonth();
                }
            } else {
                $planData['subscription_ends_at'] = $request->subscription_ends_at;
            }
        } else {
            if ($newPlan === 'trial') {
                $planData['subscription_ends_at'] = now()->addDays(14);
            } elseif ($newCycle === 'quarterly') {
                $planData['subscription_ends_at'] = now()->addMonths(3);
            } else {
                $planData['subscription_ends_at'] = now()->addMonth();
            }
        }

        if (in_array($request->plan, ['trial', 'basic', 'pro', 'clinic'])) {
            $planData['pharmacy_enabled'] = true;
        }

        $doctor->update($planData);

        $planLabels = [
            'trial' => 'تجريبي',
            'basic' => 'Starter',
            'pro' => 'Pro',
            'clinic' => 'Clinic',
        ];

        return back()->with('success', "تم تغيير الباقة إلى {$planLabels[$request->plan]} وتحديث تاريخ نهاية الاشتراك بنجاح.");
    }

    public function togglePharmacy(Doctor $doctor)
    {
        $newEnabledStatus = ! $doctor->pharmacy_enabled;

        $updateData = ['pharmacy_enabled' => $newEnabledStatus];
        if ($newEnabledStatus) {
            $updateData['pharmacy_requested'] = false;
        }

        $doctor->update($updateData);

        $status = $doctor->pharmacy_enabled ? 'تم تفعيل' : 'تم تعطيل';

        return back()->with('success', "{$status} ميزة صيدلية العيادة للدكتور {$doctor->name} بنجاح.");
    }

    public function destroy(Doctor $doctor)
    {
        $name = $doctor->name;
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('success', "تم حذف حساب الدكتور {$name} بنجاح.");
    }

    public function restore(Doctor $doctor)
    {
        $doctor->restore();

        return redirect()->route('admin.doctors.index', ['filter' => 'deleted'])->with('success', "تم استعادة حساب الدكتور {$doctor->name} بنجاح.");
    }

    public function forceDelete(Doctor $doctor)
    {
        $name = $doctor->name;
        $doctor->forceDelete();

        return redirect()->route('admin.doctors.index', ['filter' => 'deleted'])->with('success', "تم حذف الدكتور {$name} نهائياً وبشكل كامل من النظام.");
    }
}
