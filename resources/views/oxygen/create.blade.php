@extends('layouts.app')

@push('styles')
<style>
    .patient-item {
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }
    .patient-item:hover {
        border-color: var(--primary);
        background: #f0f9ff;
    }
    .patient-item.selected {
        border-color: var(--primary);
        background: #e0f2fe;
        box-shadow: 0 0 0 2px var(--primary);
    }
    .patient-list {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
        padding-right: 0.5rem;
    }
    .patient-list::-webkit-scrollbar {
        width: 4px;
    }
    .patient-list::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 4px;
    }
    .section-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin: 1.5rem 0 0.75rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>
@endpush

@section('content')
<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem; align-items: start;">
    <!-- Left Column: Patient List -->
    <div>
        <div style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700;">Pilih Pasien</h2>
            @if(auth()->user()->unit && !in_array(auth()->user()->role, ['penerima', 'superadmin']))
                <p style="color: var(--primary); font-size: 0.875rem; font-weight: 600;">Unit: {{ auth()->user()->unit }}</p>
            @else
                <p style="color: var(--text-light); font-size: 0.875rem;">Klik pada nama pasien untuk mengisi form</p>
            @endif
        </div>

        <div style="margin-bottom: 1rem;">
            <input type="text" id="patient_search" placeholder="Cari nama pasien..." style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: white; font-size: 0.875rem;">
        </div>

        <div class="patient-list" id="patient_list">
            @php
                $igdPatients = $patients->where('source', 'IGD');
                $ranapPatients = $patients->where('source', 'Ranap');
            @endphp

            @if($igdPatients->isNotEmpty())
                <div class="section-title">
                    <span style="width: 8px; height: 8px; background: var(--danger); border-radius: 50%;"></span>
                    IGD ({{ $igdPatients->count() }})
                </div>
                @foreach($igdPatients as $p)
                    <div class="patient-item" 
                         onclick="selectPatient(this)" 
                         data-no-rawat="{{ $p->no_rawat }}" 
                         data-name="{{ $p->nm_pasien }}" 
                         data-room="{{ $p->room_name }}" 
                         data-source="{{ $p->source }}">
                        <div style="font-weight: 600; font-size: 0.9375rem; margin-bottom: 0.25rem;">{{ $p->nm_pasien }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-light);">{{ $p->no_rawat }}</div>
                        <div style="font-size: 0.8125rem; color: var(--primary); font-weight: 500; margin-top: 0.25rem;">{{ $p->room_name }}</div>
                    </div>
                @endforeach
            @endif

            @if($ranapPatients->isNotEmpty())
                <div class="section-title">
                    <span style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%;"></span>
                    Rawat Inap ({{ $ranapPatients->count() }})
                </div>
                @foreach($ranapPatients as $p)
                    <div class="patient-item" 
                         onclick="selectPatient(this)" 
                         data-no-rawat="{{ $p->no_rawat }}" 
                         data-name="{{ $p->nm_pasien }}" 
                         data-room="{{ $p->room_name }}" 
                         data-source="{{ $p->source }}">
                        <div style="font-weight: 600; font-size: 0.9375rem; margin-bottom: 0.25rem;">{{ $p->nm_pasien }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-light);">{{ $p->no_rawat }}</div>
                        <div style="font-size: 0.8125rem; color: var(--primary); font-weight: 500; margin-top: 0.25rem;">{{ $p->room_name }}</div>
                    </div>
                @endforeach
            @endif

            @if($patients->isEmpty())
                <div style="text-align: center; padding: 2rem; color: var(--text-light); font-size: 0.875rem;">
                    Data pasien aktif tidak ditemukan.
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Form -->
    <div>
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 700;">Buat Permintaan Oksigen</h1>
            <p style="color: var(--text-light); font-size: 0.875rem;">Lengkapi detail permintaan untuk pasien terpilih</p>
        </div>

        <div class="card" id="form_container" style="opacity: 0.5; pointer-events: none; transition: all 0.3s;">
            <form action="{{ route('oxygen.store') }}" method="POST">
                @csrf

                <input type="hidden" name="source" id="source" required>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">No. Rawat</label>
                        <input type="text" name="no_rawat" id="no_rawat" readonly style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: #f8fafc; cursor: not-allowed;" required>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Nama Pasien</label>
                        <input type="text" name="patient_name" id="patient_name" readonly style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: #f8fafc; cursor: not-allowed;" required>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Unit / Kamar / Bangsal</label>
                    <input type="text" name="room" id="room" readonly style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: #f8fafc; cursor: not-allowed;" required>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Jumlah Oksigen</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="number" name="quantity" id="quantity_input" min="1" value="1" style="flex: 1; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); font-size: 1rem;" required>
                        <select name="selected_unit" id="unit_selector" style="width: 140px; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); background: white;">
                            <option value="Kubik">Kubik</option>
                            <option value="Tabung Besar" selected>Tabung Besar</option>
                            <option value="Tabung Kecil">Tabung Kecil</option>
                            <option value="Liter">Liter</option>
                        </select>
                    </div>
                    <div id="conversion_helper" style="margin-top: 0.5rem; font-size: 0.8125rem; color: var(--primary); font-weight: 500;">
                        Setara dengan: <span id="total_kubik">6</span> Kubik (1 Tabung = 6 Kubik)
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">Catatan Khusus (Opsional)</label>
                    <textarea name="notes" rows="4" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); font-family: inherit; font-size: 1rem;" placeholder="Contoh: Tabung kecil untuk transport..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1.25rem; font-size: 1rem; font-weight: 700;">
                    Kirim Permintaan
                </button>
            </form>
        </div>

        <div id="no_selection_msg" style="text-align: center; padding: 5rem 2rem; color: var(--text-light); border: 2px dashed var(--border); border-radius: 1rem; margin-top: 1rem;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem; opacity: 0.5;"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
            <p>Silakan pilih pasien di sebelah kiri untuk mengisi formulir permintaan.</p>
        </div>
    </div>
