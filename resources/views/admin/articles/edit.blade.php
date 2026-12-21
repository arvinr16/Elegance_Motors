@extends('admin.layouts.app')
@section('title', 'Edit Article')
@section('page-title', 'Edit Article')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content / Articles</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Edit Article</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-3xl">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="admin-label">Category</label>
            <select name="category_id" class="admin-input">
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="admin-label">Article Title</label>
            <input type="text" name="title" value="{{ old('title', $article->display_title) }}" class="admin-input">
        </div>

        <div>
            <label class="admin-label">Cover Image</label>

            <div class="flex items-center gap-3 mb-3">
                <img src="{{ Storage::url($article->image) }}" alt="{{ $article->display_title }}" class="w-24 h-16 rounded-lg object-cover border border-outline-variant/40">
                <span class="text-xs text-outline">Current cover</span>
            </div>

            <input type="file" name="image" accept="image/*"
                class="admin-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-surface-container-high file:text-on-surface-var file:text-xs">
            <p class="text-[11px] text-outline mt-1.5">Leave blank to keep existing image. Max 5MB.</p>
        </div>

        <div>
            <label class="admin-label">Article Body</label>
            <textarea name="content" rows="10" class="admin-input">{{ old('content', $article->display_content) }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Update Article
            </button>
            <a href="{{ route('admin.articles.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
