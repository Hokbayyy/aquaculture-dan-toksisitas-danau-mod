<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Page Title & SEO Meta Tags -->
    <title>{{ isset($title) ? $title . ' — ' . config('app.name', 'AquaSmart Monitor') : (config('app.name', 'AquaSmart Monitor') . ' — Real-Time IoT Water Quality Intelligence | CoE STAS-RG') }}</title>
    
    <meta name="description" content="{{ $metaDescription ?? 'AquaSmart Monitor — Platform pemantauan kualitas air real-time berbasis IoT dan AI dari CoE STAS-RG. Pantau 7 parameter penting: pH, suhu air, DO, kekeruhan, EC, TDS, dan ORP.' }}">
    <meta name="keywords" content="{{ $metaKeywords ?? 'AquaSmart Monitor, pemantauan kualitas air, IoT tambak, telemetri perairan, sensor IoT danau, pH air, dissolved oxygen, STAS-RG Telkom University, smart aquaculture' }}">
    <meta name="author" content="Center of Excellence STAS-RG">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ isset($title) ? $title . ' — AquaSmart Monitor' : 'AquaSmart Monitor — Real-Time IoT Water Quality Intelligence' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Platform pemantauan kualitas air real-time berbasis IoT dan AI dari CoE STAS-RG.' }}">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <meta property="og:site_name" content="AquaSmart Monitor">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ isset($title) ? $title . ' — AquaSmart Monitor' : 'AquaSmart Monitor — Real-Time IoT Water Quality Intelligence' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Platform pemantauan kualitas air real-time berbasis IoT dan AI dari CoE STAS-RG.' }}">
    <meta name="twitter:image" content="{{ asset('assets/images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-[#111827] bg-[#F8F9FA] min-h-screen selection:bg-[#0AB600] selection:text-white">
    <div class="min-h-screen bg-[#F8F9FA] flex flex-col justify-between">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white border-b border-[#E5E7EB]">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Global Footer -->
        @include('layouts.footer')
    </div>

    <!-- 🤖 Floating AI Copilot Widget (Global Bottom-Right) -->
    <x-ai-floating-widget />

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AquaSmart IoT Audio Siren & Push Notification Engine -->
    <script src="{{ asset('js/aqua-alert.js') }}"></script>
</body>
</html>