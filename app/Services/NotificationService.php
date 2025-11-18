<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\BookingKonseling;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send booking confirmation notification
     */
    public function sendBookingConfirmation(BookingKonseling $booking)
    {
        $user = $booking->siswa->user;
        
        // Create in-app notification
        $notif = Notifikasi::create([
            'user_id' => $user->user_id,
            'booking_id' => $booking->booking_id,
            'tipe' => 'confirmation',
            'judul' => 'Booking Konseling Berhasil',
            'pesan' => sprintf(
                'Booking konseling Anda telah berhasil untuk tanggal %s pukul %s dengan %s.',
                $booking->tanggal_booking->format('d/m/Y'),
                substr($booking->waktu_mulai, 0, 5),
                $booking->guruBk->nama_lengkap
            ),
            'channel' => 'in_app',
            'status_kirim' => 'sent',
            'waktu_kirim' => now(),
        ]);

        // Send email notification
        $this->sendEmail($user->email, $notif);

        // Send WhatsApp notification if configured
        if ($user->phone_number) {
            $this->sendWhatsApp($user->phone_number, $notif->pesan);
        }
    }

    /**
     * Send booking reminder notification
     */
    public function sendBookingReminder(BookingKonseling $booking)
    {
        $user = $booking->siswa->user;
        
        $notif = Notifikasi::create([
            'user_id' => $user->user_id,
            'booking_id' => $booking->booking_id,
            'tipe' => 'reminder',
            'judul' => 'Pengingat Konseling',
            'pesan' => sprintf(
                'Pengingat: Anda memiliki jadwal konseling besok tanggal %s pukul %s dengan %s. Harap hadir tepat waktu.',
                $booking->tanggal_booking->format('d/m/Y'),
                substr($booking->waktu_mulai, 0, 5),
                $booking->guruBk->nama_lengkap
            ),
            'channel' => 'in_app',
            'status_kirim' => 'sent',
            'waktu_kirim' => now(),
        ]);

        $this->sendEmail($user->email, $notif);

        if ($user->phone_number) {
            $this->sendWhatsApp($user->phone_number, $notif->pesan);
        }
    }

    /**
     * Send booking confirmation from Guru BK
     */
    public function sendGuruConfirmation(BookingKonseling $booking)
    {
        $user = $booking->siswa->user;
        
        $notif = Notifikasi::create([
            'user_id' => $user->user_id,
            'booking_id' => $booking->booking_id,
            'tipe' => 'confirmation',
            'judul' => 'Booking Dikonfirmasi Guru BK',
            'pesan' => sprintf(
                'Booking konseling Anda untuk tanggal %s pukul %s telah dikonfirmasi oleh %s.',
                $booking->tanggal_booking->format('d/m/Y'),
                substr($booking->waktu_mulai, 0, 5),
                $booking->guruBk->nama_lengkap
            ),
            'channel' => 'in_app',
            'status_kirim' => 'sent',
            'waktu_kirim' => now(),
        ]);

        $this->sendEmail($user->email, $notif);

        if ($user->phone_number) {
            $this->sendWhatsApp($user->phone_number, $notif->pesan);
        }
    }

    /**
     * Send cancellation notification
     */
    public function sendCancellationNotification(BookingKonseling $booking, $reason = null)
    {
        $user = $booking->siswa->user;
        
        $message = sprintf(
            'Booking konseling Anda untuk tanggal %s pukul %s telah dibatalkan.',
            $booking->tanggal_booking->format('d/m/Y'),
            substr($booking->waktu_mulai, 0, 5)
        );

        if ($reason) {
            $message .= ' Alasan: ' . $reason;
        }

        $notif = Notifikasi::create([
            'user_id' => $user->user_id,
            'booking_id' => $booking->booking_id,
            'tipe' => 'cancellation',
            'judul' => 'Booking Dibatalkan',
            'pesan' => $message,
            'channel' => 'in_app',
            'status_kirim' => 'sent',
            'waktu_kirim' => now(),
        ]);

        $this->sendEmail($user->email, $notif);
    }

    /**
     * Send email notification
     */
    private function sendEmail($email, Notifikasi $notif)
    {
        try {
            Mail::send('emails.notification', ['notif' => $notif], function ($message) use ($email, $notif) {
                $message->to($email)
                    ->subject($notif->judul);
            });

            Log::info("Email sent to {$email}: {$notif->judul}");
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$email}: " . $e->getMessage());
        }
    }

    /**
     * Send WhatsApp notification
     */
    private function sendWhatsApp($phoneNumber, $message)
    {
        $apiUrl = env('WHATSAPP_API_URL');
        $apiKey = env('WHATSAPP_API_KEY');

        if (!$apiUrl || !$apiKey) {
            Log::warning('WhatsApp API not configured');
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl, [
                'phone' => $phoneNumber,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp sent to {$phoneNumber}");
            } else {
                Log::error("Failed to send WhatsApp to {$phoneNumber}: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp error: " . $e->getMessage());
        }
    }

    /**
     * Process pending reminders (should be called by scheduler)
     */
    public function processPendingReminders()
    {
        $reminderHours = \App\Models\SystemSetting::get('reminder_hours_before', 24);
        $reminderTime = now()->addHours($reminderHours);

        $bookings = BookingKonseling::where('status', 'confirmed')
            ->whereDate('tanggal_booking', $reminderTime->toDateString())
            ->whereTime('waktu_mulai', '>=', $reminderTime->toTimeString())
            ->whereTime('waktu_mulai', '<=', $reminderTime->addHour()->toTimeString())
            ->get();

        foreach ($bookings as $booking) {
            // Check if reminder already sent
            $reminderExists = Notifikasi::where('booking_id', $booking->booking_id)
                ->where('tipe', 'reminder')
                ->exists();

            if (!$reminderExists) {
                $this->sendBookingReminder($booking);
            }
        }
    }
}

