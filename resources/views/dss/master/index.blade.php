@extends('admin.layouts.app')
@section('title', 'Master Asuransi — ' . $selectedPeriod->name)
@section('page-title', 'Master Asuransi (Bank Data Perusahaan)')

@section('content')
{{-- Bar Pemilih Periode Target --}}
@include('dss.partials.period-bar', [
    'targetRoute' => 'dss.master.index',
    'extraParams' => array_filter(['search' => $search, 'status' => $statusFilter !== 'all' ? $statusFilter : null]),
])

{{-- Header Master Asuransi --}}
<section class="admin-card p-5 sm:p-6 mb-6 border-l-4 border-l-metallic-start">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="max-w-3xl">
            <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-widest text-metallic-start mb-1.5">
                <span>Master Data Perusahaan</span>
                <span>&bull;</span>
                <span>Target Periode: {{ $selectedPeriod->name }}</span>
            </div>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
                Master Asuransi (Template Nilai Siap Pakai)
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-var mt-1.5 leading-relaxed">
                Daftar induk perusahaan asuransi yang sudah dilengkapi nilai standar kriteria di balik layar.
                Cukup klik <strong class="text-primary">+ Pilih</strong> atau centang beberapa perusahaan sekaligus untuk memasukkannya ke periode <strong class="text-primary">{{ $selectedPeriod->name }}</strong> — nilai langsung terinput otomatis dan langsung ter-ranking di <strong class="text-primary">Ringkasan SPK</strong>.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 shrink-0">
            <button type="button" onclick="openCreateMasterModal()" class="btn-metallic px-4 py-2.5 text-xs inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">add_business</span>
                <span>Tambah Master</span>
            </button>
            <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">fact_check</span>
                <span>Penilaian Asuransi</span>
            </a>
            <a href="{{ route('dss.dashboard', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">analytics</span>
                <span>Ringkasan SPK</span>
            </a>
        </div>
    </div>
</section>

{{-- KPI Ringkas Master Asuransi --}}
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="admin-card p-4 sm:p-5 flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-metallic-start/12 text-metallic-start flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">domain</span>
        </div>
        <div>
            <div class="font-mono text-[10px] uppercase text-outline">Total Master Asuransi</div>
            <div class="font-display text-2xl font-bold text-primary">{{ $totalMaster }} <span class="text-xs font-normal text-outline">Perusahaan</span></div>
        </div>
    </div>

    <div class="admin-card p-4 sm:p-5 flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/12 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">check_circle</span>
        </div>
        <div>
            <div class="font-mono text-[10px] uppercase text-outline">Sudah di {{ $selectedPeriod->name }}</div>
            <div class="font-display text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $selectedInPeriodCount }} <span class="text-xs font-normal text-outline">Terpilih</span></div>
        </div>
    </div>

    <div class="admin-card p-4 sm:p-5 flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-sky-500/12 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">playlist_add</span>
        </div>
        <div>
            <div class="font-mono text-[10px] uppercase text-outline">Tersedia untuk Dipilih</div>
            <div class="font-display text-2xl font-bold text-primary">{{ $availableCount }} <span class="text-xs font-normal text-outline">Kandidat</span></div>
        </div>
    </div>
</section>

