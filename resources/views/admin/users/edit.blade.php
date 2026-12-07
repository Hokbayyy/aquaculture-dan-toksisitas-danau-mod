<x-admin-glassy-layout title="Edit Pengguna" active-dock="users">
 <div class="gd-enter">
 <header class="gd-view-head">
 <div>
 <h1>Edit Pengguna</h1>
 <p>Perbarui data akun, kontak, atau kata sandi untuk <strong>{{ $user->name }}</strong>.</p>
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
 <h2>Detail Akun Pengguna</h2>
 <p>Kosongkan kolom kata sandi jika tidak ingin mengubah kata sandi pengguna.</p>
 </div>
 <span class="gd-unit">ID #{{ $user->id }}</span>
 </header>

 <form method="POST" action="{{ route('users.update', $user->id) }}" style="display:grid; gap:16px;">
 @csrf
 @method('PUT')

 <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px;">
 <div style="grid-column: 1 / -1;">
 <label for="name" class="gd-field-label">Nama Lengkap</label>
 <input type="text"
 name="name"
 id="name"
 value="{{ old('name', $user->name) }}"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="email" class="gd-field-label">Alamat Email</label>
 <input type="email"
 name="email"
 id="email"
 value="{{ old('email', $user->email) }}"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="phone" class="gd-field-label">Nomor Telepon</label>
 <input type="text"
 name="phone"
 id="phone"
 value="{{ old('phone', $user->phone) }}"
 class="gd-field-input"
 required>
 </div>

 <div>
 <label for="password" class="gd-field-label">Kata Sandi Baru <span style="opacity:.65; font-weight:600;">(Opsional)</span></label>
 <input type="password"
 name="password"
 id="password"
 placeholder="Biarkan kosong jika tetap"
 class="gd-field-input">
 </div>

 <div>
 <label for="password_confirmation" class="gd-field-label">Konfirmasi Kata Sandi Baru</label>
 <input type="password"
 name="password_confirmation"
 id="password_confirmation"
 placeholder="Ulangi kata sandi baru"
 class="gd-field-input">
 </div>
 </div>

 <div style="display:flex; justify-content:flex-end; gap:8px; padding-top:12px; border-top:1px solid var(--gd-line);">
 <a href="{{ route('users.index') }}" class="gd-secondary">Batal</a>
 <button type="submit" class="gd-primary">
 <i class="fa-solid fa-check"></i>
 <span>Simpan Perubahan</span>
 </button>
 </div>
 </form>
 </section>
 </div>
</x-admin-glassy-layout>
