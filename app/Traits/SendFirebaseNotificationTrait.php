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

            $message = CloudMessage::new()
                ->withNotification(Notification::create($data->title, $data->short_description))
                ->withData(['payload' => $payload])
                ->withDefaultSounds();

            $response = $messaging->sendMulticast($message, $deviceTokens);

            return true;
        } catch (MessagingException | FirebaseException $e) {
            return false;
        }
    }
}
