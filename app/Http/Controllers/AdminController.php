<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\GuruBk;
use App\Models\BookingKonseling;
use App\Models\RiwayatKonseling;
use App\Models\JadwalTersedia;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik Pengguna
        $stats = [
            'totalUsers' => User::count(),
            'totalSiswa' => User::where('role', 'siswa')->count(),
            'totalGuru' => User::where('role', 'guru_bk')->count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'inactiveUsers' => User::where('is_active', false)->count(),
        ];

        // Statistik Booking
        $bookingStats = [
            'total' => BookingKonseling::count(),
            'pending' => BookingKonseling::where('status', 'pending')->count(),
            'confirmed' => BookingKonseling::where('status', 'confirmed')->count(),
            'completed' => BookingKonseling::where('status', 'completed')->count(),
            'cancelled' => BookingKonseling::where('status', 'cancelled')->count(),
            'today' => BookingKonseling::where('tanggal_booking', today())->count(),
            'thisMonth' => BookingKonseling::whereMonth('tanggal_booking', now()->month)
                ->whereYear('tanggal_booking', now()->year)->count(),
            'thisWeek' => BookingKonseling::whereBetween('tanggal_booking', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];

        // Statistik Riwayat Konseling
        $riwayatStats = [
            'total' => RiwayatKonseling::count(),
            'thisMonth' => RiwayatKonseling::whereMonth('tanggal_konseling', now()->month)
                ->whereYear('tanggal_konseling', now()->year)->count(),
            'thisWeek' => RiwayatKonseling::whereBetween('tanggal_konseling', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
            'avgDuration' => RiwayatKonseling::avg('durasi_menit') ?? 0,
        ];

        // Statistik Jadwal
        $jadwalStats = [
            'total' => JadwalTersedia::count(),
            'active' => JadwalTersedia::where('is_active', true)->count(),
            'today' => JadwalTersedia::where('tanggal', today())
                ->where('is_active', true)->count(),
        ];

        // Data untuk grafik (7 hari terakhir)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartData[] = [
                'date' => $date->format('d M'),
                'bookings' => BookingKonseling::whereDate('tanggal_booking', $date->toDateString())->count(),
                'completed' => RiwayatKonseling::whereDate('tanggal_konseling', $date->toDateString())->count(),
            ];
        }

        // Distribusi pengguna berdasarkan role (untuk pie chart)
        $userDistribution = [
            'Siswa' => $stats['totalSiswa'],
            'Guru BK' => $stats['totalGuru'],
            'Admin' => $stats['totalAdmin'],
        ];

        // Booking terbaru
        $recentBookings = BookingKonseling::with(['siswa', 'guruBk'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Pengguna terbaru
        $recentUsers = User::with(['siswa', 'guruBk'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Top 5 Guru BK dengan booking terbanyak
        $topGurus = DB::table('booking_konseling')
            ->join('guru_bk', 'booking_konseling.guru_id', '=', 'guru_bk.guru_id')
            ->select('guru_bk.nama_lengkap', DB::raw('COUNT(*) as total_booking'))
            ->groupBy('guru_bk.guru_id', 'guru_bk.nama_lengkap')
            ->orderBy('total_booking', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'bookingStats',
            'riwayatStats',
            'jadwalStats',
            'chartData',
            'userDistribution',
            'recentBookings',
            'recentUsers',
            'topGurus'
        ));
    }

    public function users(Request $request)
    {
        $query = User::with(['siswa', 'guruBk']);

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone_number', 'like', "%{$q}%")
                    ->orWhereHas('siswa', function ($siswaQuery) use ($q) {
                        $siswaQuery->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nis', 'like', "%{$q}%");
                    })
                    ->orWhereHas('guruBk', function ($guruQuery) use ($q) {
                        $guruQuery->where('nama_lengkap', 'like', "%{$q}%")
                            ->orWhere('nip', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('role') && in_array($request->get('role'), ['siswa', 'guru_bk', 'admin'])) {
            $query->where('role', $request->get('role'));
        }

        if ($request->filled('status') && in_array($request->get('status'), ['active', 'inactive'])) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $users = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        // Get counts for each role
        $counts = [
            'all' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'guru_bk' => User::where('role', 'guru_bk')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        return view('admin.users', compact('users', 'counts'));
    }

    public function toggleActive(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status pengguna diperbarui.');
    }

    public function edit(User $user)
    {
        $user->load(['siswa', 'guruBk']);
        return view('admin.user-edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Pastikan relasi ter-load
        $user->load(['siswa', 'guruBk']);

        // Validasi dasar user
        $rules = [
            'username' => 'required|string|max:50|unique:users,username,' . $user->user_id . ',user_id',
            'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ];

        // Validasi tambahan berdasarkan role
        if ($user->role === 'siswa') {
            if (!$user->siswa) {
                return back()->withInput()->with('error', 'Data siswa tidak ditemukan untuk user ini.');
            }

            $rules = array_merge($rules, [
                'nama_lengkap' => 'required|string|max:100',
                'nis' => 'required|string|max:20|unique:siswa,nis,' . $user->siswa->siswa_id . ',siswa_id',
                'kelas' => 'required|string|max:10',
                'jurusan' => 'nullable|string|max:50',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'required|in:L,P',
                'alamat' => 'nullable|string',
                'nama_wali' => 'nullable|string|max:100',
                'telepon_wali' => 'nullable|string|max:20',
            ]);
        } elseif ($user->role === 'guru_bk') {
            if (!$user->guruBk) {
                return back()->withInput()->with('error', 'Data guru BK tidak ditemukan untuk user ini.');
            }

            $rules = array_merge($rules, [
                'nama_lengkap' => 'required|string|max:100',
                'nip' => 'required|string|max:20|unique:guru_bk,nip,' . $user->guruBk->guru_id . ',guru_id',
                'spesialisasi' => 'nullable|string|max:100',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'required|in:L,P',
                'alamat' => 'nullable|string',
                'bio' => 'nullable|string',
            ]);
        }

        // Validasi input
        $validated = $request->validate($rules);

        // Gunakan transaction
        DB::beginTransaction();
        try {
            // Update data user
            $user->username = $validated['username'];
            $user->email = $validated['email'];
            $user->phone_number = $request->input('phone_number');

            if ($request->filled('password')) {
                $user->password = Hash::make($validated['password']);
            }

            $user->is_active = $request->has('is_active') ? true : false;
            $user->save();

            // Update data siswa
            if ($user->role === 'siswa' && $user->siswa) {
                $user->siswa->nama_lengkap = $validated['nama_lengkap'];
                $user->siswa->nis = $validated['nis'];
                $user->siswa->kelas = $validated['kelas'];
                $user->siswa->jurusan = $request->input('jurusan');
                $user->siswa->tanggal_lahir = $request->input('tanggal_lahir') ?: null;
                $user->siswa->jenis_kelamin = $validated['jenis_kelamin'];
                $user->siswa->alamat = $request->input('alamat');
                $user->siswa->nama_wali = $request->input('nama_wali');
                $user->siswa->telepon_wali = $request->input('telepon_wali');
                $user->siswa->save();
            }

            // Update data guru BK
            if ($user->role === 'guru_bk' && $user->guruBk) {
                $user->guruBk->nama_lengkap = $validated['nama_lengkap'];
                $user->guruBk->nip = $validated['nip'];
                $user->guruBk->spesialisasi = $request->input('spesialisasi');
                $user->guruBk->tanggal_lahir = $request->input('tanggal_lahir') ?: null;
                $user->guruBk->jenis_kelamin = $validated['jenis_kelamin'];
                $user->guruBk->alamat = $request->input('alamat');
                $user->guruBk->bio = $request->input('bio');
                $user->guruBk->is_available = $request->has('is_available') ? true : false;
                $user->guruBk->save();
            }

            DB::commit();
            return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating user: ' . $e->getMessage(), [
                'user_id' => $user->user_id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        // Jangan izinkan menghapus akun sendiri
        if (auth()->id() === $user->user_id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Hapus user (akan cascade ke siswa/guru_bk karena foreign key)
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function settings()
    {
        $appName = SystemSetting::get('app_name', 'BK Konseling');
        return view('admin.settings', compact('appName'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:100',
        ]);

        SystemSetting::set(
            'app_name',
            $request->app_name,
            'string',
            'Nama aplikasi yang ditampilkan di seluruh sistem'
        );

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function createGuru()
    {
        return view('admin.guru-create');
    }

    public function storeGuru(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            // User fields
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            
            // Guru BK fields
            'nip' => 'required|string|max:20|unique:guru_bk,nip',
            'nama_lengkap' => 'required|string|max:100',
            'spesialisasi' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'bio' => 'nullable|string',
            'is_available' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Gunakan transaction untuk memastikan konsistensi data
        DB::beginTransaction();
        try {
            // Buat user dengan role guru_bk
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'guru_bk',
                'phone_number' => $request->input('phone_number'),
                'is_active' => $request->has('is_active') ? true : true, // Default aktif
            ]);

            // Buat data guru BK
            GuruBk::create([
                'user_id' => $user->user_id,
                'nip' => $validated['nip'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'spesialisasi' => $request->input('spesialisasi'),
                'tanggal_lahir' => $request->input('tanggal_lahir') ?: null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $request->input('alamat'),
                'bio' => $request->input('bio'),
                'is_available' => $request->has('is_available') ? true : true, // Default tersedia
            ]);

            DB::commit();
            return redirect()->route('admin.users')->with('success', 'Guru BK berhasil ditambahkan.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating guru: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menambahkan guru: ' . $e->getMessage());
        }
    }

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();

            $validated = $request->validate([
                'username' => 'required|string|max:50|unique:users,username,' . $user->user_id . ',user_id',
                'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
                'phone_number' => 'nullable|string|max:20|regex:/^08[0-9]{8,11}$/',
                'password' => 'nullable|string|min:6',
            ], [
                'username.required' => 'Username wajib diisi.',
                'username.unique' => 'Username sudah digunakan.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan.',
                'phone_number.regex' => 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit angka.',
                'password.min' => 'Password minimal 6 karakter.',
            ]);

            DB::beginTransaction();

            // Update data user
            $user->username = $validated['username'];
            $user->email = $validated['email'];
            $user->phone_number = $request->input('phone_number');

            if ($request->filled('password')) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            DB::commit();

            return redirect()->route('admin.profile')->with('success', 'Profile berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating admin profile: ' . $e->getMessage(), [
                'user_id' => $user->user_id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui profile: ' . $e->getMessage());
        }
    }
}


