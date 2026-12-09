<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Apotek Kinanthi') }} - Auth</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Poppins & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Nunito', sans-serif;
        }

        /* ─── Ultra-Clear Bening Transparent Card ─── */
        .auth-card {
            width: 100%;
            max-width: 380px;
            border-radius: 26px;
            background: rgba(0, 0, 0, 0.12);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1.5px solid rgba(255, 255, 255, 0.38);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4), inset 0 0 20px rgba(255, 255, 255, 0.1);
            padding: 38px 32px 30px 32px;
            margin: 0 auto;
        }

        /* ─── Transparent Pill Input ─── */
        .auth-input {
            width: 100%;
            height: 52px;
            border-radius: 9999px;
            background: rgba(0, 0, 0, 0.15);
            border: 1.2px solid rgba(255, 255, 255, 0.35);
            padding: 0 24px;
            font-size: 15px;
            color: #FFFDF8 !important;
            outline: none;
            transition: all 0.2s ease;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
        }

        .auth-input::placeholder {
            color: rgba(255, 255, 255, 0.75);
            font-size: 14.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
        }

        .auth-input:focus {
            background: rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.7);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
        }

        /* ─── Solid Ivory/White Pill Button ─── */
        .auth-button {
            width: 100%;
            height: 52px;
            border-radius: 9999px;
            background: #FFFDF5;
            color: #111827;
            font-size: 16px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            transition: all 0.2s ease;
        }

        .auth-button:hover {
            background: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
        }

        .auth-button:active {
            transform: translateY(0);
        }

        /* Prevent browser autofill from ruining dark glass theme */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: #FFFDF8 !important;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>
<body class="antialiased text-white min-h-screen overflow-x-hidden">
    <div class="relative min-h-screen flex items-center justify-center p-4 bg-[#0a1114]">
        
        {{-- Clean Mountain Wallpaper Background --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/auth-banner.jpg') }}" 
                 alt="Mountain Background" 
                 class="w-full h-full object-cover object-center select-none pointer-events-none"
                 loading="eager"
                 fetchpriority="high">
        </div>

        {{-- Center Ultra-Clear Transparent Card --}}
        <div class="relative z-10 w-full flex items-center justify-center">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>
