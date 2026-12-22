@extends('admin.layouts.app')
@section('title', 'Fakta & Pertanyaan Wizard')
@section('page-title', 'Fakta & Kriteria Pertanyaan Sistem Pakar')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Fakta &amp; Pertanyaan</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Daftar Fakta / Kriteria Wizard Konsultasi</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Setiap fakta yang ditambah atau diubah di sini otomatis muncul sebagai pilihan pada wizard konsultasi pelanggan.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.es.dashboard') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Ringkasan ES</a>
        <a href="{{ route('admin.es.facts.create') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Fakta Baru</span>
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div class="admin-card p-4 sm:p-5 mb-6">
    <form action="{{ route('admin.es.facts.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center gap-3">
        <input type="text" name="q" value="{{ $search }}" class="admin-input flex-1"
               placeholder="Cari kode fakta (F01), label, atau kategori...">
        <select name="step" class="admin-input md:!w-64">
            <option value="">Semua Langkah Wizard</option>
            @foreach($stepLabels as $num => $lbl)
                <option value="{{ $num }}" {{ (string) $stepFilter === (string) $num ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Filter</button>
            @if($search !== '' || $stepFilter)
                <a href="{{ route('admin.es.facts.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[780px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Langkah Wizard</th>
                    <th>Kategori</th>
                    <th>Label Pilihan &amp; Deskripsi</th>
                    <th class="text-center">Urutan</th>
                    <th class="text-center">Dipakai Aturan</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($facts as $fact)
                    <tr>
                        <td class="font-mono text-xs font-bold text-metallic-start whitespace-nowrap">{{ $fact->code }}</td>
                        <td class="whitespace-nowrap">
                            <span class="font-mono text-[11px] px-2.5 py-1 rounded-full bg-surface-container-highest text-primary">
                                Langkah {{ $fact->step_number }}
                            </span>
                        </td>
                        <td class="font-medium text-primary whitespace-nowrap">{{ $fact->category }}</td>
                        <td>
                            <div class="font-semibold text-primary">{{ $fact->label }}</div>
                            @if($fact->description)
                                <div class="text-xs text-outline mt-0.5 line-clamp-2">{{ $fact->description }}</div>
                            @endif
                        </td>
                        <td class="text-center font-mono text-xs text-on-surface-var">{{ $fact->sort_order }}</td>
                        <td class="text-center font-mono text-xs font-bold text-primary">{{ $fact->rules_count }}</td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.es.facts.edit', $fact) }}" class="btn-edit">Edit</a>
                                <button type="button"
                                    class="btn-danger"
                                    data-url="{{ route('admin.es.facts.destroy', $fact) }}"
                                    data-message='Hapus fakta "{{ $fact->code }} — {{ $fact->label }}"?'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-outline text-sm">
                            Belum ada fakta yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
