<?php

namespace App;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendNotification(
        User $user,
        string $title,
        string $body,
        string $type = 'announcement',
        ?string $relatedModel = null,
        ?string $relatedId = null,
        ?array $channels = null
    ): ?Notification {
        // Get user's notification preferences
        $preference = $user->notificationPreference ?? NotificationPreference::create(['user_id' => $user->id]);

        // Check if this notification type is enabled
        if (! $this->isNotificationTypeEnabled($preference, $type)) {
            return null;
        }

        // Use provided channels or user's preferred channels
        $channels = $channels ?? $preference->channels ?? ['email'];

        // Create notification record
        $notification = Notification::create([
            'school_id' => $user->school_id,
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'related_model' => $relatedModel,
            'related_id' => $relatedId,
            'channels' => $channels,
            'status' => 'pending',
        ]);

        // Check quiet hours
        if ($preference->isInQuietHours()) {
            return $notification;
        }

        // Send via configured channels
        try {
            foreach ($channels as $channel) {
                match ($channel) {
                    'email' => $this->sendEmail($user, $notification),
                    'sms' => $this->sendSMS($user, $notification),
                    'whatsapp' => $this->sendWhatsApp($user, $notification),
                    default => null,
                };
            }

            $notification->markAsSent();
        } catch (\Exception $e) {
            Log::error("Notification failed for user {$user->id}: {$e->getMessage()}");
            $notification->markAsFailed($e->getMessage());
        }

        return $notification;
    }

    public function sendBulkNotification(
        array $userIds,
        string $title,
        string $body,
        string $type = 'announcement',
        ?array $channels = null
    ): array {
        $users = User::whereIn('id', $userIds)->get();
        $notifications = [];

        foreach ($users as $user) {
            $notification = $this->sendNotification($user, $title, $body, $type, channels: $channels);
            if ($notification) {
                $notifications[] = $notification;
            }
        }

        return $notifications;
    }

    private function isNotificationTypeEnabled(NotificationPreference $preference, string $type): bool
    {
        return match ($type) {
            'fee_reminder' => $preference->fee_reminders,
            'exam_result' => $preference->exam_results,
            'attendance_alert' => $preference->attendance_alerts,
            'announcement' => $preference->announcements,
            default => true,
        };
    }

    private function sendEmail(User $user, Notification $notification): void
    {
        // Implement email sending with your email driver
        Log::info("Email notification sent to {$user->email}", [
            'title' => $notification->title,
            'type' => $notification->type,
        ]);
    }

    private function sendSMS(User $user, Notification $notification): void
    {
        // Implement SMS sending via Liberian telecom APIs (Orange, Africell, MTN)
        Log::info("SMS notification queued for {$user->phone}", [
            'title' => $notification->title,
            'type' => $notification->type,
        ]);
    }

    private function sendWhatsApp(User $user, Notification $notification): void
    {
        // Implement WhatsApp sending via WhatsApp Business API
        Log::info("WhatsApp notification queued for {$user->phone}", [
            'title' => $notification->title,
            'type' => $notification->type,
        ]);
    }
}
