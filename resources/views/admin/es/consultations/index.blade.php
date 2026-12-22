@extends('admin.layouts.app')
@section('title', 'Riwayat Konsultasi ES')
@section('page-title', 'Riwayat & Audit Konsultasi Sistem Pakar')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Riwayat Konsultasi</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Arsip Konsultasi Pelanggan</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Pantau preferensi calon pembeli dan audit rincian perhitungan Certainty Factor untuk setiap sesi konsultasi.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.es.dashboard') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Ringkasan ES</a>
        <a href="{{ route('es.reset') }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            <span>Uji Konsultasi</span>
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div class="admin-card p-4 sm:p-5 mb-6">
    <form action="{{ route('admin.es.consultations.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center gap-3">
        <input type="text" name="q" value="{{ $search }}" class="admin-input flex-1"
               placeholder="Cari kode sesi (EM-...), nama pelanggan, atau nomor telepon...">
        <select name="car_type" class="admin-input md:!w-56">
            <option value="">Semua Rekomendasi Segmen</option>
            @foreach($carTypes as $type)
                <option value="{{ $type->id }}" {{ (string) $carTypeId === (string) $type->id ? 'selected' : '' }}>
                    {{ $type->code }} — {{ $type->name }}
                </option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Filter</button>
            @if($search !== '' || $carTypeId)
                <a href="{{ route('admin.es.consultations.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[820px]">
            <thead>
                <tr>
                    <th>Kode Sesi</th>
                    <th>Pelanggan</th>
                    <th>Fakta Dipilih</th>
                    <th>Rekomendasi Utama</th>
                    <th class="text-center">Kecocokan</th>
                    <th>Waktu</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $item)
                    <tr>
                        <td class="font-mono text-xs font-bold text-primary whitespace-nowrap">{{ $item->session_code }}</td>
                        <td>
                            <div class="font-medium text-primary">{{ $item->customer_name }}</div>
                            @if($item->customer_phone)
                                <div class="font-mono text-[11px] text-outline">{{ $item->customer_phone }}</div>
                            @endif
                        </td>
                        <td class="max-w-xs">
                            <div class="flex flex-wrap gap-1">
                                @foreach($item->answers as $ans)
                                    @if($ans->fact)
                                        <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-var">
                                            {{ $ans->fact->code }}: {{ $ans->fact->label }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                        <td class="font-semibold text-primary whitespace-nowrap">{{ $item->topCarType?->name ?? '—' }}</td>
                        <td class="text-center whitespace-nowrap">
                            <span class="badge-available font-mono text-[11px] px-2.5 py-0.5 rounded-full font-bold">
                                {{ number_format($item->top_cf_percentage, 1) }}%
                            </span>
                        </td>
                        <td class="font-mono text-xs text-outline whitespace-nowrap">
                            {{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.es.consultations.show', $item) }}" class="btn-edit">Audit CF</a>
                                <button type="button"
                                    class="btn-danger"
                                    data-url="{{ route('admin.es.consultations.destroy', $item) }}"
                                    data-message='Hapus riwayat konsultasi "{{ $item->session_code }}"?'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-outline text-sm">
                            Belum ada riwayat konsultasi yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($consultations->hasPages())
    <div class="mt-5 pagination">
        {{ $consultations->links() }}
    </div>
@endif
@endsection
