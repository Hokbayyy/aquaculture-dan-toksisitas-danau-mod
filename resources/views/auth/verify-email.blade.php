<x-guest-layout>
 <x-slot name="title">Verifikasi Email</x-slot>
 <x-slot name="heroTitle">Satu langkah lagi sebelum mulai memantau.</x-slot>
 <x-slot name="heroSubtitle">Verifikasi alamat email membantu kami menjaga keamanan akun dan mengirimkan notifikasi penting.</x-slot>

 <h1 class="lg-title">Verifikasi email Anda</h1>
 <p class="lg-subtitle">
 Terima kasih telah mendaftar! Silakan buka kotak masuk email Anda dan klik tautan verifikasi yang baru saja kami kirimkan. Jika belum menerimanya, Anda dapat mengirim ulang.
 </p>

 @if (session('status') == 'verification-link-sent')
 <div class="lg-status">
 Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
 </div>
 @endif

 <form method="POST" action="{{ route('verification.send') }}" style="margin-bottom: 12px;">
 @csrf
 <button type="submit" class="lg-submit">
 <span>Kirim Ulang Email Verifikasi</span>
 <i class="fa-solid fa-paper-plane text-xs"></i>
 </button>
 </form>

 <form method="POST" action="{{ route('logout') }}">
 @csrf
 <button type="submit" class="lg-ghost-btn">
 <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
 <span>Keluar dari Akun</span>
 </button>
 </form>
</x-guest-layout>
