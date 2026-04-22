<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \App\Models\Setting::getValue('shop_name', 'BrewBliss') }} | Welcome</title>
    <link rel="icon" type="image/png" href="{{ asset('branding/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: only light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "DM Sans", "Segoe UI", Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
            display: grid;
            place-items: center;
            padding: 22px;
        }
        .hero {
            width: min(740px, 100%);
            text-align: center;
            background: #f3f4f6;
        }
        .logo {
            width: min(420px, 88%);
            display: block;
            margin: 0 auto 20px;
        }
        .welcome-text {
            margin: 0 0 8px;
            font-size: clamp(30px, 5.2vw, 52px);
            font-weight: 800;
            letter-spacing: .2px;
            animation: fadeSlide .8s ease-out both;
        }
        .tagline {
            margin: 0 auto 26px;
            max-width: 640px;
            font-size: clamp(16px, 2.2vw, 22px);
            line-height: 1.5;
            color: #374151;
            animation: fadeSlide .95s ease-out both;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 999px;
            padding: 12px 26px;
            text-align: center;
            text-decoration: none;
            font-weight: 700;
            transition: all .2s ease;
            animation: fadeSlide 1.1s ease-out both;
        }
        .btn-primary { background: #111827; color: #fff; }
        .btn-primary:hover { background: #000; transform: translateY(-1px); }
        @keyframes fadeSlide {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    @php
        $shopName = \App\Models\Setting::getValue('shop_name', 'BrewBliss');
        $tagline = \App\Models\Setting::getValue('tagline', 'Sip. Smile. Repeat. Your daily brew, perfectly crafted at BrewBliss.');
        $logo = \App\Models\Setting::getValue('logo', '');
        $defaultLogo = asset('branding/brew-bliss-black.png');
    @endphp
    <div class="hero">
        <img class="logo" src="{{ $logo ? asset('storage/'.$logo) : $defaultLogo }}" alt="{{ $shopName }} logo">
        <h1 class="welcome-text">POS</h1>
        <p class="tagline">{{ $tagline }}</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
    </div>
</body>
</html>
