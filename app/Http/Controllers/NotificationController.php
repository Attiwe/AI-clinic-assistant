<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $doctor = current_doctor();
        $notifications = $doctor ? $doctor->notifications()->latest()->paginate(20) : collect();

        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        $doctor = current_doctor();
        if ($doctor) {
            $doctor->notifications()->whereNull('read_at')->update(['read_at' => now()]);
            $doctor->clearUnreadNotificationsCache();
        }

        return back()->with('success', 'تم تحديد جميع التنبيهات كمقروءة.');
    }

    public function markAsRead($id)
    {
        $doctor = current_doctor();
        if ($doctor) {
            $doctor->notifications()->where('id', $id)->update(['read_at' => now()]);
            $doctor->clearUnreadNotificationsCache();
        }

        return back();
    }

    public function destroy($id)
    {
        $doctor = current_doctor();
        if ($doctor) {
            $doctor->notifications()->where('id', $id)->delete();
            $doctor->clearUnreadNotificationsCache();
        }

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (! empty($ids)) {
            $doctor = current_doctor();
            if ($doctor) {
                $doctor->notifications()->whereIn('id', $ids)->delete();
                $doctor->clearUnreadNotificationsCache();
            }

            return back()->with('success', 'تم حذف الإشعارات المحددة بنجاح.');
        }

        return back()->with('error', 'يرجى تحديد إشعارات أولاً لحذفها.');
    }

    public function click($id)
    {
        $doctor = current_doctor();
        abort_unless($doctor, 403);
        $notification = $doctor->notifications()->findOrFail($id);

        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
            $doctor->clearUnreadNotificationsCache();
        }

        $redirectUrl = route('dashboard');

        if ($notification->type === 'ai_escalation') {
            if (! empty($notification->data) && ! empty($notification->data['follow_up_id'])) {
                $redirectUrl = route('follow-ups.show', $notification->data['follow_up_id']);
            } elseif (! empty($notification->data) && ! empty($notification->data['conversation_id'])) {
                $conv = AiConversation::find($notification->data['conversation_id']);
                if ($conv && $conv->follow_up_id) {
                    $redirectUrl = route('follow-ups.show', $conv->follow_up_id);
                } else {
                    $redirectUrl = route('follow-ups.index');
                }
            } else {
                $redirectUrl = route('follow-ups.index');
            }
        } elseif (in_array($notification->type, ['new_online_booking', 'appointment_booked'])) {
            $redirectUrl = route('appointments.index');
        } elseif ($notification->type === 'medical_request_status_changed') {
            if (! empty($notification->data) && ! empty($notification->data['request_id'])) {
                $redirectUrl = route('medical-requests.show', $notification->data['request_id']);
            } else {
                $redirectUrl = route('medical-requests.global-index');
            }
        }

        return redirect($redirectUrl);
    }

    public function sync(): JsonResponse
    {
        $doctor = current_doctor();
        if (! $doctor) {
            return response()->json([
                'unread_count' => 0,
                'unread_followups_count' => 0,
                'notifications' => [],
            ]);
        }

        $notifications = $doctor->notifications()
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'unread_count' => $doctor->unreadNotificationsCount(),
            'unread_followups_count' => $doctor->unreadFollowupsCount(),
            'notifications' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'body' => $n->body,
                'priority' => $n->priority,
                'created_at_human' => $n->created_at->diffForHumans(),
                'is_read' => ! is_null($n->read_at),
            ]),
        ]);
    }
}
