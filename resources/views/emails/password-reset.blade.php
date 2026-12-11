<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background-color: #092b72; padding: 30px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .button { display: inline-block; background-color: #0ea5e9; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; margin: 20px 0; }
        .warning { color: #dc2626; font-size: 14px; margin-top: 10px; }
        .footer { background-color: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #64748b; }
        .link-box { background-color: #f0f9ff; border: 1px solid #e0f2fe; padding: 15px; border-radius: 6px; word-break: break-all; font-size: 12px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PustakaDigital</h1>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $nama }}</strong>,</p>
            <p>Kami menerima permintaan reset password untuk akun Anda. Klik tombol di bawah untuk mengatur password baru:</p>
            
            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="button">Reset Password</a>
            </div>
            
            <p class="warning">Link ini berlaku selama {{ $expiryMinutes }} menit.</p>
            
            <p>Jika tombol tidak berfungsi, salin dan tempel link berikut ke browser Anda:</p>
            <div class="link-box">{{ $resetUrl }}</div>
            
            <p>Jika Anda tidak meminta reset password, abaikan email ini. Akun Anda tetap aman.</p>
            
            <p>Salam,<br>Tim PustakaDigital</p>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
