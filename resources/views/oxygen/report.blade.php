@extends('layouts.app')

@push('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        .sidebar { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
        body { background: white !important; }
    }
    .report-table th { background: #f8fafc; }
</style>
@endpush

@section('content')
<div class="no-print" style="margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 700;">Laporan Pemakaian Oksigen</h1>
            <p style="color: var(--text-light); font-size: 0.875rem;">Rekapitulasi permintaan dan distribusi oksigen</p>
        </div>
        <button onclick="window.print()" class="btn btn-primary" style="background: #0f172a;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak Laporan
        </button>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('oxygen.report') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; align-items: end;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Unit / Ruangan</label>
                <input type="text" name="unit" value="{{ request('unit') }}" placeholder="Semua Unit" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Filter</button>
                <a href="{{ route('oxygen.report') }}" class="btn" style="background: #f1f5f9; color: var(--text);">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Header Laporan (Hanya muncul saat print atau cetak) --}}
<div style="display: none; text-align: center; margin-bottom: 2rem;" class="show-on-print">
    <h1 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.5rem;">LAPORAN PEMAKAIAN OKSIGEN</h1>
    <p style="font-size: 1rem;">RSUD Simulasitama</p>
    <p style="font-size: 0.875rem; color: #64748b;">Periode: {{ request('start_date') ?: 'Semua' }} s/d {{ request('end_date') ?: 'Sekarang' }}</p>
    <hr style="margin-top: 1.5rem; border: 1px solid #e2e8f0;">
</div>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 0.75rem; color: var(--text-light); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Total Permintaan</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $summary['total_requests'] }}</div>
    </div>
    <div class="card" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 0.75rem; color: var(--text-light); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Permintaan Selesai</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $summary['approved_requests'] }}</div>
    </div>
    <div class="card" style="padding: 1.5rem; text-align: center; border-left: 4px solid var(--primary);">
        <div style="font-size: 0.75rem; color: var(--text-light); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Volume Diminta</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $summary['total_requested'] }} <span style="font-size: 0.875rem; font-weight: 400;">Kubik</span></div>
    </div>
    <div class="card" style="padding: 1.5rem; text-align: center; border-left: 4px solid var(--success);">
        <div style="font-size: 0.75rem; color: var(--text-light); font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">Volume Disetujui</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $summary['total_received'] }} <span style="font-size: 0.875rem; font-weight: 400;">Kubik</span></div>
    </div>
</div>

<div class="card">
    <table class="report-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                <th style="padding: 1rem; font-size: 0.875rem;">TANGGAL</th>
                <th style="padding: 1rem; font-size: 0.875rem;">PASIEN</th>
                <th style="padding: 1rem; font-size: 0.875rem;">UNIT / RUANGAN</th>
                <th style="padding: 1rem; font-size: 0.875rem; text-align: center;">DIMINTA</th>
                <th style="padding: 1rem; font-size: 0.875rem; text-align: center;">DITERIMA</th>
                <th style="padding: 1rem; font-size: 0.875rem;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $r)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem; font-size: 0.875rem;">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding: 1rem;">
                        <div style="font-weight: 600; font-size: 0.875rem;">{{ $r->patient_name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-light);">{{ $r->no_rawat }}</div>
                    </td>
                    <td style="padding: 1rem; font-size: 0.875rem;">{{ $r->room }}</td>
                    <td style="padding: 1rem; text-align: center; font-weight: 600;">{{ $r->quantity }}</td>
                    <td style="padding: 1rem; text-align: center; font-weight: 700; color: var(--primary);">{{ $r->received_quantity ?: 0 }}</td>
                    <td style="padding: 1rem;">
                        <span style="font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 9999px; background: {{ $r->status === 'Disetujui' ? '#dcfce7; color: #166534;' : ($r->status === 'Ditolak' ? '#fee2e2; color: #991b1b;' : '#fef9c3; color: #854d0e;') }}">
                            {{ $r->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
            @if($reports->isEmpty())
                <tr>
                    <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-light);">Tidak ada data untuk periode ini.</td>
                </tr>
            @endif
        </tbody>
        @if($reports->isNotEmpty())
        <tfoot>
            <tr style="background: #f8fafc; font-weight: 700;">
                <td colspan="3" style="padding: 1rem; text-align: right;">TOTAL:</td>
                <td style="padding: 1rem; text-align: center;">{{ $summary['total_requested'] }}</td>
                <td style="padding: 1rem; text-align: center;">{{ $summary['total_received'] }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

<style>
    @media screen {
        .show-on-print { display: none !important; }
    }
    @media print {
        .show-on-print { display: block !important; }
        tfoot { display: table-footer-group; }
    }
</style>
@endsection
