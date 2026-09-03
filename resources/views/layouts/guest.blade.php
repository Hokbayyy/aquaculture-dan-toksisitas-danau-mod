<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Page Title & SEO Meta Tags -->
        <title>{{ isset($title) ? $title . ' — ' . config('app.name', 'AquaSmart Monitor') : (config('app.name', 'AquaSmart Monitor') . ' — Authentication & Account Portal') }}</title>
        
        <meta name="description" content="{{ $metaDescription ?? 'Portal autentikasi dan akun AquaSmart Monitor by CoE STAS-RG. Masuk atau daftar untuk mengakses dasbor telemetri kualitas air real-time.' }}">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Favicon & App Icons -->
        <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ isset($title) ? $title . ' — AquaSmart Monitor' : 'AquaSmart Monitor — Portal Akun' }}">
        <meta property="og:description" content="Portal autentikasi AquaSmart Monitor by CoE STAS-RG.">
        <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
        <meta property="og:site_name" content="AquaSmart Monitor">

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#111827] antialiased bg-[#F8F9FA] selection:bg-[#0AB600] selection:text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-10 px-4 bg-[#F8F9FA]">
            <div class="mb-6">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo" class="w-10 h-10 object-contain">
                    <div class="flex flex-col">
                        <span class="font-bold text-[#111827] text-lg leading-tight">Aqua Smart Monitor</span>
                        <span class="text-xs text-[#4B5563] font-medium">by CoE STAS-RG</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white border border-[#E5E7EB] overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