{{-- Panel Sumber Resmi OJK & Import File Excel (.xlsx / .csv) dengan Tahap Preview --}}
<section class="admin-card p-5 sm:p-6 mb-6 border-l-4 border-l-sky-500">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                    Sumber Terpercaya &bull; Direktori IKNB OJK
                </span>
                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-outline">
                    Mendukung Excel (.xlsx) &amp; CSV
                </span>
            </div>
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">
                Import Data Perusahaan Asuransi dari Portal Resmi OJK (Excel / CSV)
            </h2>
            <p class="text-xs text-on-surface-var mt-0.5 leading-relaxed">
                Unduh direktori perusahaan asuransi umum resmi dari situs <strong class="text-primary">OJK.go.id</strong> atau pakai template kami, lalu unggah file Excel (<code>.xlsx</code>) / <code>.csv</code> untuk melihat <strong>Preview Data</strong> terlebih dahulu sebelum disimpan ke Master Asuransi.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="https://www.ojk.go.id/id/kanal/iknb/data-dan-statistik/direktori/asuransi/Default.aspx"
               target="_blank"
               rel="noopener noreferrer"
               class="px-3.5 py-2 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 bg-sky-500/15 border border-sky-500/40 text-sky-700 dark:text-sky-300 hover:bg-sky-500/25 transition-colors whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                <span>Buka Direktori OJK.go.id</span>
            </a>
            <a href="{{ route('dss.master.template-xlsx') }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold inline-flex items-center gap-1.5 whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">table_view</span>
                <span>Template Excel (.xlsx)</span>
            </a>
            <a href="{{ route('dss.master.template-csv') }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold inline-flex items-center gap-1.5 whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Template CSV</span>
            </a>
        </div>
    </div>

    <form action="{{ route('dss.master.import-preview') }}" method="POST" enctype="multipart/form-data"
          class="flex flex-col sm:flex-row sm:items-end gap-3 p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
        @csrf
        <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
        <div class="flex-1">
            <label for="excel_file" class="admin-label">Unggah File Excel (.xlsx) / CSV Direktori OJK</label>
            <input type="file"
                   id="excel_file"
                   name="excel_file"
                   accept=".xlsx,.csv,.txt"
                   required
                   class="admin-input file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-surface-container-highest file:text-primary file:text-xs">
        </div>
        <button type="submit" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center justify-center gap-1.5 shrink-0">
            <span class="material-symbols-outlined text-[17px]">preview</span>
            <span>Baca &amp; Preview Data</span>
        </button>
    </form>
</section>

