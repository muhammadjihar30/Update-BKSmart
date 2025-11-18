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
            'perlu_rujukan' => 'boolean',
            'rujukan_ke' => 'nullable|string|max:100',
            'tingkat_keberhasilan' => 'required|in:1,2,3,4,5',
            'catatan_rahasia' => 'nullable|string',
        ]);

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
                'perlu_rujukan' => $request->has('perlu_rujukan'),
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
            'perlu_rujukan' => 'boolean',
            'rujukan_ke' => 'nullable|string|max:100',
            'tingkat_keberhasilan' => 'required|in:1,2,3,4,5',
            'catatan_rahasia' => 'nullable|string',
        ]);

        $validated['perlu_rujukan'] = $request->has('perlu_rujukan');

        $riwayat->update($validated);

        return redirect()->route('guru.riwayat.detail', $riwayat->riwayat_id)
            ->with('success', 'Riwayat konseling berhasil diupdate.');
    }

    public function students()
    {
        $guru = Auth::user()->guruBk;
        
        $students = $guru->bookings()
            ->with('siswa')
            ->select('siswa_id')
            ->distinct()
            ->get()
            ->pluck('siswa')
            ->unique('siswa_id');

        return view('guru.students', compact('students'));
    }

    public function studentDetail($siswaId)
    {
        $guru = Auth::user()->guruBk;
        
        // Verify this student has had sessions with this guru
        $hasSession = $guru->bookings()
            ->where('siswa_id', $siswaId)
            ->exists();

        if (!$hasSession) {
            abort(403, 'Unauthorized');
        }

        $siswa = \App\Models\Siswa::findOrFail($siswaId);
        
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

    public function profile()
    {
        $guru = Auth::user()->guruBk;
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
            ], [
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
                'phone_number.regex' => 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit angka.',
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

