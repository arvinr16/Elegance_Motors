@extends('admin.layouts.app')
@section('title', 'Add Page')
@section('page-title', 'Add Static Page')

@section('content')
<div class="mb-6">
    <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Content / Pages</div>
    <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Add Static Page</h1>
</div>

<div class="admin-card p-5 sm:p-6 max-w-3xl">
    <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="admin-label">Page Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. About Us" class="admin-input">
        </div>

        <div>
            <label class="admin-label">Slug (URL)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="about-us" class="admin-input font-mono">
            <p class="text-[11px] text-outline mt-1.5">
                Lowercase letters, numbers, and hyphens only. Example: <span class="font-mono">about-us</span>, <span class="font-mono">privacy-policy</span>.
                Accessible at: <span class="font-mono text-on-surface-var">/pages/[slug]</span>
            </p>
        </div>

        <div>
            <label class="admin-label">Cover Image (Optional)</label>
            <input type="file" name="image" accept="image/*"
                class="admin-input file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-surface-container-high file:text-on-surface-var file:text-xs">
            <p class="text-[11px] text-outline mt-1.5">Formats: JPG, PNG, WEBP. Max 5MB.</p>
        </div>

        <div>
            <label class="admin-label">Page Content</label>
            <textarea name="content" rows="10" placeholder="Write page content..."
                class="admin-input">{{ old('content') }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <button type="submit" class="btn-metallic px-6 py-3 sm:py-2.5 rounded-lg text-sm font-bold text-white text-center">
                Save Page
            </button>
            <a href="{{ route('admin.pages.index') }}" class="btn-ghost px-6 py-3 sm:py-2.5 rounded-lg text-sm font-medium text-on-surface-var text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
