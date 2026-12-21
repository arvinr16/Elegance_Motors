@extends('admin.layouts.app')
@section('title', 'Insurance Partners')
@section('page-title', 'Insurance Partner Candidates (Matrix X)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Insurance DSS / Partners</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Insurance Partner Candidates</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Manage evaluated insurers, select from the <strong class="text-primary">OJK Reference Directory ({{ $ojkCount }} companies)</strong>, or bulk-import via CSV.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <form action="{{ route('dss.alternatives.reset-baseline') }}" method="POST"
              onsubmit="return confirm('Restore all 15 baseline OJK insurance alternatives and 4 criteria?');">
            @csrf
            <button type="submit" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset 15 Baseline Records</button>
        </form>
        <a href="{{ route('dss.alternatives.create') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Add / Pick from OJK</span>
        </a>
    </div>
</div>

<section class="admin-card p-5 sm:p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
        <div>
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-sky-500/15 text-sky-600 dark:text-sky-400 font-bold">
                OJK Reference &bull; General Insurance Directory
            </span>
            <h2 class="font-display text-base sm:text-lg font-bold text-primary mt-1.5">Bulk Import Insurance Candidates via CSV</h2>
            <p class="text-xs text-on-surface-var">Supports both comma (<code>,</code>) and semicolon (<code>;</code>) spreadsheet delimiters.</p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('dss.alternatives.template-csv') }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold">Download CSV Template</a>
            <a href="https://www.ojk.go.id/id/kanal/iknb/data-dan-statistik/direktori/asuransi/Default.aspx"
               target="_blank" rel="noopener noreferrer" class="btn-ghost px-3.5 py-2 text-xs font-semibold">
                OJK.go.id Directory &nearr;
            </a>
        </div>
    </div>

    <form action="{{ route('dss.alternatives.import-csv') }}" method="POST" enctype="multipart/form-data"
          class="flex flex-col sm:flex-row sm:items-end gap-3 p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
        @csrf
        <div class="flex-1">
            <label for="csv_file" class="admin-label">Select Insurance CSV File</label>
            <input type="file" id="csv_file" name="csv_file" accept=".csv,.txt" required
                   class="admin-input file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-surface-container-highest file:text-primary file:text-xs">
        </div>
        <button type="submit" class="btn-metallic px-5 py-2.5 text-xs shrink-0">Import CSV</button>
    </form>
</section>

<section class="admin-card p-4 sm:p-5 mb-6">
    <form action="{{ route('dss.alternatives.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-col sm:flex-row gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" class="admin-input flex-1"
                   placeholder="Search code (A1), company name, or OJK license...">
            <select name="filter" class="admin-input sm:!w-52">
                <option value="">All Statuses</option>
                <option value="ojk" {{ request('filter') === 'ojk' ? 'selected' : '' }}>OJK Verified</option>
                <option value="official" {{ request('filter') === 'official' ? 'selected' : '' }}>Official Showroom Partner</option>
                <option value="active" {{ request('filter') === 'active' ? 'selected' : '' }}>Active in TOPSIS</option>
                <option value="inactive" {{ request('filter') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-metallic px-5 py-2.5 text-xs">Filter</button>
                @if (request('search') || request('filter'))
                    <a href="{{ route('dss.alternatives.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset</a>
                @endif
            </div>
        </div>
        <div class="font-mono text-xs text-outline shrink-0">Total: <strong class="text-primary">{{ $alternatives->count() }}</strong> insurers</div>
    </form>
</section>

<section class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[860px]">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Insurance Company &amp; OJK Standing</th>
                    @foreach ($criteria as $crit)
                        <th class="text-center" title="{{ $crit->display_name }}">{{ $crit->code }}</th>
                    @endforeach
                    <th class="text-center">TOPSIS Status</th>
                    <th class="text-center">Official Partner</th>
                    <th class="text-right">Actions</th>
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
                                Source: <strong>{{ $alt->display_data_source }}</strong>
                                @if ($alt->display_ojk_license)
                                    &bull; {{ \Illuminate\Support\Str::limit($alt->display_ojk_license, 55) }}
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
                                    {{ $alt->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('dss.alternatives.toggle-partner', $alt) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="font-mono text-[10px] px-3 py-1 rounded-full cursor-pointer transition-colors {{ $alt->is_official_partner ? 'bg-metallic-start text-white font-bold' : 'bg-surface-container-high text-on-surface-var hover:text-primary' }}">
                                    {{ $alt->is_official_partner ? '★ Official' : '☆ Candidate' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn-edit">Edit</a>
                                <button type="button"
                                        class="btn-danger"
                                        data-url="{{ route('dss.alternatives.destroy', $alt) }}"
                                        data-message='Delete insurance candidate "{{ $alt->name }}"?'
                                        onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $criteria->count() + 5 }}" class="text-center py-10 text-outline text-sm">
                            No insurance candidates match the current filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
