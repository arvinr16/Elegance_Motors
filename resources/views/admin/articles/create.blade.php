@extends('admin.layouts.app')
@section('title', 'Add Article')
@section('page-title', 'Publish New Article')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content / Articles</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Publish New Article</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-3xl">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="admin-label">Category</label>
            <select name="category_id" class="admin-input">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="admin-label">Article Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter article headline..." class="admin-input">
        </div>

        <div>
            <label class="admin-label">Cover Image</label>
            <input type="file" name="image" accept="image/*"
                class="admin-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-surface-container-high file:text-on-surface-var file:text-xs">
            <p class="text-[11px] text-outline mt-1.5">Formats: JPG, PNG, WEBP. Max 5MB.</p>
        </div>

        <div>
            <label class="admin-label">Article Body</label>
            <textarea name="content" rows="10" placeholder="Write the article content here..."
                class="admin-input">{{ old('content') }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Publish Article
            </button>
            <a href="{{ route('admin.articles.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
