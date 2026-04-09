@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('users.index') }}" style="color: var(--text-light); text-decoration: none; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali ke Daftar
        </a>
        <h1 style="font-size: 1.5rem; font-weight: 700; margin-top: 1rem;">Tambah User Baru</h1>
        <p style="color: var(--text-light); font-size: 0.875rem;">Berikan akses ke sistem oksigen</p>
    </div>

    <div class="card">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                @error('name') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                    @error('username') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                    @error('email') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                @error('password') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Role / Hak Akses</label>
                <select name="role" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                    <option value="pembuat" {{ old('role') == 'pembuat' ? 'selected' : '' }}>Pembuat Permintaan (Staf)</option>
                    <option value="penerima" {{ old('role') == 'penerima' ? 'selected' : '' }}>Penerima Permintaan (Admin Oksigen)</option>
                    <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Admin (Penuh)</option>
                </select>
                @error('role') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Unit / Ruangan (Opsional)</label>
                <input type="text" name="unit" value="{{ old('unit') }}" placeholder="Contoh: IGD, CVCU, Melati, dll." style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: var(--bg);">
                <p style="color: var(--text-light); font-size: 0.75rem; margin-top: 0.5rem;">Kosongkan jika user bisa akses semua unit (Penerima/Superadmin).</p>
                @error('unit') <p style="color: var(--danger); font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem; font-size: 1rem;">
                Simpan User
            </button>
        </form>
    </div>
</div>
@endsection
