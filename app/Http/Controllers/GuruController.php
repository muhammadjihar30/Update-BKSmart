<?php

namespace App\Http\Controllers;

use App\Models\BookingKonseling;
use App\Models\JadwalTersedia;
use App\Models\Notifikasi;
use App\Models\RiwayatKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class GuruController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:guru_bk');
    }

    public function dashboard()
    {
        $guru = Auth::user()->guruBk;
        
        // Statistics
        $todayBookings = $guru->getTodayBookings()->count();
        $pendingBookings = $guru->getPendingBookings()->count();
        $totalStudents = $guru->bookings()->distinct('siswa_id')->count();
        $completedSessions = $guru->riwayatKonseling()->count();
        
        // Today's schedule
        $todaySchedule = $guru->getTodaySchedule();
        
        // Today's bookings with details
        $todayBookingsList = $guru->getTodayBookings();
        
        // Upcoming bookings
        $upcomingBookings = $guru->bookings()
            ->with(['siswa'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('tanggal_booking', '>', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('waktu_mulai')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact(
            'guru',
            'todayBookings',
            'pendingBookings',
            'totalStudents',
            'completedSessions',
            'todaySchedule',
            'todayBookingsList',
            'upcomingBookings'
        ));
    }

    public function jadwal()
    {
        $guru = Auth::user()->guruBk;
        
        $jadwalList = $guru->jadwalTersedia()
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(20);

        return view('guru.jadwal', compact('jadwalList'));
    }

    public function createJadwal()
    {
        return view('guru.jadwal-create');
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'kuota' => 'required|integer|min:1|max:10',
            'lokasi' => 'nullable|string|max:100',
            'tipe_konseling' => 'required|in:individu,kelompok,online',
            'catatan' => 'nullable|string|max:500',
        ]);

        $guru = Auth::user()->guruBk;

        // Check for overlapping schedules
        $overlap = JadwalTersedia::where('guru_id', $guru->guru_id)
            ->where('tanggal', $validated['tanggal'])
            ->where('is_active', true)
            ->where(function($query) use ($validated) {
                $query->whereBetween('waktu_mulai', [$validated['waktu_mulai'], $validated['waktu_selesai']])
                    ->orWhereBetween('waktu_selesai', [$validated['waktu_mulai'], $validated['waktu_selesai']])
                    ->orWhere(function($q) use ($validated) {
                        $q->where('waktu_mulai', '<=', $validated['waktu_mulai'])
                          ->where('waktu_selesai', '>=', $validated['waktu_selesai']);
                    });
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Jadwal bertabrakan dengan jadwal yang sudah ada.')
                ->withInput();
        }

        JadwalTersedia::create([
            'guru_id' => $guru->guru_id,
            'tanggal' => $validated['tanggal'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'kuota' => $validated['kuota'],
            'lokasi' => $validated['lokasi'],
            'tipe_konseling' => $validated['tipe_konseling'],
            'catatan' => $validated['catatan'],
            'is_active' => true,
        ]);

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function editJadwal($jadwalId)
    {
        $guru = Auth::user()->guruBk;
        $jadwal = JadwalTersedia::where('guru_id', $guru->guru_id)
            ->findOrFail($jadwalId);

        return view('guru.jadwal-edit', compact('jadwal'));
    }

    public function updateJadwal(Request $request, $jadwalId)
    {
        $guru = Auth::user()->guruBk;
        $jadwal = JadwalTersedia::where('guru_id', $guru->guru_id)
            ->findOrFail($jadwalId);

        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'kuota' => 'required|integer|min:1|max:10',
            'lokasi' => 'nullable|string|max:100',
            'tipe_konseling' => 'required|in:individu,kelompok,online',
            'catatan' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ]);

        // Don't allow reducing quota below current terisi
        if ($validated['kuota'] < $jadwal->terisi) {
            return back()->with('error', 'Kuota tidak boleh kurang dari jumlah booking yang sudah ada (' . $jadwal->terisi . ').')
                ->withInput();
        }

        $jadwal->update($validated);

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil diupdate.');
    }

    public function deleteJadwal($jadwalId)
    {
        $guru = Auth::user()->guruBk;
        $jadwal = JadwalTersedia::where('guru_id', $guru->guru_id)
            ->findOrFail($jadwalId);

        if ($jadwal->terisi > 0) {
            return back()->with('error', 'Tidak dapat menghapus jadwal yang sudah memiliki booking.');
        }

        $jadwal->delete();

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function bookings(Request $request)
    {
        $guru = Auth::user()->guruBk;
        
        $status = $request->input('status');
        $date = $request->input('date');

        $query = $guru->bookings()
            ->with(['siswa', 'jadwal']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->where('tanggal_booking', $date);
        }

        $bookings = $query->orderBy('tanggal_booking', 'desc')
            ->orderBy('waktu_mulai', 'desc')
            ->paginate(20);

        return view('guru.bookings', compact('bookings', 'status', 'date'));
    }

    public function bookingDetail($bookingId)
    {
        $guru = Auth::user()->guruBk;
        $booking = BookingKonseling::with(['siswa', 'jadwal', 'riwayat'])
            ->where('guru_id', $guru->guru_id)
            ->findOrFail($bookingId);

        return view('guru.booking-detail', compact('booking'));
    }

    public function confirmBooking($bookingId)
    {
        $guru = Auth::user()->guruBk;
        $booking = BookingKonseling::where('guru_id', $guru->guru_id)
            ->findOrFail($bookingId);

        if ($booking->status != 'pending') {
            return back()->with('error', 'Booking ini sudah dikonfirmasi atau dibatalkan.');
        }

        DB::beginTransaction();
        try {
            $booking->update(['status' => 'confirmed']);

            // Create notification for student
            Notifikasi::create([
                'user_id' => $booking->siswa->user_id,
                'booking_id' => $booking->booking_id,
                'tipe' => 'confirmation',
                'judul' => 'Booking Dikonfirmasi',
                'pesan' => 'Booking konseling Anda untuk tanggal ' . 
                          $booking->tanggal_booking->format('d/m/Y') . ' pukul ' . 
                          substr($booking->waktu_mulai, 0, 5) . ' telah dikonfirmasi oleh ' . $guru->nama_lengkap,
                'channel' => 'in_app',
                'status_kirim' => 'sent',
                'waktu_kirim' => now(),
            ]);

            DB::commit();

            return back()->with('success', 'Booking berhasil dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function exportBookingPDF($bookingId)
    {
        $guru = Auth::user()->guruBk;
        $booking = BookingKonseling::with(['siswa', 'guruBk', 'jadwal'])
            ->where('guru_id', $guru->guru_id)
            ->findOrFail($bookingId);

        // Validasi: hanya bisa export jika booking sudah dikonfirmasi atau completed
        if (!in_array($booking->status, ['confirmed', 'completed'])) {
            return back()->with('error', 'PDF hanya dapat di-export untuk booking yang sudah dikonfirmasi.');
        }

        $pdf = Pdf::loadView('siswa.booking-pdf', compact('booking'));
        $filename = 'Booking_' . $booking->booking_id . '_' . now()->format('YmdHis') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function showRiwayatForm($bookingId)
    {
        $guru = Auth::user()->guruBk;
        $booking = BookingKonseling::with(['siswa'])
            ->where('guru_id', $guru->guru_id)
            ->findOrFail($bookingId);

        if ($booking->status != 'confirmed' && $booking->status != 'completed') {
            return back()->with('error', 'Hanya booking yang dikonfirmasi yang dapat dibuatkan riwayat.');
        }

        // Check if riwayat already exists
        if ($booking->riwayat) {
            return redirect()->route('guru.riwayat.edit', $booking->riwayat->riwayat_id);
        }

        return view('guru.riwayat-create', compact('booking'));
    }

    public function storeRiwayat(Request $request, $bookingId)
    {
        $guru = Auth::user()->guruBk;
        $booking = BookingKonseling::where('guru_id', $guru->guru_id)
            ->findOrFail($bookingId);

        $validated = $request->validate([
            'tanggal_konseling' => 'required|date',
            'durasi_menit' => 'required|integer|min:15|max:180',
            'diagnosa' => 'nullable|string',
            'intervensi' => 'required|string',
            'hasil_konseling' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string',
            'perlu_rujukan' => 'nullable|in:0,1',
            'rujukan_ke' => 'nullable|string|max:100',
            'tingkat_keberhasilan' => 'required|in:1,2,3,4,5',
            'catatan_rahasia' => 'nullable|string',
        ]);

        // Convert perlu_rujukan to boolean
        $perluRujukan = filter_var($request->input('perlu_rujukan', 0), FILTER_VALIDATE_BOOLEAN);

        DB::beginTransaction();
        try {
            $riwayat = RiwayatKonseling::create([
                'booking_id' => $booking->booking_id,
                'siswa_id' => $booking->siswa_id,
                'guru_id' => $guru->guru_id,
                'tanggal_konseling' => $validated['tanggal_konseling'],
                'durasi_menit' => $validated['durasi_menit'],
                'diagnosa' => $validated['diagnosa'],
                'intervensi' => $validated['intervensi'],
                'hasil_konseling' => $validated['hasil_konseling'],
                'rekomendasi' => $validated['rekomendasi'],
                'tindak_lanjut' => $validated['tindak_lanjut'],
                'perlu_rujukan' => $perluRujukan,
                'rujukan_ke' => $validated['rujukan_ke'],
                'tingkat_keberhasilan' => $validated['tingkat_keberhasilan'],
                'catatan_rahasia' => $validated['catatan_rahasia'],
            ]);

            // Update booking status to completed
            $booking->update(['status' => 'completed']);

            DB::commit();

            return redirect()->route('guru.riwayat')
                ->with('success', 'Riwayat konseling berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function riwayat(Request $request)
    {
        $guru = Auth::user()->guruBk;
        
        $search = $request->input('search');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $query = $guru->riwayatKonseling()
            ->with(['siswa', 'booking']);

        if ($search) {
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }

        if ($dateFrom) {
            $query->where('tanggal_konseling', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('tanggal_konseling', '<=', $dateTo);
        }

        $riwayatList = $query->orderBy('tanggal_konseling', 'desc')
            ->paginate(20);

        return view('guru.riwayat', compact('riwayatList', 'search', 'dateFrom', 'dateTo'));
    }

    public function riwayatDetail($riwayatId)
    {
        $guru = Auth::user()->guruBk;
        $riwayat = RiwayatKonseling::with(['siswa', 'booking'])
            ->where('guru_id', $guru->guru_id)
            ->findOrFail($riwayatId);

        return view('guru.riwayat-detail', compact('riwayat'));
    }

    public function editRiwayat($riwayatId)
    {
        $guru = Auth::user()->guruBk;
        $riwayat = RiwayatKonseling::with(['siswa', 'booking'])
            ->where('guru_id', $guru->guru_id)
            ->findOrFail($riwayatId);

        return view('guru.riwayat-edit', compact('riwayat'));
    }

    public function updateRiwayat(Request $request, $riwayatId)
    {
        $guru = Auth::user()->guruBk;
        $riwayat = RiwayatKonseling::where('guru_id', $guru->guru_id)
            ->findOrFail($riwayatId);

        $validated = $request->validate([
            'durasi_menit' => 'required|integer|min:15|max:180',
            'diagnosa' => 'nullable|string',
            'intervensi' => 'required|string',
            'hasil_konseling' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string',
            'perlu_rujukan' => 'nullable|in:0,1',
            'rujukan_ke' => 'nullable|string|max:100',
            'tingkat_keberhasilan' => 'required|in:1,2,3,4,5',
            'catatan_rahasia' => 'nullable|string',
        ]);

        // Convert perlu_rujukan to boolean
        $validated['perlu_rujukan'] = filter_var($request->input('perlu_rujukan', 0), FILTER_VALIDATE_BOOLEAN);

        $riwayat->update($validated);

        return redirect()->route('guru.riwayat.detail', $riwayat->riwayat_id)
            ->with('success', 'Riwayat konseling berhasil diupdate.');
    }

    public function students(Request $request)
    {
        $guru = Auth::user()->guruBk;
        
        // Ambil semua siswa yang terhubung dengan akun user (bukan hanya yang sudah booking)
        $query = \App\Models\Siswa::with('user')
            ->whereHas('user', function($userQuery) {
                $userQuery->where('role', 'siswa')
                          ->where('is_active', true);
            }); // Hanya siswa yang terhubung dengan akun user aktif
        
        // Filter berdasarkan kelas jika ada
        if ($request->filled('kelas') && in_array($request->kelas, ['10', '11', '12'])) {
            $query->where('kelas', $request->kelas);
        }
        
        // Filter berdasarkan jurusan jika ada
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('email', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }
        
        $students = $query->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->get();
        
        // Kelompokkan siswa berdasarkan kelas
        $studentsByClass = $students->groupBy('kelas');
        
        // Daftar kelas tetap: 10, 11, 12
        $classes = ['10', '11', '12'];
        
        // Ambil daftar jurusan yang ada dari semua siswa yang terhubung dengan akun
        $jurusans = \App\Models\Siswa::whereHas('user', function($userQuery) {
                $userQuery->where('role', 'siswa')
                          ->where('is_active', true);
            })
            ->whereNotNull('jurusan')
            ->select('jurusan')
            ->distinct()
            ->orderBy('jurusan')
            ->pluck('jurusan');

        return view('guru.students', compact('students', 'studentsByClass', 'classes', 'jurusans'));
    }

    public function studentDetail($siswaId)
    {
        $guru = Auth::user()->guruBk;
        
        // Ambil data siswa yang terhubung dengan akun user
        $siswa = \App\Models\Siswa::with('user')
            ->whereHas('user', function($userQuery) {
                $userQuery->where('role', 'siswa')
                          ->where('is_active', true);
            })
            ->findOrFail($siswaId);

        // Ambil booking siswa dengan guru ini (jika ada)
        $bookings = BookingKonseling::where('siswa_id', $siswaId)
            ->where('guru_id', $guru->guru_id)
            ->orderBy('tanggal_booking', 'desc')
            ->get();

        $riwayatList = RiwayatKonseling::where('siswa_id', $siswaId)
            ->where('guru_id', $guru->guru_id)
            ->orderBy('tanggal_konseling', 'desc')
            ->get();

        return view('guru.student-detail', compact('siswa', 'bookings', 'riwayatList'));
    }

    public function notifications()
    {
        $notifications = Auth::user()->notifikasi()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Mark all as read when viewing notifications page
        Auth::user()->notifikasi()->unread()->update(['is_read' => true]);

        return view('guru.notifications', compact('notifications'));
    }

    public function profile()
    {
        $guru = Auth::user()->guruBk;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')
                ->with('error', 'Data profil guru tidak ditemukan. Silakan hubungi administrator.');
        }
        
        return view('guru.profile', compact('guru'));
    }

    public function updateProfile(Request $request)
    {
        try {
            $guru = Auth::user()->guruBk;

            if (!$guru) {
                return back()->with('error', 'Data guru tidak ditemukan.');
            }

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
                'spesialisasi' => 'nullable|string|max:100',
                'bio' => 'nullable|string|max:500',
                'alamat' => 'nullable|string|max:255',
                'phone_number' => 'nullable|string|max:20|regex:/^08[0-9]{8,11}$/',
                'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ], [
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
                'phone_number.regex' => 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit angka.',
                'foto_profil.image' => 'File harus berupa gambar.',
                'foto_profil.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'foto_profil.max' => 'Ukuran gambar maksimal 5MB.',
            ]);

            DB::beginTransaction();
            
            // Determine is_available value - checkbox sends "1" when checked, hidden input sends "0" when unchecked
            // Laravel will return the last value if multiple inputs with same name exist
            // Always ensure boolean true or false
            $isAvailableValue = $request->input('is_available');
            $isAvailable = ($isAvailableValue === '1' || $isAvailableValue === 1 || $isAvailableValue === true || $isAvailableValue === 'on') ? true : false;
            
            // Update data guru
            $guru->update([
                'nama_lengkap' => trim($validated['nama_lengkap']),
                'spesialisasi' => $validated['spesialisasi'] ? trim($validated['spesialisasi']) : null,
                'bio' => $validated['bio'] ? trim($validated['bio']) : null,
                'alamat' => $validated['alamat'] ? trim($validated['alamat']) : null,
                'is_available' => $isAvailable,
            ]);

            // Update phone number di user jika ada
            if (isset($validated['phone_number']) && !empty($validated['phone_number'])) {
                Auth::user()->update([
                    'phone_number' => trim($validated['phone_number']),
                ]);
            }

            // Handle foto profil upload
            if ($request->hasFile('foto_profil')) {
                // Hapus foto lama jika ada
                if ($guru->foto_profil && Storage::disk('public')->exists($guru->foto_profil)) {
                    Storage::disk('public')->delete($guru->foto_profil);
                }

                // Simpan foto baru
                $fotoPath = $request->file('foto_profil')->store('profiles/guru', 'public');
                $guru->foto_profil = $fotoPath;
                $guru->save();
            }

            DB::commit();

            return back()->with('success', 'Profile berhasil diupdate.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update profile error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Terjadi kesalahan saat mengupdate profile: ' . $e->getMessage())->withInput();
        }
    }
}

