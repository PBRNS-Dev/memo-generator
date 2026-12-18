<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        $currentUser = Auth::user();
        abort_unless($currentUser?->canAccessUserManagement(), 403);

        if ($currentUser->isSuperAdmin()) {
            $pendingUsers = User::where('is_approved', false)
                ->orderBy('department')
                ->latest()
                ->get();

            $approvedUsers = User::where('is_approved', true)
                ->orderBy('department')
                ->orderBy('name')
                ->get();

            return view('admin.users', compact('pendingUsers', 'approvedUsers'));
        }

        $dept = strtoupper(trim((string) $currentUser->department));

        $pendingUsers = User::whereRaw('UPPER(TRIM(department)) = ?', [$dept])
            ->where('is_approved', false)
            ->latest()
            ->get();

        $approvedUsers = User::whereRaw('UPPER(TRIM(department)) = ?', [$dept])
            ->where('is_approved', true)
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('pendingUsers', 'approvedUsers'));
    }

    public function approve(User $user)
    {
        $admin = Auth::user();
        abort_unless($admin?->isAdmin(), 403);
        abort_unless($this->sameDepartment($admin, $user), 403);

        $user->update(['is_approved' => true]);

        return back()->with('success', "{$user->name} ({$user->department}) has been approved.");
    }

    public function reject(User $user)
    {
        $admin = Auth::user();
        abort_unless($admin?->isAdmin(), 403);
        abort_unless($this->sameDepartment($admin, $user), 403);

        if ($user->id === $admin->id) {
            return back()->with('error', 'You cannot remove your own account.');
        }

        $user->delete();

        return back()->with('success', 'User removed.');
    }

    private function sameDepartment(User $admin, User $target): bool
    {
        return strtoupper(trim((string) $admin->department)) === strtoupper(trim((string) $target->department));
    }
}