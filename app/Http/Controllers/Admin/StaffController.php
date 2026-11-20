<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StaffController extends Controller
{
    // MANAGER: everyone with front desk or manager access
    public function index()
    {
        $staff = User::whereIn('role', ['front_desk', 'manager'])->orderBy('name')->get();

        return view('admin.staff', [
            'staff' => $staff,
        ]);
    }

    // MANAGER: give someone staff access. New email makes a new account,
    // an email that already has an account just gets the new role
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:front_desk,manager'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            if (empty($data['name']) || empty($data['password'])) {
                throw ValidationException::withMessages(['email' => 'New accounts need a name and a password.']);
            }

            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            // The User model hashes this automatically
            $user->password = $data['password'];
            // Staff don't need to click a verify email link
            $user->email_verified_at = now();
        }

        // role isn't fillable, so it can only be set here on purpose
        $user->role = $data['role'];
        $user->save();

        return back()->with('status', $user->name.' now has '.str_replace('_', ' ', $data['role']).' access.');
    }

    // MANAGER: switch between front desk and manager
    public function update(Request $request, User $user)
    {
        // So a manager can't lock themselves out by accident
        if ($user->id == auth()->id()) {
            return back()->withErrors(['role' => 'You can\'t change your own role.']);
        }

        $data = $request->validate([
            'role' => ['required', 'in:front_desk,manager'],
        ]);

        $user->role = $data['role'];
        $user->save();

        return back()->with('status', $user->name.' updated.');
    }

    // MANAGER: take away staff access. Their account and bookings stay
    public function destroy(User $user)
    {
        if ($user->id == auth()->id()) {
            return back()->withErrors(['role' => 'You can\'t remove yourself.']);
        }

        $user->role = 'guest';
        $user->save();

        return back()->with('status', $user->name.' no longer has staff access.');
    }
}