{{-- Panel Preview Hasil Bacaan Excel / CSV OJK (Tahap 2: Verifikasi & Konfirmasi Import) --}}
@if (!empty($importPreview) && !empty($importPreview['rows']))
    <section id="ojkImportPreviewSection" class="scroll-mt-20 admin-card overflow-hidden mb-6 border-2 border-sky-500/50 ring-1 ring-sky-500/20">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30 bg-sky-500/[0.06] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full bg-sky-500 text-white font-bold">
                        Tahap Preview Import
                    </span>
                    <span class="font-mono text-xs text-primary font-bold">{{ $importPreview['filename'] }}</span>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-outline">
                        Header Baris #{{ $importPreview['header_row_number'] ?? 1 }}
                    </span>
                </div>
                <h2 class="font-display text-lg font-bold text-primary">
                    Verifikasi {{ $importPreview['total_rows'] }} Perusahaan Terbaca Sebelum Disimpan ke Master Asuransi
                </h2>
                <p class="text-xs text-on-surface-var mt-0.5">
                    Centang perusahaan yang ingin dimasukkan. Data <strong>Baru</strong> akan ditambahkan, sedangkan data <strong>Perbarui</strong> akan menyinkronkan profil OJK tanpa menduplikasi data lama.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="badge-available font-mono text-[11px] px-3 py-1 rounded-full font-bold">
                    Baru: {{ $importPreview['new_count'] }}
                </span>
                <span class="font-mono text-[11px] px-3 py-1 rounded-full bg-sky-500/15 text-sky-600 dark:text-sky-400 border border-sky-500/30 font-bold">
                    Perbarui: {{ $importPreview['update_count'] }}
                </span>
                <form action="{{ route('dss.master.import-cancel') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                    <button type="submit" class="btn-ghost px-3.5 py-1.5 text-xs font-semibold">Batal Preview</button>
                </form>
            </div>
        </div>

        <form action="{{ route('dss.master.import-confirm') }}" method="POST">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">

            <div class="p-4 sm:px-6 border-b border-outline-variant/25 bg-surface-container-mid/40 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-4">
                    <label class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-primary cursor-pointer select-none">
                        <input type="checkbox" id="previewSelectAll" checked class="rounded text-metallic-start w-4 h-4">
                        <span>Pilih Semua ({{ $importPreview['total_rows'] }})</span>
                    </label>

                    <label class="inline-flex items-center gap-2 text-xs text-primary cursor-pointer select-none">
                        <input type="checkbox" name="also_add_to_period" value="1" class="rounded text-metallic-start w-4 h-4">
                        <span>Langsung masukkan juga ke periode <strong>{{ $selectedPeriod->name }}</strong></span>
                    </label>
                </div>

                <div class="flex items-center gap-2.5">
                    <span id="previewCountBadge" class="badge-available font-mono text-xs px-3 py-1 rounded-full font-bold">
                        {{ $importPreview['total_rows'] }} terpilih
                    </span>
                    <button type="submit" id="previewConfirmBtn" class="btn-metallic px-5 py-2 text-xs inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">check_circle</span>
                        <span id="previewConfirmText">Konfirmasi &amp; Import ({{ $importPreview['total_rows'] }})</span>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto max-h-[430px] overflow-y-auto">
                <table class="admin-table w-full min-w-[860px]">
                    <thead class="sticky top-0 z-10 bg-surface-container-low">
                        <tr>
                            <th class="w-10 text-center">Pilih</th>
                            <th>Status</th>
                            <th>Nama Merek &amp; Badan Usaha (PT)</th>
                            <th>Legalitas OJK &amp; Kontak</th>
                            <th class="text-center">C1</th>
                            <th class="text-center">C2</th>
                            <th class="text-center">C3</th>
                            <th class="text-center">C4</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($importPreview['rows'] as $row)
                            @php $rIdx = $row['row_index']; @endphp
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox"
                                           name="selected_rows[]"
                                           value="{{ $rIdx }}"
                                           checked
                                           class="preview-row-check rounded text-metallic-start w-4 h-4 cursor-pointer">
                                </td>
                                <td class="whitespace-nowrap">
                                    @if ($row['status'] === 'new')
                                        <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full font-bold">Baru</span>
                                    @else
                                        <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-600 dark:text-sky-400 border border-sky-500/30 font-bold">Perbarui</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="font-semibold text-primary">{{ $row['brand_name'] }}</div>
                                    <div class="text-[11px] text-on-surface-var">{{ $row['company_name'] }}</div>
                                </td>
                                <td>
                                    <div class="text-xs text-primary">{{ \Illuminate\Support\Str::limit($row['ojk_status'], 48) }}</div>
                                    @if (!empty($row['contact_info']))
                                        <div class="text-[11px] text-outline">{{ \Illuminate\Support\Str::limit($row['contact_info'], 48) }}</div>
                                    @endif
                                </td>
                                @foreach (['c1', 'c2', 'c3', 'c4'] as $codeKey)
                                    <td class="text-center">
                                        <select name="row_scores[{{ $rIdx }}][{{ $codeKey }}]"
                                                class="admin-input !w-14 !px-1.5 !py-1 text-center font-mono text-xs font-bold mx-auto">
                                            @for ($s = 5; $s >= 1; $s--)
                                                <option value="{{ $s }}" {{ (int) $row[$codeKey] === $s ? 'selected' : '' }}>{{ $s }}</option>
                                            @endfor
                                        </select>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </section>
@endif

{{-- Filter & Pencarian --}}
<section class="admin-card p-4 sm:p-5 mb-5">
    <form action="{{ route('dss.master.index') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <input type="hidden" name="period" value="{{ $selectedPeriod->id }}">

        <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
            <input type="text" name="search" value="{{ $search }}" class="admin-input flex-1"
                   placeholder="Cari nama perusahaan asuransi (misal: Astra, Adira, BCA, Sompo, Tokio Marine)...">
            <select name="status" class="admin-input sm:!w-52">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua ({{ $totalMaster }})</option>
                <option value="available" {{ $statusFilter === 'available' ? 'selected' : '' }}>Belum Dipilih ({{ $availableCount }})</option>
                <option value="selected" {{ $statusFilter === 'selected' ? 'selected' : '' }}>Sudah di Periode ({{ $selectedInPeriodCount }})</option>
                <option value="ojk" {{ $statusFilter === 'ojk' ? 'selected' : '' }}>Terverifikasi OJK</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Cari</button>
                @if ($search !== '' || $statusFilter !== 'all')
                    <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
                @endif
            </div>
        </div>
    </form>
</section>

