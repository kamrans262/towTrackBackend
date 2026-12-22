<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class TwilioNotifyService
{
    protected $twilio;

    public function __construct()
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');

        $this->twilio = new Client($sid, $token);
    }

    public function sendSms($to, $message)
    {
        // $to = '+923244531747';
        try {
            $from = config('services.twilio.from');

            $this->twilio->messages->create($to, [
                'from' => $from,
                'body' => $message
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Twilio SMS failed: ' . $e->getMessage());
            // return false;
        }
    }

    public function sendNotifications($task,$cleaner)
    {
        $data = [
            'data' => [
                'cleaner' => [
                    'name' => $cleaner->name,
                    'email' => $cleaner->email,
                ],
                'customer' => [
                    'name' => $task->client_name,
                    'address' => $task->location,
                ],
                'appointment' => [
                    'date' => $task->date,
                    'time' => $task->time,
                ]
            ]
        ];

                // Cleaner email
        sendMail([
            'to' => $cleaner->email,
            'subject' => 'New Appointment Assigned',
            'view' => 'emails.appointments.cleaner',
            'data' => $data['data']
        ]);

        // Customer email
        sendMail([
            'to' => $task->email,
            'subject' => 'Appointment Created',
            'view' => 'emails.appointments.customer',
            'data' => $data['data']
        ]);

        // dd($task->contact, $cleaner->phone);

        try {
            $this->sendSms($task->contact, customerSms($task));
            $this->sendSms($cleaner->phone, customerSms($task,$cleaner));
        } catch (\Exception $e) {
            Log::error('Twilio SMS failed: ' . $e->getMessage());
            // return false;
        }



    }
}
