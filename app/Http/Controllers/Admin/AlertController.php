<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;
use App\Services\AlertVerificationService;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;


class AlertController extends Controller
{
    public function index()
    {
        return view('admin.alerts.index');
    }

    public function getAlerts(Request $request)
    {
        if ($request->ajax()) {
            $data = Alert::with(['user', 'vehicle'])->latest();

            return DataTables::of($data)
                ->addColumn('verified', function ($row) {
                    $checked = $row->status === 'verified' ? 'checked' : '';
                    return '<div class="form-check form-switch">
                                <input class="form-check-input toggle-verified" data-id="' . $row->id . '" type="checkbox" ' . $checked . '>
                            </div>';
                })
                ->addColumn('image', function ($row) {
                    return $row->image_path
                        ? '<img src="' . $row->image_path . '" height="60px">'
                        : '';
                })
                ->addColumn('type', function ($row) {
                    return Str::title(str_replace('_', ' ', $row->alert_type));
                })
                ->addColumn('location', fn($row) => $row->location)
                ->addColumn('car', fn($row) => optional($row->vehicle)->make ?? '-')
                ->addColumn('comments', fn($row) => Str::limit($row->comments, 50))
                ->addColumn('owner', fn($row) => ucfirst(optional($row->user)->name) ?? '-')
                ->addColumn('upvote', fn($row) => $row->upvotes()->count() ?? 0)
                ->addColumn('downvote', fn($row) => $row->downvotes()->count() ?? 0)
                ->rawColumns(['verified', 'image'])
                ->make(true);
        }
    }

    public function markVerified(Alert $alert, AlertVerificationService $service)
    {
        $result = $service->forceVerify($alert);

        return response()->json([
            'status' => 'success',
            'message' => 'Alert marked as verified by admin.',
            'alert_status' => $result['status'],
            'reward_action' => $result['reward_action']
        ]);
    }

    public function markRejected(Alert $alert)
    {
        $alert->update(['status' => 'rejected']);
        return response()->json(['status' => 'success','message' => 'Alert rejected.']);
    }

    // public function toggleVerified(Request $request,AlertVerificationService $verificationService)
    // {
    //     $request->validate([
    //         'id' => 'required|exists:alerts,id',
    //         'verified' => 'required|boolean',
    //     ]);

    //     $alert = Alert::findOrFail($request->id);
    //     $alert->status = $request->verified == 1 ? 'verified' : 'pending';
    //     $alert->upvotes = $request->verified == 1 ? $alert->upvotes +1 : $alert->upvotes -1;
    //     $alert->verified = $request->verified;
    //     $alert->save();


    //     if($request->verified == 1)
    //     {
    //         $result = $verificationService->addReward($alert->user,$alert->image ? 0.50 : 0.10);
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => $alert->verified == '1' ? 'Alert marked as Verified' : 'Alert marked as Unverified',
    //     ]);
    // }


    public function toggleVerified(Request $request, AlertVerificationService $verificationService)
{
    $request->validate([
        'id' => 'required|exists:alerts,id',
        'verified' => 'required|boolean',
    ]);

    $alert = Alert::findOrFail($request->id);

    // Update status and verified flag
    $alert->status = $request->verified == 1 ? 'verified' : 'pending';
    $alert->verified = $request->verified;
    $alert->save();

    // Reward logic
    if ($request->verified == 1) {
        $verificationService->addReward(
            $alert->user,
            $alert->image ? 0.50 : 0.10
        );
    }

    // Optional: compute upvote and downvote counts (for frontend or logging)
    $upvotes = $alert->upvotes()->count();
    $downvotes = $alert->downvotes()->count();

    return response()->json([
        'status' => true,
        'message' => $alert->verified == 1
            ? 'Alert marked as Verified'
            : 'Alert marked as Unverified',
        'upvotes' => $upvotes,
        'downvotes' => $downvotes,
    ]);
}



}