{{-- Form Multi-Select Bulk Attach + Daftar Bersih Nama Perusahaan Asuransi --}}
<form id="bulkAttachForm" action="{{ route('dss.master.bulk-attach') }}" method="POST">
    @csrf
    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
</form>

<section class="admin-card overflow-hidden">
    {{-- Toolbar Pilih Banyak Sekaligus --}}
    <div class="p-4 sm:p-5 border-b border-outline-variant/30 bg-surface-container-mid/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-medium text-primary cursor-pointer select-none">
            <input type="checkbox" id="selectAllMaster" class="rounded text-metallic-start w-4 h-4">
            <span>Pilih semua perusahaan yang belum masuk periode <strong>{{ $selectedPeriod->name }}</strong></span>
        </label>

        <div class="flex items-center gap-2.5">
            <span id="bulkCountBadge" class="font-mono text-xs px-3 py-1 rounded-full bg-surface-container-high text-outline font-bold">
                0 dipilih
            </span>
            <button type="submit"
                    form="bulkAttachForm"
                    id="bulkSubmitBtn"
                    disabled
                    class="btn-metallic px-4 py-2 text-xs inline-flex items-center gap-1.5 opacity-45 cursor-not-allowed transition-opacity">
                <span class="material-symbols-outlined text-[16px]">playlist_add_check</span>
                <span id="bulkSubmitText">Masukkan ke {{ $selectedPeriod->name }}</span>
            </button>
        </div>
    </div>

    {{-- Daftar Nama Perusahaan Asuransi (Tampilan Bersih tanpa Tabel Skor Ramai) --}}
    @if ($masters->isEmpty())
        <div class="p-10 text-center text-outline text-sm">
            Tidak ada data perusahaan di Master Asuransi yang sesuai dengan pencarian/filter.
        </div>
    @else
        <div class="divide-y divide-outline-variant/25">
            @foreach ($masters as $master)
                @php
                    $inPeriod = (bool) $master->getAttribute('in_period');
                    $linkedAlt = $master->getAttribute('period_alternative');
                @endphp
                <div class="p-4 sm:px-5 sm:py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 transition-colors {{ $inPeriod ? 'bg-emerald-500/[0.035]' : 'hover:bg-surface-container-mid/40' }}">
                    {{-- Kiri: Checkbox + Nama Perusahaan --}}
                    <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                        <div class="pt-0.5 sm:pt-0 shrink-0">
                            @if ($inPeriod)
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-emerald-500/20 text-emerald-600 dark:text-emerald-400" title="Sudah masuk periode {{ $selectedPeriod->name }}">
                                    <span class="material-symbols-outlined text-[15px]">check</span>
                                </span>
                            @else
                                <input type="checkbox"
                                       form="bulkAttachForm"
                                       name="master_ids[]"
                                       value="{{ $master->id }}"
                                       class="master-check rounded text-metallic-start w-4 h-4 cursor-pointer">
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-display font-bold text-sm sm:text-base text-primary">
                                    {{ $master->brand_name }}
                                </span>

                                @if ($master->ojk_verified)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                                        OJK
                                    </span>
                                @endif

                                @if ($inPeriod)
                                    <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full font-bold">
                                        ✓ Masuk Periode ({{ $linkedAlt->code }})
                                    </span>
                                @else
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded-full bg-surface-container-high text-outline">
                                        Template Nilai Siap
                                    </span>
                                @endif
                            </div>

                            <div class="text-xs text-on-surface-var mt-0.5 truncate">
                                {{ $master->company_name }}
                                @if ($master->category)
                                    <span class="text-outline">&bull; {{ $master->category }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Kanan: Aksi 1-Klik Pilih/Lepas + Kelola Data Induk Master --}}
                    <div class="flex items-center justify-end gap-2 shrink-0 pl-8 md:pl-0">
                        @if (!$inPeriod)
                            <form action="{{ route('dss.master.attach', $master) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                                <button type="submit"
                                        class="btn-metallic px-3.5 py-1.5 text-xs inline-flex items-center gap-1 cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">add</span>
                                    <span>Pilih</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('dss.alternatives.edit', $linkedAlt) }}"
                               class="btn-edit"
                               title="Sesuaikan nilai khusus periode {{ $selectedPeriod->name }}">
                                Atur Nilai
                            </a>
                            <button type="button"
                                    class="px-3 py-1.5 rounded-md text-xs font-semibold border border-amber-500/40 bg-amber-500/10 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20 transition-colors cursor-pointer"
                                    data-url="{{ route('dss.master.detach', ['masterInsurance' => $master->id, 'period_id' => $selectedPeriod->id]) }}"
                                    data-message='Lepaskan "{{ $master->brand_name }}" dari periode {{ $selectedPeriod->name }}? Data induknya tetap tersimpan aman di Master Asuransi.'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Lepas
                            </button>
                        @endif

                        {{-- Pemisah & Tombol Edit / Hapus Data Induk Master --}}
                        <div class="pl-2 ml-0.5 border-l border-outline-variant/30 flex items-center gap-1">
                            <button type="button"
                                    onclick="openEditMasterModal(this)"
                                    title="Edit data induk & nilai template Master"
                                    data-url="{{ route('dss.master.update', $master) }}"
                                    data-brand="{{ $master->brand_name }}"
                                    data-company="{{ $master->company_name }}"
                                    data-ojk-status="{{ $master->ojk_status }}"
                                    data-ojk-verified="{{ $master->ojk_verified ? '1' : '0' }}"
                                    data-category="{{ $master->category }}"
                                    data-contact="{{ $master->contact_info ?? '' }}"
                                    data-website="{{ $master->website ?? '' }}"
                                    data-description="{{ $master->description ?? '' }}"
                                    data-c1="{{ $master->suggested_c1 ?? 3 }}"
                                    data-c2="{{ $master->suggested_c2 ?? 3 }}"
                                    data-c3="{{ $master->suggested_c3 ?? 3 }}"
                                    data-c4="{{ $master->suggested_c4 ?? 3 }}"
                                    class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] block">edit</span>
                            </button>

                            <button type="button"
                                    title="Hapus permanen dari Master Asuransi"
                                    data-url="{{ route('dss.master.destroy', $master) }}"
                                    data-message='Hapus "{{ $master->brand_name }}" secara permanen dari data induk Master Asuransi? (Data histori periode yang sudah ada tetap aman.)'
                                    onclick="confirmDelete(this.dataset.url, this.dataset.message)"
                                    class="p-1.5 rounded-lg text-outline hover:text-red-500 hover:bg-red-500/10 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] block">delete_outline</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- Modal Periode --}}