</div>

<script>
    function selectPatient(element) {
        // Update UI
        document.querySelectorAll('.patient-item').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');

        // Enable form
        document.getElementById('form_container').style.opacity = '1';
        document.getElementById('form_container').style.pointerEvents = 'auto';
        document.getElementById('no_selection_msg').style.display = 'none';

        // Fill form
        document.getElementById('no_rawat').value = element.dataset.noRawat;
        document.getElementById('patient_name').value = element.dataset.name;
        document.getElementById('room').value = element.dataset.room;
        document.getElementById('source').value = element.dataset.source;
    }

    // Search function
    document.getElementById('patient_search').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.patient-item').forEach(el => {
            const name = el.dataset.name.toLowerCase();
            const noRawat = el.dataset.noRawat.toLowerCase();
            if (name.includes(term) || noRawat.includes(term)) {
                el.style.display = 'block';
            } else {
                el.style.display = 'none';
            }
        });
    });

    // Conversion helper logic
    const qtyInput = document.getElementById('quantity_input');
    const unitSelector = document.getElementById('unit_selector');
    const totalKubikSpan = document.getElementById('total_kubik');
    const helperMsg = document.getElementById('conversion_helper');

    function updateConversion() {
        const qty = parseFloat(qtyInput.value) || 0;
        const unit = unitSelector.value;
        let total = qty;

        if (unit === 'Tabung Besar') {
            total = qty * 6;
            helperMsg.style.display = 'block';
            helperMsg.innerHTML = `Setara dengan: <span id="total_kubik">${total}</span> Kubik (1 Tabung Besar = 6 Kubik)`;
        } else if (unit === 'Tabung Kecil') {
            total = qty * 1;
            helperMsg.style.display = 'block';
            helperMsg.innerHTML = `Setara dengan: <span id="total_kubik">${total}</span> Kubik (1 Tabung Kecil = 1 Kubik)`;
        } else {
            helperMsg.style.display = 'none';
        }
    }

    qtyInput.addEventListener('input', updateConversion);
    unitSelector.addEventListener('change', updateConversion);
</script>
@endsection
