<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\EmailSubscription;
use App\Http\Controllers\Controller;

class NewsLetterController extends Controller
{
    public function index()
    {
        $subscriptions = EmailSubscription::all();
        return view('admin.newsletter.index',get_defined_vars());
    }
    public function destroy( $id)
    {
        $subscription = EmailSubscription::findOrFail($id);
        $subscription->delete();
        return response()->json(['status' => 'success']);
        return redirect()->route('admin.lookups.index')->with('success', 'Newsletter subscriptions deleted successfully.');
    }
}
