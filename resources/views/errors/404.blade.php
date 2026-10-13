<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 | IkuToys</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #fafafa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a1a1a;
        }

        .page {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0;
        }

        /* Bear */
        .bear {
            width: 200px;
            animation: gentle-float 3.5s ease-in-out infinite;
            margin-bottom: -8px;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.12));
        }
        @keyframes gentle-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* 404 */
        .code {
            font-size: 120px;
            font-weight: 300;
            letter-spacing: -6px;
            color: #e8e8e8;
            line-height: 1;
            margin-bottom: 8px;
        }
        .code span {
            color: #911c27;
            font-weight: 600;
        }

        /* Text */
        h1 {
            font-size: 20px;
            font-weight: 500;
            color: #1a1a1a;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        p {
            font-size: 14px;
            font-weight: 400;
            color: #9ca3af;
            margin-bottom: 32px;
        }

        /* Button */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #911c27;
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            padding: 11px 24px;
            border-radius: 10px;
            text-decoration: none;
            transition: opacity 0.2s;
            letter-spacing: -0.1px;
        }
        .btn:hover { opacity: 0.88; }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0 18px;
            width: 100%;
            max-width: 300px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        .divider span {
            font-size: 12px;
            color: #d1d5db;
        }

        /* Links */
        .links {
            display: flex;
            gap: 20px;
        }
        .links a {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: none;
            font-weight: 400;
            transition: color 0.2s;
        }
        .links a:hover { color: #911c27; }

        @media (max-width: 480px) {
            .bear { width: 150px; }
            .code { font-size: 88px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <img src="/images/assets/hata-404-ayi.png" class="bear" alt="IkuToys">

        <div class="code">4<span>0</span>4</div>

        <h1>Bu sayfa bulunamad&#x131;.</h1>
        <p>Arad&#x131;&#x11F;&#x131;n&#x131;z sayfa kald&#x131;r&#x131;lm&#x131;&#x15F; ya da ta&#x15F;&#x131;nm&#x131;&#x15F; olabilir.</p>

        <a href="/" class="btn">
            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Anasayfaya D&ouml;n
        </a>

        <div class="divider"><span>veya</span></div>

        <div class="links">
            <a href="/urunler">&#220;r&#xFC;nler</a>

            <a href="/randevu">Randevu Al</a>
        </div>
    </div>
</body>
</html>