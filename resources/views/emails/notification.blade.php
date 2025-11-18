<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .notification-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 BK Konseling</h1>
        <p>Sistem Manajemen Konseling Sekolah</p>
    </div>
    
    <div class="content">
        <div class="notification-box">
            <h2>{{ $notif->judul }}</h2>
            <p>{{ $notif->pesan }}</p>
            
            @if($notif->booking)
                <hr>
                <p><strong>Detail Booking:</strong></p>
                <ul>
                    <li>Guru BK: {{ $notif->booking->guruBk->nama_lengkap }}</li>
                    <li>Tanggal: {{ $notif->booking->tanggal_booking->format('d F Y') }}</li>
                    <li>Waktu: {{ substr($notif->booking->waktu_mulai, 0, 5) }} - {{ substr($notif->booking->waktu_selesai, 0, 5) }} WIB</li>
                    @if($notif->booking->jadwal && $notif->booking->jadwal->lokasi)
                        <li>Lokasi: {{ $notif->booking->jadwal->lokasi }}</li>
                    @endif
                </ul>
            @endif
        </div>
        
        <p>
            <a href="{{ url('/') }}" class="button">Buka Aplikasi</a>
        </p>
        
        <p style="color: #666; font-size: 14px;">
            Jika Anda memiliki pertanyaan, silakan hubungi Guru BK di sekolah.
        </p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem BK Konseling</p>
        <p>&copy; {{ date('Y') }} BK Konseling. All rights reserved.</p>
    </div>
</body>
</html>

