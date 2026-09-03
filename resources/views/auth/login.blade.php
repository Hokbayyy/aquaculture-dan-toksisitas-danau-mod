<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun — AquaSmart Monitor | CoE STAS-RG</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Masuk ke portal dasbor telemetri AquaSmart Monitor untuk memantau data kualitas air real-time.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Masuk ke Akun — AquaSmart Monitor">
    <meta property="og:description" content="Masuk ke portal dasbor telemetri AquaSmart Monitor.">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#0AB600',
                            hover: '#089A00',
                            subtle: 'rgba(10, 182, 0, 0.08)',
                        },
                        hero: {
                            dark: '#0F1A12',
                            mid: '#132A18',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }

        .blob-bg {
            background: linear-gradient(135deg, #0F1A12 0%, #132A18 45%, #080E0A 100%);
        }

        .tab-active {
            background: #0AB600;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 9999px;
        }

        .tab-inactive {
            color: #6B7280;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .tab-inactive:hover {
            color: #111827;
        }

        .input-field {
            background: #FAFBFC;
            border: 1px solid #E5E7EB;
            transition: all 0.2s;
            font-size: 0.88rem;
        }
        .input-field:focus {
            outline: none;
            border-color: #0AB600;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(10, 182, 0, 0.12);
        }

        .btn-login {
            background: #0AB600;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            background: #089A00;
            transform: translateY(-1px);
        }

        .glass-footer {
            background: rgba(15, 26, 18, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
    </style>
</head>
<body class="blob-bg flex items-center justify-center min-h-screen p-4 sm:p-6">

    <div class="w-full max-w-4xl bg-white border border-[#E5E7EB] rounded-2xl overflow-hidden flex flex-col md:flex-row" style="min-height: 540px;">

        {{-- KIRI: FORM LOGIN --}}
        <div class="w-full md:w-1/2 p-8 sm:p-10 flex flex-col justify-between">

            <div>
                {{-- Logo & Brand --}}
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="AquaSmart Logo" class="w-9 h-9 object-contain">
                    <div class="flex flex-col">
                        <span class="font-bold text-[#111827] text-base leading-tight">Aqua Smart Monitor</span>
                        <span class="text-[11px] text-[#4B5563] font-medium">by CoE STAS-RG</span>
                    </div>
                </div>

                <h1 class="text-2xl font-bold text-[#111827] mb-1">Welcome Back!</h1>
                <p class="text-sm text-[#6B7280] mb-6">Sign in to monitor water quality in real-time</p>

                {{-- Tabs Sign In / Sign Up --}}
                <div class="flex bg-[#F1F3F5] rounded-full p-1 mb-6 border border-[#E5E7EB]">
                    <button type="button" class="tab-active flex-1 text-sm py-1.5 px-4 cursor-default">Sign In</button>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="tab-inactive flex-1 text-sm py-1.5 px-4 text-center">Sign Up</a>
                    @endif
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-4 text-sm text-[#0AB600] bg-[rgba(10,182,0,0.08)] border border-[rgba(10,182,0,0.2)] p-3 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="relative mb-3">
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            required autofocus placeholder="Enter your email"
                            class="input-field w-full px-4 py-2.5 rounded-lg text-[#111827] pr-10">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[#9CA3AF]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        @error('email')
                            <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="relative mb-4">
                        <input id="password" type="password" name="password"
                            required placeholder="Enter your password"
                            class="input-field w-full px-4 py-2.5 rounded-lg text-[#111827] pr-10">
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#9CA3AF] hover:text-[#4B5563]">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                        @error('password')
                            <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me + Forgot Password --}}
                    <div class="flex items-center justify-between mb-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" id="remember" class="hidden">
                            <div id="remember-box" class="w-4 h-4 rounded border border-[#D1D5DB] flex items-center justify-center cursor-pointer transition-colors" onclick="toggleRemember()">
                                <div id="remember-inner" class="w-2.5 h-2.5 rounded-sm bg-[#0AB600] opacity-0 transition-opacity"></div>
                            </div>
                            <span class="text-sm text-[#4B5563]">Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-[#0AB600] hover:text-[#089A00] font-semibold transition-colors">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    {{-- Login Button --}}
                    <button type="submit" class="btn-login w-full py-2.5 text-white text-sm font-semibold rounded-lg cursor-pointer">
                        Sign In
                    </button>
                </form>
            </div>

            <div class="pt-6 border-t border-[#F0F1F3] mt-6 text-center">
                <a href="/" class="text-xs text-[#6B7280] hover:text-[#0AB600] font-medium transition-colors">
                    ← Back to Homepage
                </a>
            </div>
        </div>

        {{-- KANAN: VIDEO BACKGROUND --}}
        <div class="hidden md:flex md:w-1/2 relative overflow-hidden flex-col justify-end p-6 bg-[#0F1A12]">
            <video autoplay muted loop playsinline
                class="absolute inset-0 w-full h-full object-cover opacity-85">
                <source src="{{ asset('assets/images/_MConverter.eu_mp_.webm') }}" type="video/webm">
            </video>
            
            {{-- Dark ambient overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F1A12]/90 via-[#0F1A12]/30 to-transparent"></div>

            {{-- Footer glass --}}
            <div class="glass-footer rounded-xl p-4 text-center relative z-10">
                <p class="text-white text-xs font-medium opacity-90">© 2025 AquaSmart Monitor by CoE STAS-RG</p>
                <p class="text-[#9CA3AF] text-[11px] mt-0.5">Real-time IoT water quality intelligence for Indonesia.</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function toggleRemember() {
            const cb = document.getElementById('remember');
            cb.checked = !cb.checked;
            const inner = document.getElementById('remember-inner');
            const box = document.getElementById('remember-box');
            if (cb.checked) {
                inner.classList.remove('opacity-0');
                box.classList.add('border-[#0AB600]');
            } else {
                inner.classList.add('opacity-0');
                box.classList.remove('border-[#0AB600]');
            }
        }
    </script>
</body>
</html>
