<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staffMembers = User::where('role', 'staff')
            ->latest()
            ->paginate(10);

        return view('admin.staff.index', compact('staffMembers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $staff = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $staff->role = 'staff';
        $staff->save();

        return back()->with('success', 'Staff account created successfully.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $staff->id,
            ],
        ]);

        $staff->update($validated);

        return back()->with('success', 'Staff information updated successfully.');
    }

    public function status(int $id): RedirectResponse
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        if ($staff->id === auth()->id()) {
            return back()->withErrors([
                'staff' => 'You cannot change your own account status.',
            ]);
        }

        $staff->is_active = !$staff->is_active;
        $staff->save();

        return back()->with(
            'success',
            $staff->is_active
                ? 'Staff account activated successfully.'
                : 'Staff account deactivated successfully.'
        );
    }

    public function destroy(int $id): RedirectResponse
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        if ($staff->id === auth()->id()) {
            return back()->withErrors([
                'staff' => 'You cannot delete your own account.',
            ]);
        }

        $staff->delete();

        return back()->with('success', 'Staff account deleted successfully.');
    }
}
