<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the admin account settings form.
     */
    public function account($locale)
    {
        $user = Auth::user();
        return view('admin.settings.account', compact('user'));
    }

    /**
     * Update the admin's profile information (including photo).
     */
    public function updateProfile(Request $request, $locale)
    {
        /** @var \App\Models\User $user */ // This type hint fixes the 'undefined method' error.
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $user->profile_photo_path = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->save();

        return redirect()->back()->with('profile_status', 'Profile information updated successfully!');
    }

    /**
     * Update the admin's password.
     */
    public function updatePassword(Request $request, $locale)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        
        /** @var \App\Models\User $user */ // This type hint fixes the 'undefined method' error.
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('password_status', 'Password updated successfully!');
    }
}
