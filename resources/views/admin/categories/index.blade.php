@extends('admin.layouts.app')
@section('title', 'Categories')
@section('page-title', 'Article Categories')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Article Categories</h1>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn-metallic px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white flex items-center justify-center gap-2 w-full sm:w-auto">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Add Category
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[540px]">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Articles</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="font-mono text-xs text-outline">{{ $loop->iteration + ($categories->currentPage()-1) * $categories->perPage() }}</td>
                    <td class="font-medium text-primary">{{ $category->name }}</td>
                    <td><span class="font-mono text-xs text-on-surface-var">{{ $category->slug }}</span></td>
                    <td><span class="font-mono text-xs text-on-surface-var">{{ $category->articles_count }} {{ $category->articles_count === 1 ? 'article' : 'articles' }}</span></td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn-edit">Edit</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.categories.destroy', $category) }}"
                                data-message='Delete category "{{ $category->name }}"? This action cannot be undone.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-outline text-sm">
                        No categories found. Click "Add Category" to create one.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($categories->hasPages())
<div class="mt-5 pagination">
    {{ $categories->links() }}
</div>
@endif
@endsection
