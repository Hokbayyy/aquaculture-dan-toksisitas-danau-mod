<x-guest-layout>
 <x-slot name="title">Atur Ulang Kata Sandi</x-slot>
 <x-slot name="heroTitle">Amankan kembali akun pemantauan Anda.</x-slot>
 <x-slot name="heroSubtitle">Buat kata sandi baru yang kuat untuk menjaga keamanan data sensor dan perangkat Anda.</x-slot>

 <h1 class="lg-title">Atur ulang sandi</h1>
 <p class="lg-subtitle">Masukkan email dan kata sandi baru untuk memperbarui akses akun Anda.</p>

 <form method="POST" action="{{ route('password.store') }}">
 @csrf
 <input type="hidden" name="token" value="{{ $request->route('token') }}">

 {{-- Email --}}
 <div class="lg-field">
 <div class="lg-label-row">
 <label for="email" class="lg-label">Alamat Email</label>
 </div>
 <div class="lg-input-box">
 <input id="email"
 type="email"
 name="email"
 value="{{ old('email', $request->email) }}"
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

 {{-- Kata Sandi Baru --}}
 <div class="lg-field">
 <div class="lg-label-row">
 <label for="password" class="lg-label">Kata Sandi Baru</label>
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
 onclick="toggleAuthPassword('password', 'lgEyeReset1')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan kata sandi">
 <i id="lgEyeReset1" class="fa-regular fa-eye"></i>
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
 placeholder="Ulangi kata sandi baru"
 class="lg-input lg-input--pw">
 <button type="button"
 onclick="toggleAuthPassword('password_confirmation', 'lgEyeReset2')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
 <i id="lgEyeReset2" class="fa-regular fa-eye"></i>
 </button>
 </div>
 @error('password_confirmation')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 <button type="submit" class="lg-submit">
 <span>Simpan Kata Sandi Baru</span>
 <i class="fa-solid fa-check text-xs"></i>
 </button>
 </form>

 <p class="lg-footer-note">
 <a href="{{ route('login') }}">← Kembali ke halaman Masuk</a>
 </p>
</x-guest-layout>
