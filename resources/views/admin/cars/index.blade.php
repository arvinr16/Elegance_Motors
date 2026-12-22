@extends('admin.layouts.app')
@section('title', 'Cars')
@section('page-title', 'Daftar Mobil')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Katalog</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Daftar Mobil</h1>
    </div>
    <a href="{{ route('admin.cars.create') }}" class="btn-metallic px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white flex items-center justify-center gap-2 w-full sm:w-auto">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Tambah Mobil
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[700px]">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Mobil</th>
                    <th>Brand</th>
                    <th>Kategori ES</th>
                    <th>Tahun</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cars as $car)
                <tr>
                    <td>
                        <img src="{{ $car->primary_image_url }}" alt="{{ $car->name }}" loading="lazy" decoding="async" class="w-14 h-10 rounded-md object-cover border border-outline-variant/40">
                    </td>
                    <td class="font-medium text-primary">{{ $car->name }}</td>
                    <td>
                        <span class="font-mono text-xs text-on-surface-var">{{ $car->brand->name }}</span>
                    </td>
                    <td>
                        @if($car->carType)
                        <span class="inline-flex items-center gap-1 font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-metallic-start/10 text-metallic-start border border-metallic-start/20 whitespace-nowrap">
                            {{ $car->carType->code }} • {{ $car->carType->name }}
                        </span>
                        @else
                        <span class="font-mono text-xs text-outline">—</span>
                        @endif
                    </td>
                    <td><span class="font-mono text-xs">{{ $car->year }}</span></td>
                    <td class="whitespace-nowrap"><span class="font-mono text-xs">{{ $car->price_formatted }}</span></td>
                    <td>
                        <span class="badge-{{ $car->status }} text-[10px] font-mono px-2.5 py-0.5 rounded-full">
                            {{ $car->status_label }}
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn-edit">Edit</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.cars.destroy', $car) }}"
                                data-message='Hapus mobil "{{ $car->name }}"? Tindakan ini tidak dapat dibatalkan.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-10 text-outline text-sm">
                        Belum ada data mobil. Klik "Tambah Mobil" untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($cars->hasPages())
<div class="mt-5 pagination">
    {{ $cars->links() }}
</div>
@endif

@endsection
