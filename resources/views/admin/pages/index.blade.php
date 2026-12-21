@extends('admin.layouts.app')
@section('title', 'Pages')
@section('page-title', 'Static Pages')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Static Pages</h1>
    </div>
    <a href="{{ route('admin.pages.create') }}" class="btn-metallic px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white flex items-center justify-center gap-2 w-full sm:w-auto">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Add Page
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[580px]">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug (URL)</th>
                    <th>Last Updated</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td class="font-medium text-primary">{{ $page->title }}</td>
                    <td><span class="font-mono text-xs text-on-surface-var">/pages/{{ $page->slug }}</span></td>
                    <td><span class="font-mono text-xs text-outline whitespace-nowrap">{{ $page->updated_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span></td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn-edit">View</a>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn-edit">Edit</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.pages.destroy', $page) }}"
                                data-message='Delete page "{{ $page->title }}"? This action cannot be undone.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-10 text-outline text-sm">
                        No static pages found. Click "Add Page" to create one.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($pages->hasPages())
<div class="mt-5 pagination">
    {{ $pages->links() }}
</div>
@endif
@endsection
