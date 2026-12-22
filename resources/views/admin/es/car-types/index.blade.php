@extends('admin.layouts.app')
@section('title', 'Segmen Tipe Mobil')
@section('page-title', 'Segmen Tipe Mobil (Hipotesis Sistem Pakar)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Segmen Tipe Mobil</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Daftar Segmen &amp; Hipotesis Tipe Mobil</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Segmen ini menjadi target kesimpulan (THEN) pada aturan Certainty Factor sekaligus pengelompokan unit mobil di showroom.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.es.dashboard') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Ringkasan ES</a>
        <a href="{{ route('admin.es.car-types.create') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Segmen Mobil</span>
        </a>
    </div>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[780px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Segmen &amp; Karakteristik</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aturan CF</th>
                    <th class="text-center">Stok Unit</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($carTypes as $type)
                    <tr>
                        <td class="whitespace-nowrap">
                            <span class="inline-flex items-center gap-2 font-mono text-xs font-bold text-primary">
                                <span class="w-3 h-3 rounded-full border border-white/20 shrink-0" style="background-color: {{ $type->badge_color ?? '#e23644' }}"></span>
                                {{ $type->code }}
                            </span>
                        </td>
                        <td>
                            <div class="font-semibold text-primary">{{ $type->name }}</div>
                            <div class="text-xs text-metallic-start mt-0.5">{{ $type->characteristics }}</div>
                        </td>
                        <td class="max-w-xs">
                            <p class="text-xs text-on-surface-var line-clamp-2">{{ $type->description }}</p>
                        </td>
                        <td class="text-center font-mono text-xs font-bold text-primary">{{ $type->rules_count }}</td>
                        <td class="text-center">
                            <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full">
                                {{ $type->available_cars_count }} tersedia ({{ $type->cars_count }} total)
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.es.car-types.edit', $type) }}" class="btn-edit">Edit</a>
                                <button type="button"
                                    class="btn-danger"
                                    data-url="{{ route('admin.es.car-types.destroy', $type) }}"
                                    data-message='Hapus segmen mobil "{{ $type->name }}" ({{ $type->code }})? Pastikan tidak ada aturan CF yang masih memakai segmen ini.'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-outline text-sm">
                            Belum ada segmen tipe mobil. Klik "Tambah Segmen Mobil" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
