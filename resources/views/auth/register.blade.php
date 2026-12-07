<x-guest-layout>
 <x-slot name="title">Daftar Akun Baru</x-slot>
 <x-slot name="heroTitle">Mulai pantau kualitas air kolam Anda hari ini.</x-slot>
 <x-slot name="heroSubtitle">Hubungkan sensor IoT, terima peringatan dini, dan unduh laporan kapan saja.</x-slot>

 <h1 class="lg-title">Buat akun baru</h1>
 <p class="lg-subtitle">Daftar untuk mengakses dasbor telemetri AquaSmart Monitor.</p>

 <form method="POST" action="{{ route('register') }}">
 @csrf

 {{-- Nama Lengkap --}}
 <div class="lg-field">
 <div class="lg-label-row">
 <label for="name" class="lg-label">Nama Lengkap</label>
 </div>
 <div class="lg-input-box">
 <input id="name"
 type="text"
 name="name"
 value="{{ old('name') }}"
 required
 autofocus
 autocomplete="name"
 placeholder="Contoh: Budi Santoso"
 class="lg-input">
 </div>
 @error('name')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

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
 </div>
 <div class="lg-input-box">
 <input id="password"
 type="password"
 name="password"
 required
 autocomplete="new-password"
 placeholder="Minimal 8 karakter"
 class="lg-input lg-input--pw">
 <button type="button"
 onclick="toggleAuthPassword('password', 'lgEyeReg1')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan kata sandi">
 <i id="lgEyeReg1" class="fa-regular fa-eye"></i>
 </button>
 </div>
 @error('password')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 {{-- Konfirmasi Kata Sandi --}}
 <div class="lg-field" style="margin-bottom: 20px;">
 <div class="lg-label-row">
 <label for="password_confirmation" class="lg-label">Konfirmasi Kata Sandi</label>
 </div>
 <div class="lg-input-box">
 <input id="password_confirmation"
 type="password"
 name="password_confirmation"
 required
 autocomplete="new-password"
 placeholder="Ulangi kata sandi"
 class="lg-input lg-input--pw">
 <button type="button"
 onclick="toggleAuthPassword('password_confirmation', 'lgEyeReg2')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
 <i id="lgEyeReg2" class="fa-regular fa-eye"></i>
 </button>
 </div>
 @error('password_confirmation')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 <button type="submit" class="lg-submit">
 <span>Daftar Sekarang</span>
 <i class="fa-solid fa-arrow-right text-xs"></i>
 </button>
 </form>

 <div class="lg-divider">Atau</div>

 <div class="lg-secondary-links">
 <a href="/" class="lg-ghost-btn">
 <i class="fa-solid fa-house text-xs"></i>
 <span>Beranda</span>
 </a>
 <a href="{{ route('login') }}" class="lg-ghost-btn">
 <i class="fa-solid fa-right-to-bracket text-xs"></i>
 <span>Masuk</span>
 </a>
 </div>

 <p class="lg-footer-note">
 Sudah punya akun?
 <a href="{{ route('login') }}">Masuk di sini</a>
 </p>
</x-guest-layout>
