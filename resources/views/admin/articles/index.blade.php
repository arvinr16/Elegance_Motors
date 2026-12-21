@extends('admin.layouts.app')
@section('title', 'Articles')
@section('page-title', 'Editorial Articles')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Articles</h1>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn-metallic px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white flex items-center justify-center gap-2 w-full sm:w-auto">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Add Article
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[640px]">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Published</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td>
                        <img src="{{ Storage::url($article->image) }}" alt="{{ $article->display_title }}" class="w-14 h-10 rounded-md object-cover border border-outline-variant/40">
                    </td>
                    <td class="max-w-[260px] truncate font-medium text-primary">{{ $article->display_title }}</td>
                    <td><span class="font-mono text-xs text-on-surface-var whitespace-nowrap">{{ $article->category->name }}</span></td>
                    <td><span class="font-mono text-xs text-outline whitespace-nowrap">{{ $article->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span></td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn-edit">Edit</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.articles.destroy', $article) }}"
                                data-message='Delete article "{{ $article->display_title }}"? This action cannot be undone.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-outline text-sm">
                        No articles published yet. Click "Add Article" to create one.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($articles->hasPages())
<div class="mt-5 pagination">
    {{ $articles->links() }}
</div>
@endif
@endsection
