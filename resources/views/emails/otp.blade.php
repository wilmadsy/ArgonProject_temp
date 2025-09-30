<!DOCTYPE html>
<html>
<head>
    <title>Kode OTP Anda</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .otp-container { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 8px; 
            max-width: 600px; 
            margin: 0 auto;
        }
        .otp-code {
            font-size: 24px; 
            letter-spacing: 3px; 
            color: #2563eb; 
            font-weight: bold;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <h2>Verifikasi Akun Anda</h2>
        <p>Gunakan kode OTP berikut untuk menyelesaikan registrasi:</p>
        
        <div class="otp-code">{{ $otp }}</div>
        
        <p><strong>Kode ini berlaku 10 menit.</strong></p>
        <p>Jika Anda tidak meminta ini, abaikan email ini.</p>
        
        <hr>
        
        <p>Hormat kami,<br>
        Tim {{ config('app.name') }}</p>
    </div>
</body>
</html>