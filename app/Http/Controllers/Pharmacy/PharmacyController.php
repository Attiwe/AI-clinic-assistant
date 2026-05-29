<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Notifications\DoctorAlertNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    /**
     * Display the pharmacy's dashboard with its prescriptions.
     */
    public function index(Request $request)
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $prescriptions = $pharmacy->prescriptions()
            ->with(['doctor', 'patient', 'appointment'])
            ->orderBy('pivot_created_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('pharmacy.dashboard', compact('prescriptions', 'pharmacy'));
    }

    /**
     * Display the detailed view of a prescription.
     */
    public function show(Request $request, $id)
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $prescription = $pharmacy->prescriptions()
            ->with(['doctor', 'patient', 'appointment'])
            ->findOrFail($id);

        // Update the status to 'viewed' if it's currently 'pending' or 'sent'
        $pivot = $prescription->pivot;
        if (in_array($pivot->status, ['pending', 'sent'])) {
            $pharmacy->prescriptions()->updateExistingPivot($id, [
                'status' => 'viewed',
            ]);
        }

        return view('pharmacy.prescriptions.show', compact('prescription', 'pharmacy'));
    }

    /**
     * Mark the prescription as completed/dispensed by the pharmacy.
     */
    public function complete(Request $request, $id)
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $prescription = $pharmacy->prescriptions()->findOrFail($id);

        $pharmacy->prescriptions()->updateExistingPivot($id, [
            'status' => 'completed',
        ]);

        // Send a notification to the doctor that the medication has been dispensed successfully
        $prescription->doctor->notify(new DoctorAlertNotification(
            'تم صرف الدواء بنجاح',
            "تم صرف دواء ({$prescription->medication_name}) للمريض ({$prescription->patient->name}) بواسطة صيدلية ({$pharmacy->name}).",
            'normal',
            [
                'prescription_id' => $prescription->id,
                'appointment_id' => $prescription->appointment_id,
            ]
        ));

        return redirect()->route('pharmacy.prescriptions.show', $id)
            ->with('success', 'تم تحديد الوصفة الطبية كمكتملة وصُرفت بنجاح وإرسال تنبيه للطبيب.');
    }

    /**
     * Display a listing of the pharmacy's notifications.
     */
    public function notifications(Request $request)
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $notifications = $pharmacy->notifications()
            ->latest()
            ->paginate(15);

        return view('pharmacy.notifications.index', compact('notifications', 'pharmacy'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markNotificationAsRead(Request $request, $id)
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $notification = $pharmacy->notifications()->findOrFail($id);
        $notification->update(['read_at' => now()]);

        return back()->with('success', 'تم تحديد التنبيه كمقروء.');
    }

    public function deleteNotification(Request $request, $id)
    {
        $pharmacy = Auth::guard('pharmacy')->user();
        $pharmacy->notifications()->where('id', $id)->delete();

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    public function bulkDeleteNotifications(Request $request)
    {
        $pharmacy = Auth::guard('pharmacy')->user();
        $ids = $request->input('ids', []);
        if (! empty($ids)) {
            $pharmacy->notifications()->whereIn('id', $ids)->delete();

            return back()->with('success', 'تم حذف الإشعارات المحددة بنجاح.');
        }

        return back()->with('error', 'يرجى تحديد إشعارات أولاً لحذفها.');
    }

    /**
     * Poll/Sync the latest prescriptions and stats for the pharmacy.
     */
    public function pollPrescriptions(Request $request): JsonResponse
    {
        $pharmacy = Auth::guard('pharmacy')->user();

        $prescriptions = $pharmacy->prescriptions()
            ->with(['doctor', 'patient', 'appointment'])
            ->orderBy('pivot_created_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        $unreadNotificationsCount = $pharmacy->unreadNotificationsCount();

        // Calculate counts
        $allPrescriptions = $pharmacy->prescriptions()->get();
        $pendingCount = $allPrescriptions->filter(fn ($p) => in_array($p->pivot->status, ['pending', 'sent']))->count();
        $viewedCount = $allPrescriptions->filter(fn ($p) => $p->pivot->status === 'viewed')->count();
        $completedCount = $allPrescriptions->filter(fn ($p) => $p->pivot->status === 'completed')->count();

        return response()->json([
            'prescriptions' => $prescriptions->map(fn ($p) => [
                'id' => $p->id,
                'prescription_date' => $p->prescription_date->format('Y-m-d'),
                'patient_name' => $p->patient->name,
                'patient_phone' => $p->patient->phone,
                'doctor_name' => $p->doctor->name,
                'medication_name' => $p->medication_name,
                'dosage' => $p->dosage,
                'frequency' => $p->frequency,
                'status' => $p->pivot->status,
                'detail_url' => route('pharmacy.prescriptions.show', $p->id),
            ]),
            'unread_notifications_count' => $unreadNotificationsCount,
            'stat_pending' => $pendingCount,
            'stat_viewed' => $viewedCount,
            'stat_completed' => $completedCount,
        ]);
    }
}
