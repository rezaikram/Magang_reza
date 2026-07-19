<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', '!=', 'admin')
            ->when($request->role, fn ($q) => $q->where('role', $request->role))
            ->latest()
            ->paginate(10);

        return view('admin.user.index', compact('users'));
    }

    public function toggleSuspend(User $user)
    {
        $user->update([
            'status' => $user->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', 'Status user diperbarui.');
    }
}
