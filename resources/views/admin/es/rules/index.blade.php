@extends('admin.layouts.app')
@section('title', 'Aturan & CF Pakar')
@section('page-title', 'Basis Aturan & Bobot CF Pakar')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Aturan &amp; CF Pakar</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Basis Aturan Inferensi (IF &rarr; THEN)</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Atur kombinasi fakta premis (IF), target tipe mobil (THEN), bobot keyakinan pakar (<span class="font-mono">CF Pakar 0.10–1.00</span>), dan status aktif secara real-time.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.es.dashboard') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Ringkasan ES</a>
        <a href="{{ route('admin.es.rules.create') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Aturan Baru</span>
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div class="admin-card p-4 sm:p-5 mb-6">
    <form action="{{ route('admin.es.rules.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center gap-3">
        <input type="text" name="q" value="{{ $search }}" class="admin-input flex-1"
               placeholder="Cari kode aturan (R1) atau deskripsi...">
        <select name="car_type" class="admin-input md:!w-52">
            <option value="">Semua Segmen Mobil</option>
            @foreach($carTypes as $type)
                <option value="{{ $type->id }}" {{ (string) $carTypeId === (string) $type->id ? 'selected' : '' }}>
                    {{ $type->code }} — {{ $type->name }}
                </option>
            @endforeach
        </select>
        <select name="status" class="admin-input md:!w-40">
            <option value="">Semua Status</option>
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Filter</button>
            @if($search !== '' || $carTypeId || $status)
                <a href="{{ route('admin.es.rules.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[860px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Premis Fakta (IF ... AND ...)</th>
                    <th>Kesimpulan (THEN)</th>
                    <th class="text-center">CF Pakar</th>
                    <th class="text-center">Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rules as $rule)
                    <tr class="{{ $rule->is_active ? '' : 'opacity-60' }}">
                        <td class="font-mono text-xs font-bold text-primary whitespace-nowrap">{{ $rule->code }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1.5 mb-1">
                                @foreach($rule->facts->sortBy('step_number') as $fact)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-highest text-primary border border-outline-variant/40">
                                        <strong class="text-metallic-start">{{ $fact->code }}</strong>: {{ $fact->label }}
                                    </span>
                                @endforeach
                            </div>
                            @if($rule->description)
                                <div class="text-[11px] text-outline line-clamp-1">{{ $rule->description }}</div>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            @if($rule->carType)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $rule->carType->badge_color ?? '#e23644' }}"></span>
                                    {{ $rule->carType->name }}
                                </span>
                            @else
                                <span class="text-outline text-xs">—</span>
                            @endif
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-metallic-start/10 text-metallic-start border border-metallic-start/20">
                                {{ number_format($rule->cf_pakar, 2) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.es.rules.toggle-active', $rule) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="{{ $rule->is_active ? 'badge-available' : 'badge-read' }} font-mono text-[10px] px-2.5 py-1 rounded-full cursor-pointer">
                                    {{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.es.rules.edit', $rule) }}" class="btn-edit">Edit</a>
                                <button type="button"
                                    class="btn-danger"
                                    data-url="{{ route('admin.es.rules.destroy', $rule) }}"
                                    data-message='Hapus aturan "{{ $rule->code }}" dari basis pengetahuan?'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-outline text-sm">
                            Belum ada aturan yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
