@extends('admin.layouts.app')
@section('title', 'DSS Reports')
@section('page-title', 'Executive Reports & Decision Snapshots')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Insurance DSS / Reports</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Executive Reports &amp; Decision Archive</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Print official A4 reports, export full TOPSIS spreadsheets (CSV), and manage archived decision snapshots.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('dss.reports.export-csv') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Export Excel (CSV)</a>
        <a href="{{ route('dss.reports.print') }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs">Print A4 / PDF Report</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <section class="admin-card p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-primary mb-1">Archive New Decision Snapshot</h2>
        <p class="text-xs text-on-surface-var mb-4">Record the current weight configuration and TOPSIS ranking for management audit history.</p>

        <form action="{{ route('dss.reports.snapshot.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="title" class="admin-label">Report Title / Evaluation Period</label>
                <input type="text" id="title" name="title" class="admin-input" required
                       value="Insurance Partner Decision - {{ now()->timezone('Asia/Jakarta')->format('d F Y') }}">
            </div>
            <div>
                <label for="notes" class="admin-label">Management Notes</label>
                <textarea id="notes" name="notes" rows="3" class="admin-input !min-h-[88px]"
                          placeholder="e.g. Approved Top 3 priority insurers for display on the public showroom website."></textarea>
            </div>
            <button type="submit" class="btn-metallic w-full py-3 text-xs">Archive Current Snapshot</button>
        </form>
    </section>

    <section class="admin-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <h2 class="font-display text-lg font-bold text-primary mb-1">Public Website Sync Status</h2>
            <p class="text-xs text-on-surface-var mb-4">Insurers marked as <strong>Official Partners</strong> are automatically featured on Elegance Motors public pages.</p>

            <div class="space-y-3">
                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="font-mono text-[10px] uppercase text-outline">Automatic Public Placement</div>
                    <div class="text-sm font-semibold text-primary mt-1">Home &amp; Vehicle Detail Pages</div>
                    <p class="text-xs text-on-surface-var mt-1">Displays OJK verification badges and client-facing service highlights (C1, C2, C4) while excluding internal commission data (C3).</p>
                </div>

                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="font-mono text-[10px] uppercase text-outline">Public JSON Endpoint</div>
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

<section class="admin-card overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-outline-variant/30">
        <h2 class="font-display text-lg font-bold text-primary">Archived Decision Snapshots</h2>
        <p class="text-xs text-on-surface-var">Audit log of management insurance partnership evaluations.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[680px]">
            <thead>
                <tr>
                    <th>Archived At</th>
                    <th>Evaluation Title</th>
                    <th>#1 Recommendation</th>
                    <th class="text-right">#1 Score V</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="font-mono text-xs text-outline whitespace-nowrap">
                            {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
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
                                <a href="{{ route('dss.reports.snapshot.show', $log) }}" class="btn-edit">View</a>
                                <button type="button"
                                        class="btn-danger"
                                        data-url="{{ route('dss.reports.snapshot.destroy', $log) }}"
                                        data-message='Delete archived snapshot "{{ $log->title }}"?'
                                        onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-outline text-sm">
                            No decision snapshots archived yet. Use the form above to record your first snapshot.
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
