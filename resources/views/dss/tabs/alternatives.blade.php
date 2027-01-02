{{-- TAB 4: PENILAIAN ASURANSI (NILAI DATA PER PERUSAHAAN KHUSUS PERIODE INI) --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h2 class="font-display font-bold text-lg sm:text-xl text-primary">Penilaian Asuransi (Nilai Data Kriteria) — {{ $selectedPeriod->name }}</h2>
        <p class="text-xs sm:text-sm text-on-surface-var mt-0.5">
            Atur nilai skor (1–5) per kriteria khusus periode ini, tetapkan Mitra Resmi, atau tambah penilaian manual.
            Untuk memilih perusahaan cepat dengan nilai template otomatis, gunakan halaman <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="text-metallic-start font-semibold hover:underline">Master Asuransi</a>.
        </p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-4 py-2 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">domain</span>
            <span>Pilih dari Master</span>
        </a>
        <a href="{{ route('dss.alternatives.create', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2 text-xs font-semibold inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Manual</span>
        </a>
        <form action="{{ route('dss.alternatives.reset-baseline') }}" method="POST"
              onsubmit="return confirm('Pulihkan seluruh alternatif & kriteria periode {{ $selectedPeriod->name }} ke 15 Data Acuan Final OJK? Periode lain tidak akan berubah.');">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
            <button type="submit" class="btn-ghost px-3.5 py-2 text-xs font-semibold">Reset 15 Acuan</button>
        </form>
    </div>
</div>

{{-- Search & Filter Bar --}}
<section class="admin-card p-4 sm:p-5 mb-5">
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
        <div class="font-mono text-xs text-outline shrink-0">Total: <strong class="text-primary">{{ $alternatives->count() }}</strong> perusahaan</div>
    </form>
</section>

{{-- Form Simpan Cepat Nilai Skor Langsung di Tabel --}}
<form id="bulkScoresForm" action="{{ route('dss.alternatives.bulk-scores') }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
</form>

{{-- Tabel Matriks Penilaian Asuransi Periode Terpilih --}}
<section class="admin-card overflow-hidden mb-6">
    <div class="p-4 sm:p-5 border-b border-outline-variant/30 bg-surface-container-mid/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="font-display text-base font-bold text-primary">Matriks Nilai Data Kriteria (Skala 1–5)</h3>
            <p class="text-xs text-on-surface-var">
                Ubah skor langsung di kolom kriteria lalu klik <strong>Simpan Semua Nilai</strong>. Perubahan hanya berlaku untuk periode <strong>{{ $selectedPeriod->name }}</strong> (tidak menimpa Master Asuransi).
            </p>
        </div>
        @if ($alternatives->isNotEmpty() && $criteria->isNotEmpty())
            <button type="submit"
                    form="bulkScoresForm"
                    id="saveMatrixScoresBtn"
                    class="btn-metallic px-4 py-2 text-xs inline-flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-[16px]">save</span>
                <span>Simpan Semua Nilai</span>
            </button>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[900px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Perusahaan Asuransi</th>
                    @foreach ($criteria as $crit)
                        <th class="text-center" title="{{ $crit->name }}">
                            <div>{{ $crit->code }}</div>
                            <div class="text-[9px] font-normal text-outline normal-case">{{ \Illuminate\Support\Str::limit($crit->name, 16) }}</div>
                        </th>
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
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-semibold text-primary">{{ $alt->name }}</span>
                                @if ($alt->ojk_verified)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">OJK</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-outline mt-0.5">
                                Sumber: <strong>{{ $alt->data_source ?: 'Manual Owner' }}</strong>
                            </div>
                        </td>
                        @foreach ($criteria as $crit)
                            @php $sc = $alt->scoreForCriterion($crit->id) ?? 3; @endphp
                            <td class="text-center">
                                <select form="bulkScoresForm"
                                        name="scores[{{ $alt->id }}][{{ $crit->id }}]"
                                        aria-label="Skor {{ $crit->code }} untuk {{ $alt->name }}"
                                        class="score-inline-select admin-input !w-16 !px-2 !py-1.5 text-center font-mono text-xs font-bold mx-auto">
                                    @for ($v = 5; $v >= 1; $v--)
                                        <option value="{{ $v }}" {{ $sc === $v ? 'selected' : '' }}>{{ $v }}</option>
                                    @endfor
                                </select>
                            </td>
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
                                <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn-edit">Edit Detail</a>
                                <button type="button"
                                        class="btn-danger"
                                        data-url="{{ route('dss.alternatives.destroy', $alt) }}"
                                        data-message='Hapus "{{ $alt->name }}" dari penilaian periode {{ $selectedPeriod->name }}? (Data induk di Master Asuransi tetap tersimpan.)'
                                        onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $criteria->count() + 5 }}" class="text-center py-10 text-outline text-sm">
                            Belum ada perusahaan asuransi pada periode {{ $selectedPeriod->name }}.
                            <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="text-metallic-start font-semibold hover:underline ml-1">
                                Pilih cepat dari Master Asuransi &rarr;
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
