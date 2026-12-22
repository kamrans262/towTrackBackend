<?php

namespace App\Http\Controllers\Front;

use App\Models\User;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','email','max:255', Rule::unique('users')->ignore($user->id)],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:8',
            'confirm_password' => 'required_with:password|same:password',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('avatar')) {
            $user->avatar = uploadFile($request->avatar);
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function index()
    {
        $userId = auth()->id();
        $cycle = getCurrentCycle();

        $payment = Reward::where('user_id', $userId)
            ->where('cycle', $cycle)
            ->first();

        $totalEarning = Reward::where('user_id', $userId)->sum('amount');

        // Rank within current cycle
        $rank = Reward::selectRaw('user_id, SUM(amount) as total')
            ->where('cycle', $cycle)
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->pluck('user_id')
            ->search($userId);

        $rank = $rank !== false ? $rank + 1 : null;
        $cycleEarning = Reward::where('user_id', $userId)
            ->where('cycle', $cycle)
            ->sum('amount') ?? 0;   
        $user = User::withCount(['vehicles', 'alerts'])->findOrFail(auth()->id());
        return view('front.user-profile',[
            'payment'        => $payment,
            'rank'           => $rank,
            'totalEarning'   => $totalEarning,
            'cycleEarning'   => $cycleEarning,
            'cycle'          => $cycle,
            'user'           => $user,
        ]);
    }

    /**
     * Show the edit profile form.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('front.profile.edit', compact('user'));
    }

    /**
     * Update profile details.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $user->id,
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:255',
            'avatar'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ Handle image upload if provided
        if ($request->hasFile('avatar')) {

            if (str_contains($user->avatar, 'ionoscdn.com') || str_contains($user->avatar, 'objectstorage')) {
                // Get filename from URL
                $path = basename(parse_url($user->avatar, PHP_URL_PATH));
                if ($path) {
                    Storage::disk('ionos')->delete($path);
                }
            }

            $user->avatar = uploadFile($request->avatar);
        }
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Your profile has been updated successfully!');
    }

    /**
     * Show the change password form.
     */
    public function changePassword()
    {
        return view('front.profile.change-password');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'nullable|string|min:8',
            'confirm_password' => 'required_with:password|same:password'
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('profile.change-password')->with('success', 'Your password has been updated successfully!');
    }

    public function destroy()
    {
        $user = Auth::user();

        // Optionally delete related data
        $user->alerts()->delete();
        $user->vehicles()->delete();

        // Delete profile image if exists
        if ($user->avatar && Storage::disk('ionos')->exists($user->avatar)) {
            Storage::disk('ionos')->delete($user->avatar);
        }

        $user->delete();

        Auth::logout();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }


}
