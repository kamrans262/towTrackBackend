<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Models\Reward;
use Carbon\Carbon;
use App\Services\AlertVerificationService;
use Yajra\DataTables\Facades\DataTables;

class PayoutController extends Controller
{
    public function index(Request $request)
    {
        // ✅ AJAX request for DataTables
        if ($request->ajax()) {
            $query = PayoutRequest::with('user');

            // Filter by user
            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }

            // Filter by status
            if ($request->status) {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->date_range) {
                try {
                    [$start, $end] = explode(' - ', $request->date_range);
                    $startDate = Carbon::parse($start)->startOfDay();
                    $endDate   = Carbon::parse($end)->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    // ignore invalid input
                }
            }

            $query->orderByRaw("FIELD(status, 'pending', 'paid', 'denied')")
                ->latest();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user', fn($row) => $row->user->name ?? '-')
                ->addColumn('amount', fn($row) => '$' . number_format($row->amount, 2))
                ->addColumn('status', function ($row) {
                    return match ($row->status) {
                        'pending' => '<span class="badge bg-warning">Pending</span>',
                        'paid'    => '<span class="badge bg-success">Paid</span>',
                        'denied'  => '<span class="badge bg-danger">Denied</span>',
                        default   => '-',
                    };
                })
                ->addColumn('requested_at', fn($row) => $row->created_at->format('d M Y'))
                ->addColumn('payout_method', fn($row) => ucfirst($row->payout_method))
                ->addColumn('action', fn($row) =>
                    '<a href="' . route('admin.payouts.show', $row->id) . '" class="btn btn-sm btn-secondary">
                        <i class="bx bxs-show"></i>
                    </a>'
                )
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        // Non-AJAX (initial load)
        $users = User::orderBy('name')->pluck('name', 'id');
        return view('admin.payouts.index', compact('users'));
    }

    public function _index(Request $request)
    {
        $query = PayoutRequest::with('user');

        // ✅ Filter by user
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // ✅ Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // ✅ Filter by date range (single input)
        if ($request->date_range) {
            try {
                [$start, $end] = explode(' - ', $request->date_range);

                $startDate = Carbon::parse($start)->startOfDay();
                $endDate   = Carbon::parse($end)->endOfDay();

                $query->whereBetween('created_at', [$startDate, $endDate]);
            } catch (\Exception $e) {
            }
        }

        $payouts = $query->orderByRaw("FIELD(status, 'pending', 'paid', 'denied')")->latest()->paginate(20);

        $users = User::orderBy('name')->pluck('name', 'id');

        return view('admin.payouts.index', compact('payouts', 'users','request'));
    }


    public function show($id)
    {
        $payout = PayoutRequest::with('user')->findOrFail($id);

        return view('admin.payouts.show', compact('payout'));
    }

    public function update(Request $request, $id,AlertVerificationService $verificationService)
    {
        $payout = PayoutRequest::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,paid,denied',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $payout->update([
            'status' => $request->status,
            'notes' => $request->admin_notes,
        ]);

        if($request->status == 'paid')
        {
            $reward = Reward::where('payout_id',$id)->update([
                        'type' => 'outbound',
                    ]);

            // Send Paid Email
            sendMail([
                'to'        => @$payout->user->email,
                'view'      => 'emails.payout_paid', // Blade view banani hai
                'data'      => [
                    'name'   => @$payout->user->name,
                    'amount' => @$payout->amount,
                    'date'   => now()->toFormattedDateString(),
                ],
                'subject'   => 'Your payout has been processed',
                'project'   => 'TowTrackWhizz',
            ]);
        }
        if($request->status == 'denied')
        {
            $reward = Reward::where('payout_id',$id)->delete();
            sendMail([
                'to'        => @$payout->user->email,
                'view'      => 'emails.payout_denied', // Blade view banani hai
                'data'      => [
                    'name'   => @$payout->user->name,
                    'amount' => @$payout->amount,
                    'reason' => @$request->notes ?? 'No reason provided',
                ],
                'subject'   => 'Your payout request was denied',
                'project'   => 'TowTrackWhizz',
            ]);
        }

        return redirect()
            ->route('admin.payouts.show', $payout->id)
            ->with('success', 'Payout request updated successfully.');
    }

}
