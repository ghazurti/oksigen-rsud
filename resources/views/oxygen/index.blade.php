@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 style="font-size: 1.5rem; font-weight: 700;">
            Permintaan Oksigen 
            @if(request('tab') == 'igd') - IGD @elseif(request('tab') == 'ranap') - Rawat Inap @endif
        </h1>
        <p style="color: var(--text-light); font-size: 0.875rem;">Pantau status permintaan oksigen pasien secara real-time</p>
    </div>
    @if(auth()->user()->role !== 'penerima')
        <a href="{{ route('oxygen.create') }}" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat Permintaan
        </a>
    @endif
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    @foreach($stocks as $stock)
        <div class="card" style="padding: 1rem; display: flex; align-items: center; gap: 1rem;">
            <div style="background: #f0f9ff; color: var(--primary); padding: 0.75rem; border-radius: 0.75rem;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: var(--text-light); font-weight: 600; text-transform: uppercase;">{{ $stock->name }}</div>
                <div style="font-size: 1.25rem; font-weight: 700;">{{ $stock->quantity }} <span style="font-size: 0.875rem; font-weight: 400; color: var(--text-light);">{{ $stock->unit }}</span></div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">

    @if($requests->isEmpty())
        <div style="text-align: center; padding: 3rem 0; color: var(--text-light);">
            <svg style="margin-bottom: 1rem;" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
            <p>Belum ada permintaan oksigen saat ini.</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="border-top: 2px solid var(--border); text-align: left;">
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">PASIEN</th>
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">UNIT / RUANGAN</th>
                        <th style="padding: 1rem 1rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem; text-align: center;">DIMINTA (KUBIK)</th>
                        @if(auth()->user()->role === 'penerima' || $requests->contains(fn($r) => $r->received_quantity > 0))
                            <th style="padding: 1rem 1rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem; text-align: center;">DITERIMA (KUBIK)</th>
                        @endif
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">STATUS</th>
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem 0.5rem; font-size: 0.875rem;">
                                {{ $req->created_at->format('d/m/Y') }}<br>
                                <span style="color: var(--text-light); font-size: 0.75rem;">{{ $req->created_at->format('H:i') }}</span>
                            </td>
                            <td style="padding: 1rem 0.5rem;">
                                <div style="font-weight: 600;">{{ $req->patient_name }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-light);">{{ $req->no_rawat }}</div>
                            </td>
                            <td style="padding: 1rem 0.5rem; font-size: 0.875rem;">
                                <span style="background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px;">{{ $req->room }}</span>
                                <span style="font-size: 0.65rem; color: var(--text-light); display: block; margin-top: 2px;">{{ $req->source }}</span>
                            </td>
                            <td style="padding: 1rem 1rem; text-align: center; font-weight: 700;">
                                {{ $req->quantity }}
                            </td>
                            @if(auth()->user()->role === 'penerima' || $requests->contains(fn($r) => $r->received_quantity > 0))
                                <td style="padding: 1rem 1rem; text-align: center; font-weight: 700; color: var(--success);">
                                    {{ $req->received_quantity ?? '-' }}
                                </td>
                            @endif
                            <td style="padding: 1rem 0.5rem;">
                                <span class="badge badge-{{ $req->status }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            @php
                                $user = auth()->user();
                                $isPenerima = in_array($user->role, ['penerima', 'superadmin']);
                                // A requester can approve if they are the owner OR they belong to the same unit
                                $isRequester = ($req->user_id === $user->id) || 
                                               ($user->unit && (
                                                   strtoupper($req->room) === strtoupper($user->unit) || 
                                                   str_contains(strtoupper($req->room), strtoupper($user->unit)) ||
                                                   ($user->unit === 'IGD' && $req->source === 'IGD')
                                               ));
                            @endphp

                            @if($isPenerima || ($isRequester && $req->status !== 'delivered'))
                                <td style="padding: 1rem 0.5rem;">
                                    <form action="{{ route('oxygen.updateStatus', $req) }}" method="POST" style="display: flex; flex-direction: column; gap: 0.5rem; min-width: 180px;">
                                        @csrf
                                        @method('PATCH')
                                        <div style="background: #f8fafc; border: 1px solid var(--border); padding: 0.75rem; border-radius: 0.5rem;">
                                            <div style="margin-bottom: 0.5rem;">
                                                <label style="display: block; font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; margin-bottom: 0.25rem;">Jumlah Diterima (Kubik)</label>
                                                <input type="number" name="received_quantity" step="0.01" value="{{ $req->received_quantity ?? $req->quantity }}" style="width: 100%; padding: 0.4rem; border: 1px solid var(--border); border-radius: 4px; font-size: 0.8125rem;">
                                            </div>
                                            
                                            <div style="margin-bottom: 0.5rem;">
                                                <label style="display: block; font-size: 0.7rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; margin-bottom: 0.25rem;">Sumber Stok</label>
                                                <select name="stock_id" style="width: 100%; padding: 0.4rem; border-radius: 4px; border: 1px solid var(--border); font-size: 0.8125rem; background: white;">
                                                    <option value="">-- Pilih Stok --</option>
                                                    @foreach($stocks as $s)
                                                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->quantity }} {{ $s->unit }})</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div style="display: flex; gap: 0.4rem; align-items: center;">
                                                <select name="status" style="padding: 0.4rem; border-radius: 4px; border: 1px solid var(--border); font-size: 0.8125rem; flex: 1; background: white;">
                                                    <option value="pending" {{ $req->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="approved" {{ $req->status == 'approved' ? 'selected' : '' }}>Setuju</option>
                                                    <option value="delivered" selected>Diterima</option>
                                                    <option value="cancelled" {{ $req->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.75rem; font-weight: 700;">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            @else
                                <td style="padding: 1rem 0.5rem; color: var(--text-light); font-size: 0.875rem; font-style: italic;">
                                    {{ $req->status === 'delivered' ? 'Konfirmasi Selesai' : 'Menunggu Petugas' }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
