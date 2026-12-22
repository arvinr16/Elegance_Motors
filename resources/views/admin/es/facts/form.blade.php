@extends('admin.layouts.app')
@section('title', $fact ? 'Edit Fakta' : 'Tambah Fakta')
@section('page-title', $fact ? 'Edit Fakta Wizard' : 'Tambah Fakta Wizard Baru')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Fakta &amp; Pertanyaan</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            {{ $fact ? 'Edit Fakta: ' . $fact->code . ' — ' . $fact->label : 'Tambah Fakta / Pilihan Pertanyaan Baru' }}
        </h1>
    </div>
    <a href="{{ route('admin.es.facts.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold self-start sm:self-auto">&larr; Kembali ke Daftar</a>
</div>

<form action="{{ $fact ? route('admin.es.facts.update', $fact) : route('admin.es.facts.store') }}" method="POST" class="max-w-3xl">
    @csrf
    @if($fact)
        @method('PUT')
    @endif

    <div class="admin-card p-6 sm:p-8 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="code" class="admin-label">Kode Fakta *</label>
                <input type="text" id="code" name="code" value="{{ old('code', $suggestedCode) }}" required maxlength="10"
                       placeholder="F11" class="admin-input font-mono uppercase">
                <p class="text-[11px] text-outline mt-1">Contoh: F01, F11, F12.</p>
            </div>
            <div>
                <label for="step_number" class="admin-label">Langkah Wizard *</label>
                <select id="step_number" name="step_number" required class="admin-input">
                    @foreach($stepLabels as $num => $lbl)
                        <option value="{{ $num }}" {{ (int) old('step_number', $fact->step_number ?? 3) === $num ? 'selected' : '' }}>
                            {{ $lbl }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="admin-label">Urutan Tampil *</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $suggestedOrder) }}" required min="1" max="999" class="admin-input font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="category" class="admin-label">Kategori Fakta *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $fact->category ?? 'Tujuan') }}" required maxlength="60"
                       placeholder="Budget / Penumpang / Tujuan / Prioritas" class="admin-input">
            </div>
            <div class="sm:col-span-2">
                <label for="label" class="admin-label">Label Pilihan yang Dilihat Pelanggan *</label>
                <input type="text" id="label" name="label" value="{{ old('label', $fact->label ?? '') }}" required maxlength="150"
                       placeholder="Contoh: Fitur Keselamatan Aktif (ADAS) / Mobil Koleksi" class="admin-input">
            </div>
        </div>

        <div>
            <label for="description" class="admin-label">Deskripsi Penjelasan (Opsional)</label>
            <textarea id="description" name="description" rows="3" class="admin-input"
                      placeholder="Keterangan singkat yang muncul di bawah label pilihan pada wizard konsultasi...">{{ old('description', $fact->description ?? '') }}</textarea>
        </div>

        <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30 text-xs text-on-surface-var">
            <strong class="text-primary">Catatan:</strong> Setelah menambahkan fakta baru, jangan lupa menghubungkannya pada minimal satu aturan di menu <strong class="text-primary">Aturan &amp; CF Pakar</strong> agar fakta tersebut ikut berkontribusi dalam perhitungan rekomendasi.
        </div>

        <div class="pt-4 border-t border-outline-variant/30 flex flex-col-reverse sm:flex-row justify-end gap-3">
            <a href="{{ route('admin.es.facts.index') }}" class="btn-ghost px-6 py-3 text-xs font-semibold text-center">Batal</a>
            <button type="submit" class="btn-metallic px-8 py-3 text-xs">
                {{ $fact ? 'Simpan Perubahan' : 'Simpan Fakta' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var stepSel = document.getElementById('step_number');
        var catInput = document.getElementById('category');
        var isCreate = {{ $fact ? 'false' : 'true' }};
        var defaultCats = { '1': 'Budget', '2': 'Penumpang', '3': 'Tujuan', '4': 'Prioritas' };
        if (stepSel && catInput && isCreate) {
            stepSel.addEventListener('change', function () {
                if (defaultCats[stepSel.value]) {
                    catInput.value = defaultCats[stepSel.value];
                }
            });
        }
    })();
</script>
@endpush
