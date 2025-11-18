<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - BK Konseling</title>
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
        .btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn:hover {
            background: #0056b3;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 Reset Password</h1>
        <p>BK Konseling System</p>
    </div>
    
    <div class="content">
        <h2>Halo{{ $userName ? ' ' . $userName : '' }}!</h2>
        
        <p>Kami menerima permintaan untuk mereset password akun BK Konseling Anda.</p>
        
        <p>Jika Anda memang meminta reset password, silakan klik tombol di bawah ini:</p>
        
        <div style="text-align: center;">
            <a href="{{ $resetUrl }}" class="btn">Reset Password</a>
        </div>
        
        <p><strong>Atau salin dan buka link berikut di browser Anda:</strong></p>
        <p style="word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 5px;">
            {{ $resetUrl }}
        </p>
        
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #856404;">⚠️ Penting:</h4>
            <ul style="color: #856404; margin-bottom: 0;">
                <li>Link ini hanya berlaku selama <strong>1 jam</strong></li>
                <li>Jika Anda tidak meminta reset password, abaikan email ini</li>
                <li>Password Anda tidak akan berubah sampai Anda mengklik link di atas</li>
            </ul>
        </div>
        
        <p>Jika Anda mengalami kesulitan, silakan hubungi administrator sistem.</p>
        
        <p>Terima kasih,<br>
        <strong>Tim BK Konseling</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
        <p>&copy; {{ date('Y') }} BK Konseling System. All rights reserved.</p>
    </div>
</body>
</html>
