<x-guest-layout>
 <x-slot name="title">Konfirmasi Kata Sandi</x-slot>
 <x-slot name="heroTitle">Area aman untuk melindungi akun Anda.</x-slot>
 <x-slot name="heroSubtitle">Konfirmasi kata sandi diperlukan sebelum melanjutkan tindakan sensitif pada sistem AquaSmart.</x-slot>

 <h1 class="lg-title">Konfirmasi kata sandi</h1>
 <p class="lg-subtitle">Ini adalah area aman aplikasi. Harap masukkan kembali kata sandi Anda sebelum melanjutkan.</p>

 <form method="POST" action="{{ route('password.confirm') }}">
 @csrf

 <div class="lg-field" style="margin-bottom: 20px;">
 <div class="lg-label-row">
 <label for="password" class="lg-label">Kata Sandi</label>
 </div>
 <div class="lg-input-box">
 <input id="password"
 type="password"
 name="password"
 required
 autofocus
 autocomplete="current-password"
 placeholder="••••••••"
 class="lg-input lg-input--pw">
 <button type="button"
 onclick="toggleAuthPassword('password', 'lgEyeConfirm')"
 class="lg-eye-btn"
 aria-label="Tampilkan atau sembunyikan kata sandi">
 <i id="lgEyeConfirm" class="fa-regular fa-eye"></i>
 </button>
 </div>
 @error('password')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 <button type="submit" class="lg-submit">
 <span>Konfirmasi</span>
 <i class="fa-solid fa-arrow-right text-xs"></i>
 </button>
 </form>
</x-guest-layout>