@include('dss.partials.period-modals', ['periodRedirectTo' => 'dashboard'])

{{-- Modal Tambah & Edit Data Induk Master Asuransi --}}
@push('modals')
<div id="createMasterModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-4">
    <div class="admin-card p-5 sm:p-6 max-w-xl w-full max-h-[calc(100vh-2rem)] overflow-y-auto animate-fade-in">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-metallic-start font-bold">Master Asuransi &bull; Data Induk</span>
                <h3 class="font-display font-bold text-lg sm:text-xl text-primary mt-0.5">Tambah Perusahaan ke Master Asuransi</h3>
                <p class="text-xs text-on-surface-var mt-0.5">Nilai template yang diatur di sini otomatis dipakai setiap kali perusahaan ini dipilih ke periode SPK.</p>
            </div>
            <button type="button" onclick="closeCreateMasterModal()" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high shrink-0">
                <span class="material-symbols-outlined text-[20px] block">close</span>
            </button>
        </div>

        <form action="{{ route('dss.master.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="m_brand_name" class="admin-label">Nama Merek / Asuransi <span class="text-metallic-start">*</span></label>
                    <input type="text" id="m_brand_name" name="brand_name" maxlength="120" required placeholder="Contoh: BCA Insurance" class="admin-input">
                </div>
                <div>
                    <label for="m_company_name" class="admin-label">Nama Badan Usaha (PT) <span class="text-metallic-start">*</span></label>
                    <input type="text" id="m_company_name" name="company_name" maxlength="180" required placeholder="Contoh: PT Asuransi Umum BCA" class="admin-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="m_ojk_status" class="admin-label">Status Legalitas OJK</label>
                    <input type="text" id="m_ojk_status" name="ojk_status" maxlength="140" value="Terdaftar & Diawasi OJK — Asuransi Umum" class="admin-input">
                </div>
                <div>
                    <label for="m_contact_info" class="admin-label">Kontak / Call Center</label>
                    <input type="text" id="m_contact_info" name="contact_info" maxlength="150" placeholder="Call center / email PIC" class="admin-input">
                </div>
            </div>

            <div>
                <label for="m_description" class="admin-label">Deskripsi Profil Singkat</label>
                <textarea id="m_description" name="description" rows="2" class="admin-input !min-h-[68px]" placeholder="Ringkasan layanan purna jual & keunggulan klaim..."></textarea>
            </div>

            <div class="p-3.5 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                <div class="font-mono text-[10px] uppercase tracking-wider text-outline font-bold mb-2.5">Nilai Template Standar (Skor 1–5)</div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label for="m_c1" class="admin-label !text-[10px]">C1 Klaim</label>
                        <select id="m_c1" name="suggested_c1" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}" {{ $s === 4 ? 'selected' : '' }}>Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="m_c2" class="admin-label !text-[10px]">C2 Persetujuan</label>
                        <select id="m_c2" name="suggested_c2" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}" {{ $s === 4 ? 'selected' : '' }}>Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="m_c3" class="admin-label !text-[10px]">C3 Komisi</label>
                        <select id="m_c3" name="suggested_c3" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}" {{ $s === 3 ? 'selected' : '' }}>Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="m_c4" class="admin-label !text-[10px]">C4 Bengkel</label>
                        <select id="m_c4" name="suggested_c4" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}" {{ $s === 4 ? 'selected' : '' }}>Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="flex items-center gap-2.5 text-xs text-primary cursor-pointer">
                    <input type="checkbox" name="ojk_verified" value="1" checked class="rounded text-metallic-start">
                    <span>Terverifikasi &amp; Diawasi OJK</span>
                </label>
                <label class="flex items-center gap-2.5 text-xs text-primary cursor-pointer">
                    <input type="checkbox" name="also_add_to_period" value="1" checked class="rounded text-metallic-start">
                    <span>Langsung pilih &amp; masukkan ke periode <strong>{{ $selectedPeriod->name }}</strong></span>
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-outline-variant/30">
                <button type="button" onclick="closeCreateMasterModal()" class="btn-ghost px-5 py-2.5 text-xs font-semibold">Batal</button>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan ke Master</button>
            </div>
        </form>
    </div>
