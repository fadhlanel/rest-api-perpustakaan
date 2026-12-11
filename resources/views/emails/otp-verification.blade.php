<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background-color: #092b72; padding: 30px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .otp-box { background-color: #f0f9ff; border: 2px solid #0ea5e9; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
        .otp-code { font-size: 32px; font-weight: bold; color: #092b72; letter-spacing: 8px; }
        .warning { color: #dc2626; font-size: 14px; margin-top: 10px; }
        .footer { background-color: #f8fafc; padding: 20px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PustakaDigital</h1>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $nama }}</strong>,</p>
            <p>Terima kasih telah mendaftar di PustakaDigital. Berikut adalah kode verifikasi Anda:</p>
            
            <div class="otp-box">
                <div class="otp-code">{{ $otp }}</div>
                <p class="warning">Kode berlaku selama {{ $expiryMinutes }} menit</p>
            </div>
            
            <p>Jangan bagikan kode ini kepada siapapun. Jika Anda tidak merasa mendaftar, abaikan email ini.</p>
            
            <p>Salam,<br>Tim PustakaDigital</p>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
