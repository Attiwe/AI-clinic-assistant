<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Models\ServiceProviderNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display listing of notifications.
     */
    public function index()
    {
        $provider = Auth::guard('service_provider')->user();

        $notifications = ServiceProviderNotification::where('service_provider_id', $provider->id)
            ->latest()
            ->paginate(15);

        // Mark all as read when visiting index page
        ServiceProviderNotification::where('service_provider_id', $provider->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('service-provider.notifications.index', compact('notifications'));
    }

    /**
     * Mark specific notification as read.
     */
    public function markAsRead(int $id)
    {
        $provider = Auth::guard('service_provider')->user();

        $notification = ServiceProviderNotification::where('service_provider_id', $provider->id)
            ->findOrFail($id);

        $notification->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete notification.
     */
    public function destroy(int $id)
    {
        $provider = Auth::guard('service_provider')->user();

        $notification = ServiceProviderNotification::where('service_provider_id', $provider->id)
            ->findOrFail($id);

        $notification->delete();

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    /**
     * Clear all notifications.
     */
    public function bulkDestroy()
    {
        $provider = Auth::guard('service_provider')->user();

        ServiceProviderNotification::where('service_provider_id', $provider->id)->delete();

        return back()->with('success', 'تم تفريغ قائمة الإشعارات بالكامل.');
    }

    /**
     * Sync notifications for real-time polling (JSON).
     */
    public function sync()
    {
        $provider = Auth::guard('service_provider')->user();
        if (! $provider) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $notifications = ServiceProviderNotification::where('service_provider_id', $provider->id)
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'unread_count' => $provider->unreadNotificationsCount(),
            'notifications' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'body' => $n->body,
                'data' => $n->data,
                'created_at_human' => $n->created_at->diffForHumans(),
                'is_read' => ! is_null($n->read_at),
            ]),
        ]);
    }
}
