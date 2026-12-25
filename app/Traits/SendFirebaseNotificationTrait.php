<?php

namespace App\Traits;

use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Traits\SendFirebaseNotificationTrait;
use Kreait\Firebase\Exception\FirebaseException;
use Kreait\Firebase\Exception\MessagingException;


trait SendFirebaseNotificationTrait
{

    public function sendFirebaseNotification($deviceTokens, $data,$payload = null)
    {
        try {
            $factory = (new Factory)->withServiceAccount(base_path('storage/firebase_credentials.json'));
            $messaging = $factory->createMessaging();

            // Firebase data payloads must contain strings, never Eloquent objects.
            $payloadData = $payload === null ? '' :
                (is_scalar($payload) ? (string) $payload : json_encode($payload));
            $message = CloudMessage::new()
                ->withNotification(Notification::create($data->title, $data->short_description))
                ->withData(['payload' => $payloadData ?: ''])
                ->withDefaultSounds();

            $response = $messaging->sendMulticast($message, $deviceTokens);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Firebase notification failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
