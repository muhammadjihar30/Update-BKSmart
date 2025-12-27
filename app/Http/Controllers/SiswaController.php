<?php

namespace App\Http\Controllers;

use App\Models\BookingKonseling;
use App\Models\GuruBk;
use App\Models\JadwalTersedia;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:siswa');
    }

    public function dashboard()
    {
        $siswa = Auth::user()->siswa;
        
        // Get upcoming booking
        $upcomingBooking = $siswa->getUpcomingBooking();
        
        // Get active bookings count
        $activeBookingsCount = $siswa->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();
        
        // Get total counseling history
        $totalKonseling = $siswa->riwayatKonseling()->count();
        
        // Get unread notifications
        $unreadNotifications = Auth::user()->notifikasi()
            ->unread()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get recent bookings
        $recentBookings = $siswa->bookings()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('siswa.dashboard', compact(
            'siswa',
            'upcomingBooking',
            'activeBookingsCount',
            'totalKonseling',
            'unreadNotifications',
            'recentBookings'
        ));
    }

    public function jadwal(Request $request)
    {
        $guruList = GuruBk::where('is_available', true)->get();
        $selectedGuru = $request->input('guru_id');
        $selectedDate = $request->input('date', now()->toDateString());

        $query = JadwalTersedia::with('guruBk')
            ->available()
            ->where('tanggal', '>=', $selectedDate);

        if ($selectedGuru) {
            $query->where('guru_id', $selectedGuru);
        }

        $jadwalList = $query->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->get();

        return view('siswa.jadwal', compact('guruList', 'jadwalList', 'selectedGuru', 'selectedDate'));
    }

    public function bookingForm($jadwalId)
    {
        $jadwal = JadwalTersedia::with('guruBk')->findOrFail($jadwalId);
        
        if (!$jadwal->isAvailable()) {
            return redirect()->route('siswa.jadwal')
                ->with('error', 'Jadwal tidak tersedia atau sudah penuh.');
        }

        return view('siswa.booking-form', compact('jadwal'));
    }

    public function storeBooking(Request $request, $jadwalId)
    {
        $validated = $request->validate([
            'jenis_masalah' => 'required|in:akademik,pribadi,sosial,karir,lainnya',
            'deskripsi_masalah' => 'required|string|max:1000',
            'tingkat_prioritas' => 'required|in:rendah,sedang,tinggi,urgent',
        ]);

        $jadwal = JadwalTersedia::findOrFail($jadwalId);
        $siswa = Auth::user()->siswa;

        if (!$jadwal->isAvailable()) {
            return back()->with('error', 'Jadwal tidak tersedia atau sudah penuh.');
        }

        // Check maximum active bookings
        $maxBooking = \App\Models\SystemSetting::get('max_booking_per_student', 3);
        $activeBookings = $siswa->getActiveBookings()->count();
        
        if ($activeBookings >= $maxBooking) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal booking aktif ('.$maxBooking.').');
        }

        DB::beginTransaction();
        try {
            // Create booking
            $booking = BookingKonseling::create([
                'jadwal_id' => $jadwal->jadwal_id,
                'siswa_id' => $siswa->siswa_id,
                'guru_id' => $jadwal->guru_id,
                'tanggal_booking' => $jadwal->tanggal,
                'waktu_mulai' => $jadwal->waktu_mulai,
                'waktu_selesai' => $jadwal->waktu_selesai,
                'status' => 'pending',
                'jenis_masalah' => $validated['jenis_masalah'],
                'deskripsi_masalah' => $validated['deskripsi_masalah'],
                'tingkat_prioritas' => $validated['tingkat_prioritas'],
            ]);

            // Update jadwal terisi
            $jadwal->increment('terisi');

            // Create notification for student
            Notifikasi::create([
                'user_id' => Auth::id(),
                'booking_id' => $booking->booking_id,
                'tipe' => 'confirmation',
                'judul' => 'Booking Konseling Berhasil',
                'pesan' => 'Booking konseling Anda telah dikonfirmasi untuk tanggal ' . 
                          $jadwal->tanggal->format('d/m/Y') . ' pukul ' . 
                          substr($jadwal->waktu_mulai, 0, 5),
                'channel' => 'in_app',
                'status_kirim' => 'sent',
                'waktu_kirim' => now(),
            ]);

            // Create notification for guru
            $guruUser = \App\Models\User::where('user_id', $jadwal->guruBk->user_id)->first();
            if ($guruUser) {
                Notifikasi::create([
                    'user_id' => $guruUser->user_id,
                    'booking_id' => $booking->booking_id,
                    'tipe' => 'update',
                    'judul' => 'Booking Baru dari ' . $siswa->nama_lengkap,
                    'pesan' => 'Ada booking baru dari ' . $siswa->nama_lengkap . ' untuk tanggal ' . 
                              $jadwal->tanggal->format('d/m/Y') . ' pukul ' . 
                              substr($jadwal->waktu_mulai, 0, 5) . '. Jenis masalah: ' . ucfirst($validated['jenis_masalah']),
                    'channel' => 'in_app',
                    'status_kirim' => 'sent',
                    'waktu_kirim' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('siswa.my-bookings')
                ->with('success', 'Booking konseling berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function myBookings()
    {
        $siswa = Auth::user()->siswa;
        
        $activeBookings = $siswa->bookings()
            ->with(['guruBk', 'jadwal'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->orderBy('waktu_mulai')
            ->get();

        $pastBookings = $siswa->bookings()
            ->with(['guruBk', 'riwayat'])
            ->whereIn('status', ['completed', 'cancelled', 'no_show'])
            ->orderBy('tanggal_booking', 'desc')
            ->paginate(10);

        return view('siswa.my-bookings', compact('activeBookings', 'pastBookings'));
    }

    public function exportBookingPDF($bookingId)
    {
        $booking = BookingKonseling::with(['siswa', 'guruBk', 'jadwal'])
            ->findOrFail($bookingId);
        
        $siswa = Auth::user()->siswa;
        
        // Validasi: hanya siswa pemilik booking yang bisa export
        if ($booking->siswa_id != $siswa->siswa_id) {
            abort(403, 'Unauthorized');
        }

        // Validasi: hanya bisa export jika booking sudah dikonfirmasi atau completed
        if (!in_array($booking->status, ['confirmed', 'completed'])) {
            return back()->with('error', 'PDF hanya dapat di-export untuk booking yang sudah dikonfirmasi oleh guru BK.');
        }

        $pdf = Pdf::loadView('siswa.booking-pdf', compact('booking'));
        $filename = 'Booking_' . $booking->booking_id . '_' . now()->format('YmdHis') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function cancelBooking(Request $request, $bookingId)
    {
        $booking = BookingKonseling::findOrFail($bookingId);
        $siswa = Auth::user()->siswa;

        if ($booking->siswa_id != $siswa->siswa_id) {
            abort(403, 'Unauthorized');
        }

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $validated = $request->validate([
            'alasan_pembatalan' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $booking->update([
                'status' => 'cancelled',
                'alasan_pembatalan' => $validated['alasan_pembatalan'],
            ]);

            // Decrement jadwal terisi
            $booking->jadwal->decrement('terisi');

            // Create notification
            Notifikasi::create([
                'user_id' => Auth::id(),
                'booking_id' => $booking->booking_id,
                'tipe' => 'cancellation',
                'judul' => 'Booking Dibatalkan',
                'pesan' => 'Booking konseling Anda pada tanggal ' . 
                          $booking->tanggal_booking->format('d/m/Y') . ' telah dibatalkan.',
                'channel' => 'in_app',
                'status_kirim' => 'sent',
                'waktu_kirim' => now(),
            ]);

            DB::commit();

            return redirect()->route('siswa.my-bookings')
                ->with('success', 'Booking berhasil dibatalkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function riwayat()
    {
        $siswa = Auth::user()->siswa;
        
        $riwayatList = $siswa->riwayatKonseling()
            ->with(['guruBk', 'booking'])
            ->orderBy('tanggal_konseling', 'desc')
            ->paginate(15);

        return view('siswa.riwayat', compact('riwayatList'));
    }

    public function riwayatDetail($riwayatId)
    {
        $riwayat = \App\Models\RiwayatKonseling::with(['guruBk', 'booking'])
            ->findOrFail($riwayatId);
        
        $siswa = Auth::user()->siswa;

        if ($riwayat->siswa_id != $siswa->siswa_id) {
            abort(403, 'Unauthorized');
        }

        return view('siswa.riwayat-detail', compact('riwayat'));
    }

    public function notifications()
    {
        $notifications = Auth::user()->notifikasi()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Mark all as read
        Auth::user()->notifikasi()->unread()->update(['is_read' => true]);

        return view('siswa.notifications', compact('notifications'));
    }

    public function profile()
    {
        $siswa = Auth::user()->siswa;
        
        return view('siswa.profile', compact('siswa'));
    }

    public function updateProfile(Request $request)
    {
        try {
            $siswa = Auth::user()->siswa;
            $user = Auth::user();

            if (!$siswa) {
                return back()->with('error', 'Data siswa tidak ditemukan.');
            }

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:100',
                'kelas' => 'required|in:10,11,12',
                'jurusan' => 'nullable|string|max:50',
                'tanggal_lahir' => 'nullable|date',
                'alamat' => 'nullable|string|max:500',
                'nama_wali' => 'nullable|string|max:100',
                'telepon_wali' => 'nullable|string|max:20',
                'phone_number' => 'nullable|string|max:20',
                'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ], [
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
                'kelas.required' => 'Kelas wajib dipilih.',
                'kelas.in' => 'Kelas harus dipilih dari pilihan yang tersedia (10, 11, atau 12).',
                'jurusan.max' => 'Jurusan maksimal 50 karakter.',
                'alamat.max' => 'Alamat maksimal 500 karakter.',
                'nama_wali.max' => 'Nama wali maksimal 100 karakter.',
                'telepon_wali.max' => 'Telepon wali maksimal 20 karakter.',
                'phone_number.max' => 'Nomor HP maksimal 20 karakter.',
                'foto_profil.image' => 'File harus berupa gambar.',
                'foto_profil.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'foto_profil.max' => 'Ukuran gambar maksimal 5MB.',
            ]);

            DB::beginTransaction();
            
            try {
                // Update data siswa menggunakan update() method
                $siswaData = [
                    'nama_lengkap' => trim($validated['nama_lengkap']),
                    'kelas' => $validated['kelas'],
                    'jurusan' => !empty(trim($validated['jurusan'] ?? '')) ? trim($validated['jurusan']) : null,
                    'tanggal_lahir' => !empty($validated['tanggal_lahir'] ?? '') ? $validated['tanggal_lahir'] : null,
                    'alamat' => !empty(trim($validated['alamat'] ?? '')) ? trim($validated['alamat']) : null,
                    'nama_wali' => !empty(trim($validated['nama_wali'] ?? '')) ? trim($validated['nama_wali']) : null,
                    'telepon_wali' => !empty(trim($validated['telepon_wali'] ?? '')) ? trim($validated['telepon_wali']) : null,
                ];
                
                // Simpan perubahan siswa
                $updated = $siswa->update($siswaData);
                
                if (!$updated) {
                    throw new \Exception('Gagal menyimpan data siswa');
                }

                // Update phone number di user
                if (isset($validated['phone_number'])) {
                    $user->phone_number = !empty(trim($validated['phone_number'])) ? trim($validated['phone_number']) : null;
                    if (!$user->save()) {
                        throw new \Exception('Gagal menyimpan nomor telepon');
                    }
                }

                // Handle foto profil upload
                if ($request->hasFile('foto_profil')) {
                    // Hapus foto lama jika ada
                    if ($siswa->foto_profil && Storage::disk('public')->exists($siswa->foto_profil)) {
                        Storage::disk('public')->delete($siswa->foto_profil);
                    }

                    // Simpan foto baru
                    $fotoPath = $request->file('foto_profil')->store('profiles/siswa', 'public');
                    $siswa->foto_profil = $fotoPath;
                    $siswa->save();
                }

                DB::commit();

                Log::info('Profile siswa berhasil diupdate', [
                    'user_id' => Auth::id(),
                    'siswa_id' => $siswa->siswa_id,
                ]);

                return redirect()->route('siswa.profile')->with('success', 'Profile berhasil diupdate.');

            } catch (\Exception $updateException) {
                DB::rollBack();
                Log::error('Error saat update profile siswa: ' . $updateException->getMessage(), [
                    'user_id' => Auth::id(),
                    'trace' => $updateException->getTraceAsString()
                ]);
                throw $updateException;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Log::warning('Validation error saat update profile siswa', [
                'user_id' => Auth::id(),
                'errors' => $e->errors()
            ]);
            return redirect()->route('siswa.profile')->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Log::error('Update profile siswa error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('siswa.profile')
                ->with('error', 'Terjadi kesalahan saat mengupdate profile: ' . $e->getMessage())
                ->withInput();
        }
    }
}

