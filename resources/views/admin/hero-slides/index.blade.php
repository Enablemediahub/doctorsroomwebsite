@extends('admin.panel-layout')

@section('title', $role === 'superadmin' ? 'Superadmin dashboard' : 'Admin dashboard')

@section('content')
<div class="mb-8">
    <p class="section-kicker">{{ $pages[$selectedPage] }}</p>
    <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Page hero images</h1>
    <p class="mt-3 max-w-2xl leading-7 text-gray-600">Upload and order the images shown in the {{ $pages[$selectedPage] }} page hero. Multiple active images rotate automatically.</p>
</div>

@if (session('status'))
    <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-900" role="status">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800" role="alert">Please correct the highlighted form errors.</div>
@endif

<section class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
    <div class="h-fit rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xl font-bold text-gray-900">Add a hero image</h2>
        <form class="mt-6 space-y-5" method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label class="form-label" for="page">Website page</label>
                <select class="form-input @error('page') invalid @enderror" id="page" name="page" required>
                    @foreach ($pages as $pageKey => $pageLabel)
                        <option value="{{ $pageKey }}" @selected(old('page', $selectedPage) === $pageKey)>{{ $pageLabel }}</option>
                    @endforeach
                </select>
                @error('page')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="title">Image title</label>
                <input class="form-input @error('title') invalid @enderror" id="title" name="title" type="text" value="{{ old('title') }}" maxlength="120" required>
                @error('title')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="alt_text">Image description</label>
                <input class="form-input @error('alt_text') invalid @enderror" id="alt_text" name="alt_text" type="text" value="{{ old('alt_text') }}" maxlength="255" required>
                <p class="mt-2 text-xs leading-5 text-gray-500">Describe the image for visitors using screen readers.</p>
                @error('alt_text')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="image">Image</label>
                <input class="form-input file:mr-3 file:rounded-full file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-sm file:font-bold file:text-teal-800 @error('image') invalid @enderror" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                <p class="mt-2 text-xs text-gray-500">JPG, PNG, or WebP; maximum 8 MB.</p>
                @error('image')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="sort_order">Display order</label>
                <input class="form-input @error('sort_order') invalid @enderror" id="sort_order" name="sort_order" type="number" min="0" max="10000" value="{{ old('sort_order', 0) }}" required>
                @error('sort_order')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <button class="w-full rounded-full bg-orange-500 px-5 py-3 font-bold text-white transition hover:bg-orange-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500" type="submit">Upload hero image</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($slides as $slide)
            <article class="flex flex-col gap-5 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                <img class="h-40 w-full rounded-xl bg-gray-100 object-cover sm:w-56" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slide->image_path) }}" alt="{{ $slide->alt_text }}">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold uppercase tracking-wider text-teal-700">{{ $pages[$slide->page_key] }} · Order {{ $slide->sort_order }} · {{ $slide->is_active ? 'Active' : 'Inactive' }}</p>
                    <h2 class="mt-2 break-words text-lg font-bold text-gray-900">{{ $slide->title }}</h2>
                    <p class="mt-1 break-words text-sm leading-6 text-gray-600">{{ $slide->alt_text }}</p>
                    <form class="mt-4" method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" data-confirm-delete>
                        @csrf
                        @method('DELETE')
                        <button class="rounded-full border border-red-200 px-4 py-2 text-sm font-bold text-red-700 transition hover:bg-red-50" type="submit">Delete image</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center">
                <h2 class="font-bold text-gray-900">No hero images for {{ $pages[$selectedPage] }} yet</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">This page will keep its teal background until you upload an image.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
