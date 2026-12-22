@extends('admin.layouts.app')
@section('title', $carType ? 'Edit Segmen Mobil' : 'Tambah Segmen Mobil')
@section('page-title', $carType ? 'Edit Segmen Tipe Mobil' : 'Tambah Segmen Tipe Mobil')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Segmen Tipe Mobil</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $carType ? 'Edit Segmen: ' . $carType->name : 'Tambah Segmen Tipe Mobil Baru' }}
        </h1>
    </div>
    <a href="{{ route('admin.es.car-types.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold self-start sm:self-auto">&larr; Kembali ke Daftar</a>
</div>

<form action="{{ $carType ? route('admin.es.car-types.update', $carType) : route('admin.es.car-types.store') }}" method="POST" class="max-w-3xl">
    @csrf
    @if($carType)
        @method('PUT')
    @endif

    <div class="admin-card p-6 sm:p-8 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="code" class="admin-label">Kode Segmen *</label>
                <input type="text" id="code" name="code" value="{{ old('code', $suggestedCode) }}" required maxlength="10"
                       placeholder="T06" class="admin-input font-mono uppercase">
                <p class="text-[11px] text-outline mt-1">Contoh: T01, T02, T06.</p>
            </div>
            <div class="sm:col-span-2">
                <label for="name" class="admin-label">Nama Segmen Tipe Mobil *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $carType->name ?? '') }}" required maxlength="120"
                       placeholder="Contoh: SUV Listrik (EV) / Hatchback Sport" class="admin-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-end">
            <div class="sm:col-span-2">
                <label for="characteristics" class="admin-label">Karakteristik Singkat *</label>
                <input type="text" id="characteristics" name="characteristics" value="{{ old('characteristics', $carType->characteristics ?? '') }}" required maxlength="255"
                       placeholder="Contoh: Ramah lingkungan, kabin senyap, torsi instan" class="admin-input">
            </div>
            <div>
                <label for="badge_color" class="admin-label">Warna Badge (Hex)</label>
                <div class="flex items-center gap-2.5">
                    <input type="color" id="colorPicker" value="{{ old('badge_color', $carType->badge_color ?? '#e23644') }}"
                           class="w-11 h-10 p-1 rounded-lg bg-surface-container-mid border border-outline-variant cursor-pointer shrink-0">
                    <input type="text" id="badge_color" name="badge_color" value="{{ old('badge_color', $carType->badge_color ?? '#e23644') }}"
                           maxlength="7" placeholder="#e23644" class="admin-input font-mono">
                </div>
            </div>
        </div>

        <div>
            <label for="description" class="admin-label">Deskripsi Lengkap Rekomendasi *</label>
            <textarea id="description" name="description" rows="4" required class="admin-input"
                      placeholder="Jelaskan keunggulan dan kecocokan segmen mobil ini saat tampil di halaman hasil konsultasi...">{{ old('description', $carType->description ?? '') }}</textarea>
        </div>

        <div class="pt-4 border-t border-outline-variant/30 flex flex-col-reverse sm:flex-row justify-end gap-3">
            <a href="{{ route('admin.es.car-types.index') }}" class="btn-ghost px-6 py-3 text-xs font-semibold text-center">Batal</a>
            <button type="submit" class="btn-metallic px-8 py-3 text-xs">
                {{ $carType ? 'Simpan Perubahan' : 'Tambah Segmen Mobil' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var picker = document.getElementById('colorPicker');
        var hex = document.getElementById('badge_color');
        if (!picker || !hex) return;
        picker.addEventListener('input', function () { hex.value = picker.value; });
        hex.addEventListener('input', function () {
            if (/^#[0-9A-Fa-f]{6}$/.test(hex.value)) picker.value = hex.value;
        });
    })();
</script>
@endpush
