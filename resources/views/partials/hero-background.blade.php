@if ($heroSlides->isNotEmpty())
    <div class="absolute inset-0 z-0">
        @foreach ($heroSlides as $slide)
            <div class="hero-slide absolute inset-0 {{ $loop->first ? 'is-active' : '' }}" data-hero-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                <img class="h-full w-full object-cover" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slide->image_path) }}" alt="{{ $slide->alt_text }}">
            </div>
        @endforeach
    </div>
@endif
<div class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-r from-gray-950/85 via-gray-950/55 to-gray-950/10"></div>
<div class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-t from-gray-950/40 via-transparent to-gray-950/10"></div>
