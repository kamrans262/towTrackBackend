<?php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Campus;
use Illuminate\Support\Str;
use App\Models\EmployeeCampus;
use Spatie\Permission\Models\Role;
use App\Models\DeliveryTaskHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Models\PayoutRequest;




function sendMail($data)
{
    $fromAddress = $data['mail_from'] ?? config('mail.from.address');
    $fromName = $data['project'] ?? config('mail.from.name', 'TowTrackWhiz');

    Mail::send($data['view'], ['data' => $data['data']], function ($message) use ($data, $fromAddress, $fromName) {
        $message->to($data['to'], $data['data']['name'] ?? '')
        ->from($fromAddress, $fromName)
          ->subject($data['subject']);
    });
}

function uploadFile($file,$path = null)
{

    return uploadToIonosBucket($file);
    // Define the destination path inside the 'public/uploads' directory
    $d = $path ? 'uploads/'.$path : 'uploads';
    $destinationPath = public_path($d);
    // Generate a unique file name to prevent overwriting
    $fileName = time() . '_' . $file->getClientOriginalName();

    // Move the file to the public/uploads directory
    $file->move($destinationPath, $fileName);

    if($path)
    {
        return asset('uploads/'.$path.'/' . $fileName);
    }

    // Return the public URL to the uploaded file
    return asset('uploads/' . $fileName);
}

function uploadToIonosBucket($file)
{
    try{
        $extension = $file->getClientOriginalExtension();
        $randomName = Str::random(20).time() . '.' . $extension;
        $saved = Storage::disk('ionos')->put(
            $randomName,
            file_get_contents($file->getRealPath()),
            ['visibility' => 'public']
        );
        if (!$saved) {
            throw new \RuntimeException('Object storage reported an unsuccessful write.');
        }
        $fileUrl = Storage::disk('ionos')->url($randomName);

        return $fileUrl ?: null;
    } catch (\Throwable $e) {
        \Log::error('Tow attachment upload failed', ['error' => $e->getMessage()]);
        return null;
    }
}


if (!function_exists('getCurrentCycle')) {
    function getCurrentCycle(): string
    {
        $year = now()->year;
        $month = now()->month;

        if ($year == 2025 && $month >= 7) {
            return "2025-H2"; // special case (launch Jul–Dec 2025)
        }

        if ($month >= 1 && $month <= 6) {
            return "{$year}-H1"; // Jan–Jun
        } else {
            return "{$year}-H2"; // Jul–Dec
        }
    }
}

if (!function_exists('getAddressFromLatLng')) {
    function getAddressFromLatLng($lat, $lng)
    {
        $apiKey = config('services.google.api');
        \Log::info($apiKey);
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$lat},{$lng}&key={$apiKey}";

        $response = file_get_contents($url);
        $json = json_decode($response, true);

        if (!empty($json['results'][0]['formatted_address'])) {
            return $json['results'][0]['formatted_address'];
        }

        return 'no location';
    }
}



if (!function_exists('pendingPayoutCount')) {
    function pendingPayoutCount()
    {
        return PayoutRequest::where('status','!=', 'paid')->where('status','!=', 'denied')->count();
    }
}
