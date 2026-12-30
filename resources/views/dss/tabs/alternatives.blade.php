{{-- TAB 4: MITRA ASURANSI (ALTERNATIF PER PERIODE) --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h2 class="font-display font-bold text-lg sm:text-xl text-primary">Data Alternatif Mitra Asuransi — {{ $selectedPeriod->name }}</h2>
        <p class="text-xs sm:text-sm text-on-surface-var mt-0.5">
            Racik daftar perusahaan asuransi khusus periode ini dari <strong class="text-primary">Katalog OJK ({{ $ojkCount }} perusahaan)</strong>, input manual, atau impor CSV.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <form action="{{ route('dss.alternatives.reset-baseline') }}" method="POST"
              onsubmit="return confirm('Pulihkan seluruh alternatif & kriteria periode {{ $selectedPeriod->name }} ke 15 Data Acuan Final OJK? Periode lain tidak akan berubah.');">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
            <button type="submit" class="btn-ghost px-4 py-2 text-xs font-semibold">Reset 15 Data Acuan</button>
        </form>
        <a href="{{ route('dss.alternatives.create', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-5 py-2 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah / Pilih OJK</span>
        </a>
    </div>
</div>

{{-- OJK Hybrid Import CSV Card --}}
<section class="admin-card p-5 sm:p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
        <div>
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                Referensi Resmi OJK &bull; Periode {{ $selectedPeriod->name }}
            </span>
            <h3 class="font-display text-base sm:text-lg font-bold text-primary mt-1.5">Import Data Alternatif dari CSV (Format OJK / Excel)</h3>
            <p class="text-xs text-on-surface-var">Mendukung pemisah koma (<code>,</code>) maupun titik koma (<code>;</code>) dari Excel Indonesia.</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('dss.alternatives.template-csv') }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold">Download Template CSV</a>
            <a href="https://www.ojk.go.id/id/kanal/iknb/data-dan-statistik/direktori/asuransi/Default.aspx"
               target="_blank" rel="noopener noreferrer" class="btn-ghost px-3.5 py-2 text-xs font-semibold">
                Direktori OJK.go.id &nearr;
            </a>
        </div>
    </div>

    <form action="{{ route('dss.alternatives.import-csv') }}" method="POST" enctype="multipart/form-data"
          class="flex flex-col sm:flex-row sm:items-end gap-3 p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
        @csrf
        <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
        <div class="flex-1">
            <label for="csv_file" class="admin-label">Pilih File CSV Data Asuransi OJK</label>
            <input type="file" id="csv_file" name="csv_file" accept=".csv,.txt" required
                   class="admin-input file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-surface-container-highest file:text-primary file:text-xs">
        </div>
        <button type="submit" class="btn-metallic px-5 py-2.5 text-xs shrink-0">Import ke {{ $selectedPeriod->name }}</button>
    </form>
</section>

{{-- Search & Filter Bar --}}
<section class="admin-card p-4 sm:p-5 mb-6">
    <form action="{{ route('dss.custom') }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <input type="hidden" name="period" value="{{ $selectedPeriod->id }}">
        <input type="hidden" name="tab" value="alternatives">
        <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" class="admin-input flex-1"
                   placeholder="Cari kode (A1), nama perusahaan, atau status OJK...">
            <select name="filter" class="admin-input sm:!w-52">
                <option value="">Semua Status</option>
                <option value="ojk" {{ request('filter') === 'ojk' ? 'selected' : '' }}>Terverifikasi OJK</option>
                <option value="official" {{ request('filter') === 'official' ? 'selected' : '' }}>Mitra Resmi Showroom</option>
                <option value="active" {{ request('filter') === 'active' ? 'selected' : '' }}>Aktif di TOPSIS</option>
                <option value="inactive" {{ request('filter') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Filter</button>
                @if (request('search') || request('filter'))
                    <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
                @endif
            </div>
        </div>
        <div class="font-mono text-xs text-outline shrink-0">Total: <strong class="text-primary">{{ $alternatives->count() }}</strong> alternatif</div>
    </form>
</section>

{{-- Tabel Alternatif Periode Terpilih --}}
<section class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[860px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Perusahaan Asuransi &amp; Legalitas OJK</th>
                    @foreach ($criteria as $crit)
                        <th class="text-center" title="{{ $crit->name }}">{{ $crit->code }}</th>
                    @endforeach
                    <th class="text-center">Status TOPSIS</th>
                    <th class="text-center">Mitra Resmi</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alternatives as $alt)
                    <tr class="{{ $alt->is_active ? '' : 'opacity-60' }}">
                        <td class="font-mono text-xs font-bold text-primary">{{ $alt->code }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-primary">{{ $alt->name }}</span>
                                @if ($alt->ojk_verified)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">OJK</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-outline mt-0.5">
                                Sumber: <strong>{{ $alt->data_source ?: 'Manual Owner' }}</strong>
                                @if ($alt->ojk_license_number)
                                    &bull; {{ \Illuminate\Support\Str::limit($alt->ojk_license_number, 55) }}
                                @endif
                            </div>
                        </td>
                        @foreach ($criteria as $crit)
                            @php $sc = $alt->scoreForCriterion($crit->id) ?? 0; @endphp
                            <td class="text-center font-mono text-xs font-bold text-primary">{{ $sc }}</td>
                        @endforeach
                        <td class="text-center">
                            <form action="{{ route('dss.alternatives.toggle-active', $alt) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="{{ $alt->is_active ? 'badge-available' : 'badge-read' }} font-mono text-[10px] px-2.5 py-1 rounded-full cursor-pointer">
                                    {{ $alt->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('dss.alternatives.toggle-partner', $alt) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="font-mono text-[10px] px-3 py-1 rounded-full cursor-pointer transition-colors {{ $alt->is_official_partner ? 'bg-metallic-start text-white font-bold' : 'bg-surface-container-high text-on-surface-var hover:text-primary' }}">
                                    {{ $alt->is_official_partner ? '★ Resmi' : '☆ Kandidat' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn-edit">Edit</a>
                                <button type="button"
                                        class="btn-danger"
                                        data-url="{{ route('dss.alternatives.destroy', $alt) }}"
                                        data-message='Hapus alternatif asuransi "{{ $alt->name }}" dari periode {{ $selectedPeriod->name }}?'
                                        onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $criteria->count() + 5 }}" class="text-center py-10 text-outline text-sm">
                            Belum ada data alternatif asuransi pada periode {{ $selectedPeriod->name }}.
                            <a href="{{ route('dss.alternatives.create', ['period' => $selectedPeriod->id]) }}" class="text-metallic-start font-semibold hover:underline ml-1">
                                Tambah dari Katalog OJK &rarr;
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
