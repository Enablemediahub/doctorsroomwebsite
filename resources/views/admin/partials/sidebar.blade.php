<aside class="border-b border-gray-800 bg-gray-950 text-white lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:w-72 lg:flex-col lg:border-b-0 lg:border-r">
    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4 lg:px-6 lg:py-6">
        <img class="h-11 w-11 shrink-0 object-contain" src="{{ asset('doctors-room-logo.png') }}" alt="">
        <div>
            <p class="font-bold tracking-tight">DOCTOR'S ROOM</p>
            <p class="mt-1 text-xs font-semibold capitalize text-teal-300">{{ $role }} portal</p>
        </div>
    </div>

    <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-1 lg:flex-col lg:overflow-y-auto lg:p-4" aria-label="Admin sidebar">
        <a href="{{ route($role.'.dashboard') }}" @if ($selectedPage === 'home') aria-current="page" @endif
            class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ $selectedPage === 'home' ? 'bg-teal-700 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
            <span>Dashboard</span>
        </a>

        <p class="hidden px-4 pb-1 pt-5 text-[11px] font-bold uppercase tracking-[0.16em] text-gray-500 lg:block">Page hero images</p>
        @foreach ($pages as $pageKey => $pageLabel)
            <a href="{{ route('admin.hero-slides.index', ['page' => $pageKey]) }}" @if ($selectedPage === $pageKey) aria-current="page" @endif
                class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ $selectedPage === $pageKey ? 'bg-teal-700 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="{{ $pageKey === 'home' ? 'house' : 'image' }}" class="h-5 w-5"></i>
                <span>{{ $pageLabel }}</span>
            </a>
        @endforeach

        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
            class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-gray-300 transition hover:bg-white/10 hover:text-white">
            <i data-lucide="external-link" class="h-5 w-5"></i>
            <span>View website</span>
        </a>
    </nav>

    <div class="hidden border-t border-white/10 p-4 lg:block">
        <p class="px-4 text-xs leading-5 text-gray-500">Manage the hero images displayed on each public page.</p>
    </div>
</aside>
