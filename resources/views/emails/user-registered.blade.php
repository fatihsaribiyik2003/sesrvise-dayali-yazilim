<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>IkuToys Ailesine Hoşgeldiniz!</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #911c27;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            font-size: 22px;
            margin-top: 0;
            color: #911c27;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .credentials {
            background-color: #f9f9f9;
            border-left: 4px solid #911c27;
            padding: 20px;
            margin: 30px 0;
        }
        .credentials p {
            margin: 10px 0;
            font-size: 16px;
        }
        .credentials strong {
            color: #555555;
            display: inline-block;
            width: 120px;
        }
        .temp-password {
            font-family: monospace;
            font-size: 18px;
            font-weight: bold;
            color: #911c27;
            background-color: #ffffff;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
        }
        .btn-container {
            text-align: center;
            margin: 40px 0 20px;
        }
        .btn {
            background-color: #911c27;
            color: #ffffff;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #888888;
            border-top: 1px solid #eeeeee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>IkuToys</h1>
        </div>
        <div class="content">
            <h2>Merhaba {{ $user->name }}, IkuToys Ailesine Hoşgeldin!</h2>
            
            <p>Harika bir seçim yaptın! Misafir olarak gerçekleştirdiğin alışveriş sırasında, siparişlerini daha kolay takip edebilmen için senin adına otomatik olarak bir hesap oluşturduk.</p>
            
            <p>Hesabına giriş yapabilmek için geçici şifren aşağıdadır. Güvenliğin için ilk girişinden sonra <b>Hesap Ayarları</b> bölümünden şifreni değiştirmeni tavsiye ederiz.</p>
            
            <div class="credentials">
                <p><strong>E-Posta:</strong> {{ $user->email }}</p>
                <p><strong>Geçici Şifre:</strong> <span class="temp-password">{{ $tempPassword }}</span></p>
            </div>
            
            <div class="btn-container">
                <a href="{{ route('login') }}" class="btn">Hesabıma Giriş Yap</a>
            </div>
            
            <p>Bizi tercih ettiğin için teşekkür ederiz!<br>Sevgilerle,<br><strong>IkuToys Ekibi</strong></p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} IkuToys. Tüm hakları saklıdır.</p>
            <p>Bu e-posta otomatik olarak gönderilmiştir. Lütfen bu maile cevap vermeyiniz.</p>
        </div>
    </div>
</body>
</html>
