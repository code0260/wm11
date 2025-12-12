<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index($locale)
    {
        $users = User::withCount('contracts')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create($locale)
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request, $locale)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'utype' => 'required|in:USR,ADM',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'account_expires_at' => 'nullable|date|after_or_equal:today', // New validation rule
        ]);

        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'utype' => $request->utype,
            'profile_photo_path' => $profilePhotoPath,
            'status' => 'active',
            'account_expires_at' => $request->account_expires_at, // Save the new field
        ]);

        return redirect()->route('admin.users.index', ['locale' => $locale])->with('success', 'User account created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
  public function edit($locale, User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
     public function update(Request $request, $locale, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'utype' => 'required|in:USR,ADM',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png',
            'account_expires_at' => 'nullable|date|after_or_equal:today',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->utype = $request->utype;
        $user->account_expires_at = $request->account_expires_at;

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $user->profile_photo_path = $request->file('profile_photo')->store('profile-photos', 'public');
        } elseif ($request->has('remove_photo') && $request->remove_photo == '1') {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
                $user->profile_photo_path = null;
            }
        }

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index', ['locale' => $locale])->with('success', 'User account updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
  // ✅ CORRECTED: Added $locale as the first argument
    public function destroy($locale, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();
        return redirect()->route('admin.users.index', ['locale' => $locale])->with('success', 'User account deleted successfully.');
    }

    /**
     * Show the specified user.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function show($locale, User $user)
    {
        $contracts = $user->contracts()->with('product', 'maintenanceAppointments')->latest()->get();
        return view('admin.users.show', compact('user', 'contracts'));
    }

    /**
     * Toggle the status (active/inactive) of the specified user.
     */
     // ✅ CORRECTED: Added $locale as the second argument after Request
    public function toggleStatus(Request $request, $locale, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot change the status of your own account.');
        }

        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $user->status = $request->status;
        $user->save();

        $message = "User account has been " . ($user->status === 'active' ? 'activated' : 'deactivated') . " successfully.";
        return redirect()->route('admin.users.index', ['locale' => $locale])->with('success', $message);
    }
}