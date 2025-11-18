<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalSiswa' => User::where('role', 'siswa')->count(),
            'totalGuru' => User::where('role', 'guru_bk')->count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'activeUsers' => User::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone_number', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role') && in_array($request->get('role'), ['siswa', 'guru_bk', 'admin'])) {
            $query->where('role', $request->get('role'));
        }

        if ($request->filled('status') && in_array($request->get('status'), ['active', 'inactive'])) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $users = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function toggleActive(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status pengguna diperbarui.');
    }

    public function settings()
    {
        // Stub pengaturan. Dapat dikembangkan sesuai kebutuhan.
        return view('admin.settings');
    }
}


