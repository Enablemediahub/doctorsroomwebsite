@php($isHeroHome = request()->routeIs('home'))

<header
    data-site-header
    data-transparent-nav="{{ $isHeroHome ? 'true' : 'false' }}"
    class="site-header z-50 border-b transition-all duration-300 {{ $isHeroHome ? 'site-header--hero fixed inset-x-0 top-0 border-transparent bg-transparent' : 'sticky top-0 border-teal-900/10 bg-white/95 backdrop-blur' }}"
>
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="DOCTOR'S ROOM home">
            <img class="h-12 w-12 shrink-0 object-contain" src="{{ asset('doctors-room-logo.png') }}" alt="">
            <span>
                <span class="site-header-brand-name block whitespace-nowrap text-base font-extrabold leading-none tracking-tight text-gray-900 sm:text-lg">DOCTOR'S ROOM</span>
                <span class="site-header-tagline mt-1 hidden text-[10px] font-bold uppercase tracking-[0.12em] text-teal-700 sm:block">An Initiative of Omenaa Foundation</span>
            </span>
        </a>

        <nav class="hidden items-center gap-5 xl:flex" aria-label="Primary navigation">
            <a class="nav-link site-header-nav-link" href="{{ route('home') }}">{{ $locale === 'pl' ? 'Strona główna' : 'Home' }}</a>
            <a class="nav-link site-header-nav-link" href="{{ route('about') }}">{{ $copy['nav.about'] }}</a>
            <a class="nav-link site-header-nav-link" href="/services">{{ $copy['nav.services'] }}</a>
            <a class="nav-link site-header-nav-link" href="/news">{{ $copy['nav.news'] }}</a>
            <details class="group relative">
                <summary class="site-header-nav-link flex cursor-pointer list-none items-center gap-1 text-sm font-semibold text-gray-700 transition hover:text-teal-700">
                    {{ $locale === 'pl' ? 'Więcej' : 'More' }}
                    <i data-lucide="chevron-down" class="h-4 w-4 transition group-open:rotate-180"></i>
                </summary>
                <div class="absolute right-0 top-full z-50 mt-3 flex min-w-48 flex-col rounded-xl border border-gray-100 bg-white p-2 shadow-xl">
                    <a class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-teal-50 hover:text-teal-700" href="/volunteering">{{ $copy['nav.volunteering'] }}</a>
                    <a class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-teal-50 hover:text-teal-700" href="/impact">{{ $copy['nav.impact'] }}</a>
                    <a class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-teal-50 hover:text-teal-700" href="/contact">{{ $copy['nav.contact'] }}</a>
                    <a class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-teal-50 hover:text-teal-700" href="/staff">{{ $copy['nav.staff'] }}</a>
                </div>
            </details>
        </nav>

        <div class="hidden shrink-0 items-center gap-5 xl:flex">
            <div class="site-header-language flex items-center text-xs font-bold" aria-label="Language">
                <a class="{{ $locale === 'en' ? 'text-teal-700' : 'text-gray-500' }}" href="{{ route('locale.switch', 'en') }}">EN</a>
                <span class="site-header-language-divider mx-2 text-gray-300">/</span>
                <a class="{{ $locale === 'pl' ? 'text-teal-700' : 'text-gray-500' }}" href="{{ route('locale.switch', 'pl') }}">PL</a>
            </div>
            <a href="/donate" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600">{{ $copy['nav.support'] }}</a>
        </div>

        <button id="menu-toggle" type="button" class="site-header-menu-toggle rounded-md p-2 text-gray-900 xl:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
            <i data-lucide="menu" class="h-6 w-6"></i>
        </button>
    </div>

    <div id="mobile-menu" class="hidden border-t border-gray-100 bg-white px-4 py-5 xl:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1" aria-label="Mobile navigation">
            @foreach ([['home', route('home')], ['about', route('about')], ['services', '/services'], ['news', '/news']] as [$key, $url])
                <a class="mobile-nav-link" href="{{ $url }}">{{ $copy["nav.$key"] }}</a>
            @endforeach
            <details class="group">
                <summary class="mobile-nav-link flex cursor-pointer list-none items-center justify-between">
                    {{ $locale === 'pl' ? 'Więcej' : 'More' }}
                    <i data-lucide="chevron-down" class="h-4 w-4 transition group-open:rotate-180"></i>
                </summary>
                <div class="flex flex-col gap-1 pl-4">
                    <a class="mobile-nav-link" href="/volunteering">{{ $copy['nav.volunteering'] }}</a>
                    <a class="mobile-nav-link" href="/impact">{{ $copy['nav.impact'] }}</a>
                    <a class="mobile-nav-link" href="/contact">{{ $copy['nav.contact'] }}</a>
                    <a class="mobile-nav-link" href="/staff">{{ $copy['nav.staff'] }}</a>
                </div>
            </details>
            <div class="mt-3 flex gap-4 border-t border-gray-100 pt-4">
                <a class="font-bold {{ $locale === 'en' ? 'text-teal-700' : 'text-gray-500' }}" href="{{ route('locale.switch', 'en') }}">EN</a>
                <a class="font-bold {{ $locale === 'pl' ? 'text-teal-700' : 'text-gray-500' }}" href="{{ route('locale.switch', 'pl') }}">PL</a>
            </div>
            <a href="/donate" class="mt-4 rounded-full bg-orange-500 px-4 py-3 text-center font-bold text-white">{{ $copy['nav.support'] }}</a>
        </nav>
    </div>
</header>
