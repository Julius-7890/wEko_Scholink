<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function preferences()
    {
        $user = auth()->user();
        $preference = $user->notificationPreference ?? NotificationPreference::create(['user_id' => $user->id]);

        return view('notifications.preferences', compact('preference'));
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['in:email,sms,whatsapp'],
            'fee_reminders' => ['boolean'],
            'exam_results' => ['boolean'],
            'attendance_alerts' => ['boolean'],
            'announcements' => ['boolean'],
            'quiet_hours_start' => ['nullable', 'date_format:H:i'],
            'quiet_hours_end' => ['nullable', 'date_format:H:i'],
        ]);

        $preference = auth()->user()->notificationPreference ?? new NotificationPreference(['user_id' => auth()->id()]);
        $preference->fill($validated)->save();

        return redirect()->back()->with('success', 'Notification preferences updated');
    }

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        // Optional: Add read_at column to notifications table if you want to track read status
        return redirect()->back();
    }
}
