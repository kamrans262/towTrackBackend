<?php

namespace App\Http\Controllers\Front;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Services\AlertVerificationService;
use App\Traits\SendFirebaseNotificationTrait;
use Illuminate\Validation\ValidationException;

class AlertController extends Controller
{
    use SendFirebaseNotificationTrait;

    public function index()
    {
        $alerts = Alert::withCount('upvotes')
            ->withCount('downvotes')
            ->with([
                'upvotes:user_id,alert_id',   // ✅ sirf user_id aur alert_id
                'downvotes:user_id,alert_id'
            ])->where('user_id', auth()->id())->latest()->paginate(10);
        return view('front.alerts.my-alerts', compact('alerts'));
    }

    public function myVerifiedAlerts(Request $reqeust)
    {
        $user = auth()->user();
        $alerts = Alert::withCount('upvotes')->withCount('downvotes')->where('user_id',$user->id)->where('status','verified')->latest()->paginate(10);

        return view('front.alerts.my-verified-alerts', compact('alerts'));
    }

    public function create()
    {
        return view('front.alerts.create');
    }

    public function store(Request $request, AlertVerificationService $alertService)
    {
        // ✅ Validation
        $validated = $request->validate([
            'date' => 'required|date',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'alert_type' => 'required|string',
            'comments' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ File Upload (if any)
        $path = $request->hasFile('image')
            ? uploadFile($request->file('image'), 'reports/')
            : null;

        // ✅ Get Address from Lat/Lng
        try {
            $location = getAddressFromLatLng($request->latitude, $request->longitude);
        } catch (\Exception $e) {
            $location = 'No Location';
        }

        // ✅ Create Alert
        $alert = Alert::create([
            'user_id' => auth()->id(),
            'vehicle_id' => $request->vehicle_id,
            'date' => $request->date,
            'location' => $location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alert_type' => $request->alert_type,
            'comments' => $request->comments,
            'image_path' => $path,
        ]);
        $alertService->addReward($alert->user, 0.10);

        // ✅ Notify nearby users
        try {
            $users = $alertService->getNearbyUsers($request->latitude, $request->longitude);
            foreach ($users as $user) {
                if ($u = @$user->user) {
                    $this->notifyUser(
                        $u,
                        "🚨 New Alert Nearby",
                        "An alert has been created near you!",
                        $alert
                    );
                }
            }
        } catch (\Throwable $th) {
            // silently ignore notification errors
        }

        // ✅ Return proper response based on request type
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Alert created successfully!',
                'data' => $alert,
            ], 200);
        }

        // ✅ Fallback for normal form submissions
        return redirect()
        ->route('alerts.index')
        ->with('success', 'Alert created successfully!');
    }


    public function edit($id)
    {
        $alert = Alert::findOrFail($id);
        return view('front.alerts.edit', compact('alert'));
    }

    public function update(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);

        $validated = $request->validate([
            'date' => 'sometimes|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alert_type' => 'sometimes|string',
            'comments' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $alert->fill($request->only(['date', 'alert_type', 'comments']));
        // ✅ Handle image upload (local or IONOS)
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($alert->image_path) {
                try {
                    // Case 1: Old image stored locally (public/uploads)
                    // if (str_contains($alert->image_path, 'uploads/')) {
                    //     $oldImagePath = public_path(str_replace(asset(''), '', $alert->image_path));
                    //     if (file_exists($oldImagePath)) {
                    //         @unlink($oldImagePath);
                    //     }
                    // }
                    // Case 2: Old image stored remotely on IONOS
                    if (str_contains($alert->image_path, 'ionoscdn.com') || str_contains($alert->image_path, 'objectstorage')) {
                        // Get filename from URL
                        $path = basename(parse_url($alert->image_path, PHP_URL_PATH));
                        if ($path) {
                            Storage::disk('ionos')->delete($path);
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to delete old image: ' . $e->getMessage());
                }
            }

            // ✅ Upload new image to IONOS
            $alert->image_path = uploadFile($request->file('image'), 'reports');
        }

        // ✅ Update location if new coordinates provided
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $alert->latitude = $request->latitude;
            $alert->longitude = $request->longitude;
            $alert->location = getAddressFromLatLng($request->latitude, $request->longitude);
        }

        // ✅ Update other fields
        $alert->save();

        return redirect()->route('alerts.index')->with('success', 'Alert updated successfully!');
    }

    public function destroy($id)
    {
        $alert = Alert::findOrFail($id);
        $alert->delete();

        return redirect()->route('alerts.index')->with('success', 'Alert deleted successfully!');
    }

    public function show($id)
    {
        $alert = Alert::withCount('upvotes')->withCount('downvotes')->findOrFail($id);
        return view('front.alerts.show', compact('alert'));
    }

    public function notifyUser($user,$title,$body,$alert)
    {
        $tokens = @$user->devices()->pluck('device_token')->toArray() ?? [];

        if (count($tokens)) {
            $data = (object) [
                'title' => $title,
                'short_description' => $body,
            ];

            $not = $this->sendFirebaseNotification($tokens, $data,$alert);
        }

        return response()->json(['success' => true]);
    }

    public function communityAlerts(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitude'  => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Fetch alerts using your distance logic
       $alerts = $this->getCommunityAlerts($latitude,$longitude,48);

        return view('front.alerts.community', compact('alerts'));
    }

    public function getCommunityAlerts($latitude,$longitude,$radius = 1.7,$days = 14,$status = null)
    {
        return Alert::select('*')
            ->withCount('upvotes')->withCount('downvotes')
            ->with([
                'upvotes:user_id,alert_id',   // ✅ sirf user_id aur alert_id
                'downvotes:user_id,alert_id'
            ])
            ->selectRaw(
                "(6371 * acos(cos(radians(?)) * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                [$latitude, $longitude, $latitude]
            )
            ->having("distance", "<=", $radius)
            ->where('created_at', '>=', now()->subDays($days)) // ✅ last 14 days alerts only
            ->where('user_id', '!=', auth()->id()) // ✅ exclude current user's alerts
            ->when($status,function($q){
                $q->where('status','verified');
            })
            ->orderBy("distance", "asc")
            ->paginate(10)
            ->withQueryString();

    }

    public function list(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitude'  => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Fetch alerts using your distance logic
       $alerts = $this->getCommunityAlerts($latitude,$longitude,48);

        return view('front.alerts.community', compact('alerts'));
    }



}
