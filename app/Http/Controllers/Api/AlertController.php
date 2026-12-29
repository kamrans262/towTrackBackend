<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use App\Services\AlertVerificationService;
use App\Traits\SendFirebaseNotificationTrait;
use Illuminate\Support\Facades\Artisan;

class AlertController extends Controller
{
    use SendFirebaseNotificationTrait;
    public function store(Request $request,AlertVerificationService $alertService)
    {
            // Prevent timeout
        set_time_limit(0); // unlimited execution time
        ini_set('max_execution_time', 0); // PHP level

        // Older Flutter releases send Dart enum names (camelCase); normalize
        // before validation to the snake_case values stored in MySQL.
        $type = (string) $request->input('alert_type', '');
        $normalizedType = match ($type) {
            'towTruckSeen' => 'tow_truck_seen',
            'carBeingTowed' => 'car_being_towed',
            'signagePosted' => 'signage_posted',
            default => $type,
        };
        $request->merge(['alert_type' => $normalizedType]);

        try {
                $validated =  $request->validate([
                    'date'         => 'required|date',
                    'latitude'     => 'required|numeric|between:-90,90',
                    'longitude'    => 'required|numeric|between:-180,180',
                    'location'     => 'nullable|string|max:1024',
                    'alert_type'   => 'required|in:tow_truck_seen,car_being_towed,signage_posted',
                    'comments'     => 'nullable|string',
                    'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }



        $path = null;
        $photoUploadFailed = false;
        if ($request->hasFile('image')) {
            $path = uploadFile($request->file('image'), 'reports/');
            // The photo is optional. Keep the report even if both storage
            // destinations fail, and tell the user the report saved without it.
            $photoUploadFailed = !$path;
        }

        // The mobile location picker already reverse-geocodes this spot.
        // Avoid blocking each report on another outbound Maps HTTP request.
        $location = trim((string) ($validated['location'] ?? ''));
        if ($location === '' || str_starts_with($location, 'Current location') ||
            str_starts_with($location, 'Tap on map')) {
            $location = $request->latitude . ', ' . $request->longitude;
        }

        $report = Alert::create([
            'user_id'    => auth()->id(), // logged-in user
            'vehicle_id' => $request->vehicle_id ?? null,
            'date'       => $request->date,
            'location'   => $location,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
            'alert_type' => $request->alert_type,
            'comments'   => $request->comments,
            'image_path' => $path,
        ]);

        if (in_array($report->alert_type, ['tow_truck_seen', 'car_being_towed'], true)) {
            $this->refreshTowingPatternsAt(
                (float) $report->latitude,
                (float) $report->longitude,
                (int) $report->id
            );
        }

        // These are best-effort side effects. A successful database insert must
        // still return success if rewards or FCM are temporarily unavailable.
        try {
            $alertService->addReward($report->user, 0.10);
        } catch (\Throwable $e) {
            \Log::warning('Tow report reward failed', ['alert_id' => $report->id, 'error' => $e->getMessage()]);
        }

        try {
            $users = $alertService->getNearbyUsers($request->latitude, $request->longitude);
            foreach ($users as $nearbyUser) {
                $user = $nearbyUser->user;
                if ($user) {
                    try {
                        $this->notifyUser($user, '🚨 New Alert Nearby',
                            'An alert has been created within 1.6KM of your location. Please check the app for details.',
                            $report);
                    } catch (\Throwable $e) {
                        \Log::warning('Tow report notification failed', ['alert_id' => $report->id, 'error' => $e->getMessage()]);
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Tow report nearby user lookup failed', ['alert_id' => $report->id, 'error' => $e->getMessage()]);
        }

        return response()->json([
            'status'  => true,
            'message' => $photoUploadFailed
                ? 'Tow report saved, but the photo could not be uploaded.'
                : 'Tow report created successfully',
            'data'    => $report,
        ]);
    }


    public function update(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);

        try {
                $validated =     $request->validate([
                'date'         => 'sometimes|date',
                'latitude'     => 'nullable|numeric',
                'longitude'    => 'nullable|numeric',
                'alert_type'   => 'sometimes|string',
                'comments'     => 'nullable|string',
                'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }


        $oldLatitude = $alert->latitude;
        $oldLongitude = $alert->longitude;
        $wasTowReport = in_array($alert->alert_type, ['tow_truck_seen', 'car_being_towed'], true);

        // File update
        if ($request->hasFile('image')) {
            $path = uploadFile($request->file('image'), 'reports/');
            $alert->image_path = $path;
        }

        // Latitude/Longitude update → Location auto set
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $alert->latitude  = $request->latitude;
            $alert->longitude = $request->longitude;
            $alert->location  = getAddressFromLatLng($request->latitude, $request->longitude);
        }

        // Other fields update
        $alert->fill($request->only([
            'date', 'alert_type', 'comments'
        ]));

        $alert->save();

        $isTowReport = in_array($alert->alert_type, ['tow_truck_seen', 'car_being_towed'], true);
        if ($wasTowReport && is_numeric($oldLatitude) && is_numeric($oldLongitude)) {
            $this->refreshTowingPatternsAt((float) $oldLatitude, (float) $oldLongitude, (int) $alert->id);
        }
        if ($isTowReport && is_numeric($alert->latitude) && is_numeric($alert->longitude) &&
            (!$wasTowReport || $oldLatitude != $alert->latitude || $oldLongitude != $alert->longitude)) {
            $this->refreshTowingPatternsAt((float) $alert->latitude, (float) $alert->longitude, (int) $alert->id);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Alert updated successfully',
            'data'    => $alert,
        ]);
    }

    public function destroy($id)
    {
        $alert = Alert::findOrFail($id);

        $latitude = $alert->latitude;
        $longitude = $alert->longitude;
        $wasTowReport = in_array($alert->alert_type, ['tow_truck_seen', 'car_being_towed'], true);

        $alert->delete();

        if ($wasTowReport && is_numeric($latitude) && is_numeric($longitude)) {
            $this->refreshTowingPatternsAt((float) $latitude, (float) $longitude, (int) $alert->id);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Alert deleted successfully',
        ]);
    }

    public function getCommunityAlerts($latitude,$longitude,$radius = 15,$days = 21,$status = null)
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
            ->where('created_at', '>=', now()->subDays($days)) // ✅ last 21 days alerts only
            ->when($status,function($q){
                $q->where('status','verified');
            })
            ->orderBy("distance", "asc")
            ->get();
    }

    public function list(Request $request)
    {
        $user = auth()->user();

        try {
            $validated = $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
            ], 422);
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        $alerts = $this->getCommunityAlerts($latitude,$longitude,48);

        return response()->json([
            'success' => true,
            'alerts'  => $alerts,
        ]);
    }

    public function mapList(Request $request)
    {
        $user = auth()->user();

        try {
            $validated = $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
            ], 422);
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // 'verified';
        $alerts = $this->getCommunityAlerts($latitude,$longitude,15,21);

        return response()->json([
            'success' => true,
            'alerts'  => $alerts,
        ]);
    }

    public function myAlerts(Request $reqeust)
    {
        $user = auth()->user(); $user = auth()->user();
        $alerts = Alert::withCount('upvotes')->withCount('downvotes')->where('user_id',$user->id)->latest()->get();

        return [
            'success' => true,
            'alerts' => $alerts,
        ];
    }

    public function myVerifiedAlerts(Request $reqeust)
    {
        $user = auth()->user();
        $alerts = Alert::withCount('upvotes')->withCount('downvotes')->where('user_id',$user->id)->where('status','verified')->get();

        return [
            'success' => true,
            'verified_alerts' => $alerts,
        ];
    }

    private function refreshTowingPatternsAt(float $latitude, float $longitude, int $alertId): void
    {
        try {
            $exitCode = Artisan::call('towing-patterns:refresh', [
                '--latitude' => $latitude,
                '--longitude' => $longitude,
            ]);

            if ($exitCode !== 0) {
                \\Log::warning('Towing pattern refresh returned a failure status', [
                    'alert_id' => $alertId,
                    'exit_code' => $exitCode,
                ]);
            }
        } catch (\\Throwable $e) {
            \\Log::warning('Towing pattern refresh failed after alert change', [
                'alert_id' => $alertId,
                'error' => $e->getMessage(),
            ]);
        }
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

}
