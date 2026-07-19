<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class TimAdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->latest()->get();

        return view('admin.tim.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.tim.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'status' => 'active',
        ]);

        ActivityLog::catat('Tambah Admin Baru', "Nama: {$data['name']}, Email: {$data['email']}");

        return redirect()->route('admin.tim.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'admin', 403);
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');

        ActivityLog::catat('Hapus Admin', "Nama: {$user->name}, Email: {$user->email}");
        $user->delete();

        return back()->with('success', 'Admin dihapus.');
    }
}
