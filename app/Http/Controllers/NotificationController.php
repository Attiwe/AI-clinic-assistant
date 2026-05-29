<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'تم تحديد جميع التنبيهات كمقروءة.');
    }

    public function markAsRead($id)
    {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);

        return back();
    }

    public function destroy($id)
    {
        auth()->user()->notifications()->where('id', $id)->delete();

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (! empty($ids)) {
            auth()->user()->notifications()->whereIn('id', $ids)->delete();

            return back()->with('success', 'تم حذف الإشعارات المحددة بنجاح.');
        }

        return back()->with('error', 'يرجى تحديد إشعارات أولاً لحذفها.');
    }

    public function sync(): JsonResponse
    {
        $doctor = auth()->user();

        $notifications = $doctor->notifications()
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'unread_count' => $doctor->unreadNotificationsCount(),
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
