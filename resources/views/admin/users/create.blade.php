<x-admin-glassy-layout title="Tambah Pengguna Baru" active-dock="users">
 <div class="gd-enter">
 <header class="gd-view-head">
 <div>
 <h1>Tambah Pengguna Baru</h1>
 <p>Buat akun operator baru agar dapat mengakses dasbor pemantauan kualitas air AquaSmart.</p>
 </div>
 <div class="gd-view-actions">
 <a href="{{ route('users.index') }}" class="gd-secondary">
 <i class="fa-solid fa-arrow-left"></i>
 <span>Kembali ke Daftar</span>
 </a>
 </div>
 </header>

 @if($errors->any())
 <div class="gd-flash gd-flash--err" style="align-items:flex-start;">
 <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
 <div>
 <strong style="display:block; margin-bottom:4px;">Terjadi kesalahan pada input:</strong>
 <ul style="margin:0; padding-left:18px; display:grid; gap:2px;">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
 </div>
 @endif

 @if(session('error'))
 <div class="gd-flash gd-flash--err">
 <i class="fa-solid fa-circle-exclamation"></i>
 <span>{{ session('error') }}</span>
 </div>
 @endif

 <section class="gd-panel" style="max-width:760px;">
 <header class="gd-panel-head">
 <div>
 <h2>Informasi Akun Pengguna</h2>
 <p>Lengkapi nama lengkap, email, nomor telepon, dan kata sandi login.</p>
 </div>
 <span class="gd-unit">BARU</span>
 </header>

 <form method="POST" action="{{ route('users.store') }}" style="display:grid; gap:16px;">
 @csrf

 <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px;">
 <div style="grid-column: 1 / -1;">
 <label for="name" class="gd-field-label">Nama Lengkap</label>
 <input type="text"
 name="name"
 id="name"
 value="{{ old('name') }}"
 placeholder="Contoh: Budi Santoso"
 class="gd-field-input"
 required
 autofocus>
 </div>

 <div>
 <label for="email" class="gd-field-label">Alamat Email</label>
 <input type="email"
 name="email"
 id="email"
 value="{{ old('email') }}"
 placeholder="nama@email.com"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="phone" class="gd-field-label">Nomor Telepon</label>
 <input type="text"
 name="phone"
 id="phone"
 value="{{ old('phone') }}"
 placeholder="08xxxxxxxxxx"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="password" class="gd-field-label">Kata Sandi</label>
 <input type="password"
 name="password"
 id="password"
 placeholder="Minimal 8 karakter"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="password_confirmation" class="gd-field-label">Konfirmasi Kata Sandi</label>
 <input type="password"
 name="password_confirmation"
 id="password_confirmation"
 placeholder="Ulangi kata sandi"
 class="gd-field-input"
 required>
 </div>
 </div>

 <div style="display:flex; justify-content:flex-end; gap:8px; padding-top:12px; border-top:1px solid var(--gd-line);">
 <a href="{{ route('users.index') }}" class="gd-secondary">Batal</a>
 <button type="submit" class="gd-primary">
 <i class="fa-solid fa-check"></i>
 <span>Simpan Pengguna</span>
 </button>
 </div>
 </form>
 </section>
 </div>
</x-admin-glassy-layout>
