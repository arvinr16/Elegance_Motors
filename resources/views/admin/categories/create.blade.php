@extends('admin.layouts.app')
@section('title', 'Add Category')
@section('page-title', 'Add New Category')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content / Categories</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Add New Category</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-xl">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="admin-label">Category Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="e.g. Technical Review"
                class="admin-input">
            <p class="text-[11px] text-outline mt-1.5">URL slug will be generated automatically from the category name.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Save Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
