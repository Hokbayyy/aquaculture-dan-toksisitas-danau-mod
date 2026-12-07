<x-guest-layout>
 <x-slot name="title">Masuk ke Akun</x-slot>
 <x-slot name="heroTitle">Pantau kualitas air lebih tenang dan akurat.</x-slot>
 <x-slot name="heroSubtitle">Telemetri sensor real-time, peringatan dini, dan laporan otomatis dari CoE STAS-RG.</x-slot>

 <h1 class="lg-title">Selamat datang kembali</h1>
 <p class="lg-subtitle">Masuk untuk melanjutkan pemantauan perangkat Anda.</p>

 @if (session('status'))
 <div class="lg-status">
 {{ session('status') }}
 </div>
 @endif

 <form method="POST" action="{{ route('login') }}">
 @csrf

 {{-- Email --}}
 <div class="lg-field">
 <div class="lg-label-row">
 <label for="email" class="lg-label">Email</label>
 </div>
 <div class="lg-input-box">
 <input id="email"
 type="email"
 name="email"
 value="{{ old('email') }}"
 required
 autofocus
 autocomplete="username"
 placeholder="nama@email.com"
 class="lg-input">
 </div>
 @error('email')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 {{-- Kata Sandi --}}
 <div class="lg-field">
 <div class="lg-label-row">
 <label for="password" class="lg-label">Kata Sandi</label>
 @if (Route::has('password.request'))
 <a href="{{ route('password.request') }}" class="lg-forgot">Lupa sandi?</a>
 @endif
 </div>
 <div class="lg-input-box">
 <input id="password"
 type="password"
 name="password"
 required
 autocomplete="current-password"
 placeholder="••••••••"
 class="lg-input lg-input--pw">
 <button type="button"
 onclick="toggleAuthPassword('password', 'lgEyeLogin')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan kata sandi">
 <i id="lgEyeLogin" class="fa-regular fa-eye"></i>
 </button>
 </div>
 @error('password')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 {{-- Ingat Saya --}}
 <div class="lg-remember-row">
 <input type="checkbox" name="remember" id="remember">
 <label for="remember">Ingat saya di perangkat ini</label>
 </div>

 <button type="submit" class="lg-submit">
 <span>Masuk</span>
 <i class="fa-solid fa-arrow-right text-xs"></i>
 </button>
 </form>

 <div class="lg-divider">Atau</div>

 <div class="lg-secondary-links">
 <a href="/" class="lg-ghost-btn">
 <i class="fa-solid fa-house text-xs"></i>
 <span>Beranda</span>
 </a>
 @if (Route::has('register'))
 <a href="{{ route('register') }}" class="lg-ghost-btn">
 <i class="fa-solid fa-user-plus text-xs"></i>
 <span>Daftar Akun</span>
 </a>
 @endif
 </div>

 @if (Route::has('register'))
 <p class="lg-footer-note">
 Baru di AquaSmart?
 <a href="{{ route('register') }}">Buat akun baru</a>
 </p>
 @endif
</x-guest-layout>
