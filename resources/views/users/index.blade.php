@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 700;">Manajemen User</h1>
            <p style="color: var(--text-light); font-size: 0.875rem;">Kelola hak akses pengguna untuk sistem oksigen</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah User
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">NAMA</th>
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">USERNAME</th>
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">EMAIL</th>
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">ROLE</th>
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">UNIT</th>
                    <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem 0.5rem; font-weight: 600;">{{ $user->name }}</td>
                        <td style="padding: 1rem 0.5rem;"><code>{{ $user->username }}</code></td>
                        <td style="padding: 1rem 0.5rem; font-size: 0.875rem;">{{ $user->email }}</td>
                        <td style="padding: 1rem 0.5rem;">
                            <span class="badge" style="background: {{ $user->role === 'superadmin' ? '#fef3c7; color: #92400e;' : ($user->role === 'penerima' ? '#e0f2fe; color: #075985;' : '#f1f5f9; color: #475569;') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td style="padding: 1rem 0.5rem; font-size: 0.875rem; font-weight: 500;">
                            {{ $user->unit ?: '-' }}
                        </td>
                        <td style="padding: 1rem 0.5rem;">
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: var(--danger); background: transparent; border: none; cursor: pointer; padding: 0.25rem;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
