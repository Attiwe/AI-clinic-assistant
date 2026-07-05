<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        $doctor = auth()->user();
        $doctor->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        $doctor->clearUnreadNotificationsCache();

        return back()->with('success', 'تم تحديد جميع التنبيهات كمقروءة.');
    }

    public function markAsRead($id)
    {
        $doctor = auth()->user();
        $doctor->notifications()->where('id', $id)->update(['read_at' => now()]);
        $doctor->clearUnreadNotificationsCache();

        return back();
    }

    public function destroy($id)
    {
        $doctor = auth()->user();
        $doctor->notifications()->where('id', $id)->delete();
        $doctor->clearUnreadNotificationsCache();

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (! empty($ids)) {
            $doctor = auth()->user();
            $doctor->notifications()->whereIn('id', $ids)->delete();
            $doctor->clearUnreadNotificationsCache();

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

    /**
     * Server-Sent Events stream — pushes new doctor notifications in real-time.
     * The browser keeps this connection open; events are pushed the moment
     * a new DoctorNotification is inserted (by the Listener).
     */
    public function stream(): StreamedResponse
    {
        $doctor = auth()->user();

        return response()->stream(function () use ($doctor) {
            // Disable output buffering so events are flushed immediately to browser
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            // Start tracking from the latest existing notification id
            $lastId = $doctor->notifications()->latest()->value('id') ?? 0;

            // Send an initial connected event so the client knows the stream is live
            echo "event: connected\n";
            echo "data: {\"status\":\"ok\"}\n\n";
            flush();

            $maxIterations = 12; // ~60 seconds with 5s sleep — reconnect before typical timeout

            for ($i = 0; $i < $maxIterations; $i++) {
                if (connection_aborted()) {
                    break;
                }

                // Poll DB for any notifications newer than the last seen id
                $newNotifications = $doctor->notifications()
                    ->where('id', '>', $lastId)
                    ->latest()
                    ->get();

                if ($newNotifications->isNotEmpty()) {
                    $lastId = $newNotifications->first()->id;

                    $payload = $newNotifications->map(fn ($n) => [
                        'id' => $n->id,
                        'title' => $n->title,
                        'body' => $n->body,
                        'priority' => $n->priority,
                        'created_at_human' => $n->created_at->diffForHumans(),
                        'is_read' => ! is_null($n->read_at),
                    ])->values()->toArray();

                    echo "event: notification\n";
                    echo 'data: '.json_encode([
                        'notifications' => $payload,
                        'unread_count' => $doctor->unreadNotificationsCount(),
                    ])."\n\n";
                    flush();
                } else {
                    // Heartbeat ping to keep the connection alive
                    echo ": ping\n\n";
                    flush();
                }

                sleep(5);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-store',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ]);
    }
}
