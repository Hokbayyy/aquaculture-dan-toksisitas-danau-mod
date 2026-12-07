<x-guest-layout>
 <x-slot name="title">Lupa Kata Sandi</x-slot>
 <x-slot name="heroTitle">Pulihkan akses akun Anda dengan cepat.</x-slot>
 <x-slot name="heroSubtitle">Kami akan mengirimkan tautan aman untuk mengatur ulang kata sandi ke email terdaftar Anda.</x-slot>

 <h1 class="lg-title">Lupa kata sandi?</h1>
 <p class="lg-subtitle">Masukkan alamat email akun Anda, lalu kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>

 @if (session('status'))
 <div class="lg-status">
 {{ session('status') }}
 </div>
 @endif

 <form method="POST" action="{{ route('password.email') }}">
 @csrf

 <div class="lg-field" style="margin-bottom: 20px;">
 <div class="lg-label-row">
 <label for="email" class="lg-label">Alamat Email</label>
 </div>
 <div class="lg-input-box">
 <input id="email"
 type="email"
 name="email"
 value="{{ old('email') }}"
 required
 autofocus
 placeholder="nama@email.com"
 class="lg-input">
 </div>
 @error('email')
 <p class="lg-error">{{ $message }}</p>
 @enderror
 </div>

 <button type="submit" class="lg-submit">
 <span>Kirim Tautan Reset</span>
 <i class="fa-solid fa-paper-plane text-xs"></i>
 </button>
 </form>

 <p class="lg-footer-note">
 Ingat kata sandi Anda?
 <a href="{{ route('login') }}">Kembali ke halaman Masuk</a>
 </p>
</x-guest-layout>