</div>

<div id="editMasterModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-4">
    <div class="admin-card p-5 sm:p-6 max-w-xl w-full max-h-[calc(100vh-2rem)] overflow-y-auto animate-fade-in">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-metallic-start font-bold">Master Asuransi &bull; Edit Data Induk</span>
                <h3 class="font-display font-bold text-lg sm:text-xl text-primary mt-0.5">Ubah Profil &amp; Nilai Template Master</h3>
                <p class="text-xs text-on-surface-var mt-0.5">Perubahan data induk hanya berlaku untuk pemilihan baru berikutnya dan tidak mengubah histori periode lama.</p>
            </div>
            <button type="button" onclick="closeEditMasterModal()" class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high shrink-0">
                <span class="material-symbols-outlined text-[20px] block">close</span>
            </button>
        </div>

        <form id="editMasterForm" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="em_brand_name" class="admin-label">Nama Merek / Asuransi <span class="text-metallic-start">*</span></label>
                    <input type="text" id="em_brand_name" name="brand_name" maxlength="120" required class="admin-input">
                </div>
                <div>
                    <label for="em_company_name" class="admin-label">Nama Badan Usaha (PT) <span class="text-metallic-start">*</span></label>
                    <input type="text" id="em_company_name" name="company_name" maxlength="180" required class="admin-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="em_ojk_status" class="admin-label">Status Legalitas OJK</label>
                    <input type="text" id="em_ojk_status" name="ojk_status" maxlength="140" class="admin-input">
                </div>
                <div>
                    <label for="em_contact_info" class="admin-label">Kontak / Call Center</label>
                    <input type="text" id="em_contact_info" name="contact_info" maxlength="150" class="admin-input">
                </div>
            </div>

            <div>
                <label for="em_description" class="admin-label">Deskripsi Profil Singkat</label>
                <textarea id="em_description" name="description" rows="2" class="admin-input !min-h-[68px]"></textarea>
            </div>

            <div class="p-3.5 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                <div class="font-mono text-[10px] uppercase tracking-wider text-outline font-bold mb-2.5">Nilai Template Standar (Skor 1–5)</div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label for="em_c1" class="admin-label !text-[10px]">C1 Klaim</label>
                        <select id="em_c1" name="suggested_c1" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}">Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="em_c2" class="admin-label !text-[10px]">C2 Persetujuan</label>
                        <select id="em_c2" name="suggested_c2" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}">Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="em_c3" class="admin-label !text-[10px]">C3 Komisi</label>
                        <select id="em_c3" name="suggested_c3" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}">Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="em_c4" class="admin-label !text-[10px]">C4 Bengkel</label>
                        <select id="em_c4" name="suggested_c4" class="admin-input font-mono" required>
                            @for ($s = 5; $s >= 1; $s--)
                                <option value="{{ $s }}">Skor {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            <label class="flex items-center gap-2.5 text-xs text-primary cursor-pointer">
                <input type="checkbox" id="em_ojk_verified" name="ojk_verified" value="1" class="rounded text-metallic-start">
                <span>Terverifikasi &amp; Diawasi OJK</span>
            </label>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 pt-3 border-t border-outline-variant/30">
                <button type="button" onclick="closeEditMasterModal()" class="btn-ghost px-5 py-2.5 text-xs font-semibold">Batal</button>
                <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan Perubahan Master</button>
            </div>
        </form>
    </div>
</div>
@endpush
@endsection

@push('scripts')
<script>
    (function () {
        var selectAll = document.getElementById('selectAllMaster');
        var checkboxes = document.querySelectorAll('.master-check');
        var countBadge = document.getElementById('bulkCountBadge');
        var submitBtn = document.getElementById('bulkSubmitBtn');
        var submitText = document.getElementById('bulkSubmitText');
        var periodLabel = @json($selectedPeriod->name);

        function updateBulkUI() {
            var checkedCount = 0;
            checkboxes.forEach(function (cb) { if (cb.checked) checkedCount++; });
            if (countBadge) {
                countBadge.textContent = checkedCount + ' dipilih';
                countBadge.className = (checkedCount > 0 ? 'badge-available' : 'bg-surface-container-high text-outline') + ' font-mono text-xs px-3 py-1 rounded-full font-bold';
            }
            if (submitBtn) {
                submitBtn.disabled = checkedCount === 0;
                submitBtn.classList.toggle('opacity-45', checkedCount === 0);
                submitBtn.classList.toggle('cursor-not-allowed', checkedCount === 0);
            }
            if (submitText) {
                submitText.textContent = checkedCount > 0
                    ? ('Masukkan ' + checkedCount + ' ke ' + periodLabel)
                    : ('Masukkan ke ' + periodLabel);
            }
            if (selectAll && checkboxes.length > 0) {
                selectAll.checked = checkedCount === checkboxes.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
            }
        }

        if (selectAll) {
            if (checkboxes.length === 0) {
                selectAll.disabled = true;
            }
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(function (cb) { cb.checked = selectAll.checked; });
                updateBulkUI();
            });
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', updateBulkUI);
        });
        updateBulkUI();

        // Auto-fokus scroll halus ke panel Preview Import setelah klik "Baca & Preview Data"
        var previewSection = document.getElementById('ojkImportPreviewSection');
        var shouldScrollPreview = @json((bool) session('scroll_to_preview')) || window.location.hash === '#ojkImportPreviewSection';
        if (previewSection && shouldScrollPreview) {
            requestAnimationFrame(function () {
                previewSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        // Preview Import OJK Multi-Select Counter
        var previewSelectAll = document.getElementById('previewSelectAll');
        var previewChecks = document.querySelectorAll('.preview-row-check');
        var previewCountBadge = document.getElementById('previewCountBadge');
        var previewConfirmBtn = document.getElementById('previewConfirmBtn');
        var previewConfirmText = document.getElementById('previewConfirmText');

        function updatePreviewUI() {
            if (!previewChecks.length) return;
            var cnt = 0;
            previewChecks.forEach(function (cb) { if (cb.checked) cnt++; });
            if (previewCountBadge) {
                previewCountBadge.textContent = cnt + ' terpilih';
                previewCountBadge.className = (cnt > 0 ? 'badge-available' : 'badge-sold') + ' font-mono text-xs px-3 py-1 rounded-full font-bold';
            }
            if (previewConfirmBtn) {
                previewConfirmBtn.disabled = cnt === 0;
                previewConfirmBtn.classList.toggle('opacity-45', cnt === 0);
                previewConfirmBtn.classList.toggle('cursor-not-allowed', cnt === 0);
            }
            if (previewConfirmText) {
                previewConfirmText.textContent = 'Konfirmasi & Import (' + cnt + ')';
            }
            if (previewSelectAll) {
                previewSelectAll.checked = cnt === previewChecks.length;
                previewSelectAll.indeterminate = cnt > 0 && cnt < previewChecks.length;
            }
        }

        if (previewSelectAll && previewChecks.length) {
            previewSelectAll.addEventListener('change', function () {
                previewChecks.forEach(function (cb) { cb.checked = previewSelectAll.checked; });
                updatePreviewUI();
            });
            previewChecks.forEach(function (cb) { cb.addEventListener('change', updatePreviewUI); });
            updatePreviewUI();
        }

        // Modal Master Asuransi
        var createMasterModal = document.getElementById('createMasterModal');
        var editMasterModal = document.getElementById('editMasterModal');

        function syncMasterBodyLock() {
            var open = (createMasterModal && !createMasterModal.classList.contains('hidden'))
                || (editMasterModal && !editMasterModal.classList.contains('hidden'));
            if (open) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        window.openCreateMasterModal = function () {
            if (!createMasterModal) return;
            createMasterModal.classList.remove('hidden');
            createMasterModal.classList.add('flex');
            syncMasterBodyLock();
        };

        window.closeCreateMasterModal = function () {
            if (!createMasterModal) return;
            createMasterModal.classList.add('hidden');
            createMasterModal.classList.remove('flex');
            syncMasterBodyLock();
        };

        window.openEditMasterModal = function (btn) {
            if (!editMasterModal || !btn) return;
            var form = document.getElementById('editMasterForm');
            if (form) form.action = btn.dataset.url || '';

            var setVal = function (id, val) {
                var el = document.getElementById(id);
                if (el) el.value = val;
            };
            setVal('em_brand_name', btn.dataset.brand || '');
            setVal('em_company_name', btn.dataset.company || '');
            setVal('em_ojk_status', btn.dataset.ojkStatus || '');
            setVal('em_contact_info', btn.dataset.contact || '');
            setVal('em_description', btn.dataset.description || '');
            setVal('em_c1', btn.dataset.c1 || '3');
            setVal('em_c2', btn.dataset.c2 || '3');
            setVal('em_c3', btn.dataset.c3 || '3');
            setVal('em_c4', btn.dataset.c4 || '3');

            var verified = document.getElementById('em_ojk_verified');
            if (verified) verified.checked = btn.dataset.ojkVerified === '1';

            editMasterModal.classList.remove('hidden');
            editMasterModal.classList.add('flex');
            syncMasterBodyLock();
        };

        window.closeEditMasterModal = function () {
            if (!editMasterModal) return;
            editMasterModal.classList.add('hidden');
            editMasterModal.classList.remove('flex');
            syncMasterBodyLock();
        };

        if (createMasterModal) {
            createMasterModal.addEventListener('click', function (e) {
                if (e.target === createMasterModal) window.closeCreateMasterModal();
            });
        }
        if (editMasterModal) {
            editMasterModal.addEventListener('click', function (e) {
                if (e.target === editMasterModal) window.closeEditMasterModal();
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.closeCreateMasterModal();
                window.closeEditMasterModal();
            }
        });
    })();
</script>
@endpush
