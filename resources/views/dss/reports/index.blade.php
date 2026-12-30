@extends('admin.layouts.app')
@section('title', 'Laporan SPK — ' . $selectedPeriod->name)
@section('page-title', 'Laporan Executive & Snapshot Keputusan')

@section('content')
{{-- Bar Pemilih Periode (Sinkron dengan Ringkasan & Kustom SPK) --}}
@include('dss.partials.period-bar', [
    'targetRoute' => 'dss.reports.index',
    'extraParams' => ['scope' => $scope],
    'showPeriodEditModal' => false,
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">SPK Asuransi / Laporan &bull; {{ $selectedPeriod->name }}</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Laporan Executive &amp; Arsip Keputusan</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Cetak laporan resmi A4, unduh perhitungan Excel (CSV), dan kelola riwayat snapshot keputusan TOPSIS per periode.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('dss.reports.export-csv', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Export CSV ({{ $selectedPeriod->name }})</a>
        <a href="{{ route('dss.reports.print', ['period' => $selectedPeriod->id]) }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs">Cetak Laporan A4 / PDF</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Simpan Snapshot Baru untuk Periode Terpilih --}}
    <section class="admin-card p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-primary mb-1">Simpan Snapshot Periode {{ $selectedPeriod->name }}</h2>
        <p class="text-xs text-on-surface-var mb-4">Bekukan komposisi bobot &amp; hasil peringkat TOPSIS periode ini sebagai arsip resmi manajemen.</p>

        <form action="{{ route('dss.reports.snapshot.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
            <div>
                <label for="title" class="admin-label">Judul Laporan / Periode Evaluasi</label>
                <input type="text" id="title" name="title" class="admin-input" required
                       value="Keputusan Mitra Asuransi — Periode {{ $selectedPeriod->name }}">
            </div>
            <div>
                <label for="notes" class="admin-label">Catatan Keputusan Owner</label>
                <textarea id="notes" name="notes" rows="3" class="admin-input !min-h-[88px]"
                          placeholder="Contoh: Menetapkan Top 3 mitra prioritas periode {{ $selectedPeriod->name }} untuk ditampilkan pada halaman publik showroom."></textarea>
            </div>
            <button type="submit" class="btn-metallic w-full py-3 text-xs">Arsipkan Snapshot Periode {{ $selectedPeriod->name }}</button>
        </form>
    </section>

    {{-- Status Sinkronisasi Web Profile Publik --}}
    <section class="admin-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <h2 class="font-display text-lg font-bold text-primary mb-1">Status Sinkronisasi Web Profile Publik</h2>
            <p class="text-xs text-on-surface-var mb-4">Halaman publik Elegance Motors selalu menampilkan Mitra Resmi dari periode berstatus <strong>Aktif</strong>.</p>

            <div class="space-y-3">
                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="font-mono text-[10px] uppercase text-outline">Periode Aktif Publik Saat Ini</div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-sm font-bold text-primary">{{ $activePeriod ? $activePeriod->name : 'Belum ada periode aktif' }}</span>
                        @if ($activePeriod)
                            <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full">Aktif</span>
                        @else
                            <span class="badge-sold font-mono text-[10px] px-2.5 py-0.5 rounded-full">Tidak Aktif</span>
                        @endif
                    </div>
                    <p class="text-xs text-on-surface-var mt-1">Menampilkan lencana Terdaftar OJK dan indikator layanan purna jual (C1, C2, C4) tanpa membocorkan komisi internal (C3).</p>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="font-mono text-[10px] uppercase text-outline">Endpoint JSON Publik Aman</div>
                    <div class="mt-1">
                        <a href="{{ route('api.dss.partners') }}" target="_blank" class="font-mono text-xs text-metallic-start hover:underline font-bold">
                            GET /api/dss/partners &nearr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Tabel Riwayat Arsip Snapshot --}}
<section class="admin-card overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg font-bold text-primary">Riwayat Arsip Snapshot Keputusan</h2>
            <p class="text-xs text-on-surface-var">Jejak audit pengambilan keputusan pemilihan mitra asuransi showroom per periode.</p>
        </div>
        <div class="flex gap-2 shrink-0">
            <a href="{{ route('dss.reports.index', ['period' => $selectedPeriod->id, 'scope' => 'all']) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $scope === 'all' ? 'btn-metallic' : 'btn-ghost' }}">
                Semua Periode
            </a>
            <a href="{{ route('dss.reports.index', ['period' => $selectedPeriod->id, 'scope' => 'period']) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $scope === 'period' ? 'btn-metallic' : 'btn-ghost' }}">
                Hanya {{ $selectedPeriod->name }}
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[740px]">
            <thead>
                <tr>
                    <th>Tanggal Arsip</th>
                    <th>Periode</th>
                    <th>Judul Evaluasi</th>
                    <th>Rekomendasi #1</th>
                    <th class="text-right">Skor V #1</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="font-mono text-xs text-outline whitespace-nowrap">
                            {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </td>
                        <td class="whitespace-nowrap">
                            @if ($log->period)
                                <span class="font-mono text-[10px] px-2.5 py-1 rounded-full {{ $log->period->isActive() ? 'badge-available' : 'badge-read' }}">
                                    {{ $log->period->name }}
                                </span>
                            @else
                                <span class="font-mono text-[10px] text-outline">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="font-semibold text-primary">{{ $log->title }}</div>
                            @if ($log->notes)
                                <div class="text-xs text-on-surface-var">{{ \Illuminate\Support\Str::limit($log->notes, 90) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold mr-1.5">{{ $log->top_alternative_code }}</span>
                            <span class="font-semibold text-primary">{{ $log->top_alternative_name }}</span>
                        </td>
                        <td class="text-right font-mono text-xs font-bold text-metallic-start">
                            {{ number_format($log->top_preference_score, 3) }}
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('dss.reports.snapshot.show', $log) }}" class="btn-edit">Detail</a>
                                <button type="button"
                                        class="btn-danger"
                                        data-url="{{ route('dss.reports.snapshot.destroy', $log) }}"
                                        data-message='Hapus arsip snapshot "{{ $log->title }}"?'
                                        onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-outline text-sm">
                            Belum ada arsip snapshot keputusan. Simpan snapshot pertama menggunakan form di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="p-4 pagination">{{ $logs->links() }}</div>
    @endif
</section>
@endsection
