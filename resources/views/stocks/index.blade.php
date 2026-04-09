@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 style="font-size: 1.5rem; font-weight: 700;">Manajemen Stok Oksigen</h1>
        <p style="color: var(--text-light); font-size: 0.875rem;">Kelola ketersediaan kubik dan liter oksigen</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
    <!-- Stock List Table -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1.5rem;">Daftar Stok Saat Ini</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">NAMA BARANG</th>
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">JUMLAH</th>
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">SATUAN</th>
                        <th style="padding: 1rem 0.5rem; color: var(--text-light); font-weight: 600; font-size: 0.875rem;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem 0.5rem; font-weight: 600;">{{ $stock->name }}</td>
                            <td style="padding: 1rem 0.5rem;">
                                <form action="{{ route('stocks.update', $stock) }}" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $stock->quantity }}" step="0.01" style="width: 80px; padding: 0.4rem; border: 1px solid var(--border); border-radius: 0.25rem;">
                                    <button type="submit" class="btn btn-primary" style="padding: 0.4rem; font-size: 0.75rem;">Simpan</button>
                                </form>
                            </td>
                            <td style="padding: 1rem 0.5rem; font-size: 0.875rem; color: var(--text-light);">{{ $stock->unit }}</td>
                            <td style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-light);">
                                Terakhir update:<br>{{ $stock->updated_at->diffForHumans() }}
                            </td>
                        </tr>
                    @endforeach
                    @if($stocks->isEmpty())
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-light);">Belum ada data stok.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create New Stock Item -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1.5rem;">Tambah Jenis Stok</h2>
        <form action="{{ route('stocks.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Nama Barang</label>
                <input type="text" name="name" placeholder="Contoh: Tabung Besar" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Jumlah Awal</label>
                <input type="number" name="quantity" value="0" step="0.01" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Satuan</label>
                <select name="unit" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
                    <option value="Kubik">Kubik</option>
                    <option value="Liter">Liter</option>
                    <option value="Unit">Unit</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Tambah Barang</button>
        </form>
    </div>
</div>
@endsection
