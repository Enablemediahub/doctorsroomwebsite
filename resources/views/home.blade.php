@extends('layouts.app')

@section('title', $copy['home.title'])
@section('meta_description', $copy['home.subtitle'])

@section('content')
<section class="hero-carousel relative isolate flex min-h-[100svh] items-center overflow-hidden bg-teal-950 text-white" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="mb-6 text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $copy['home.kicker'] }}</p>
            <h1 class="max-w-3xl text-5xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">{{ $copy['home.title'] }}</h1>
            <p class="mt-7 max-w-2xl text-lg leading-8 text-white/90 sm:text-xl">{{ $copy['home.subtitle'] }}</p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="/services" class="rounded-full bg-white px-6 py-4 text-center font-bold text-teal-800 shadow-sm transition hover:bg-teal-50">{{ $copy['home.explore'] }}</a>
                <a href="/contact" class="rounded-full bg-orange-500 px-6 py-4 text-center font-bold text-white transition hover:bg-orange-600">{{ $copy['home.partner'] }}</a>
                <a href="https://omenaafoundation.com" target="_blank" rel="noopener noreferrer" class="rounded-full border border-white/60 bg-white/10 px-6 py-4 text-center font-bold text-white backdrop-blur transition hover:bg-white/20">
                    {{ $locale === 'pl' ? 'Poznaj Fundację Omenaa' : 'More about Omenaa Foundation' }}
                </a>
            </div>
        </div>
    </div>
    @if ($heroSlides->count() > 1)
        <div class="absolute bottom-8 right-4 z-20 flex items-center gap-3 sm:right-8" role="group" aria-label="{{ $locale === 'pl' ? 'Sterowanie slajdami' : 'Slide controls' }}">
            <button type="button" class="rounded-full border border-white/40 bg-black/25 px-3 py-2 text-xs font-bold text-white backdrop-blur transition hover:bg-white hover:text-gray-900" data-hero-toggle data-label-play="{{ $locale === 'pl' ? 'Wznów' : 'Play' }}" data-label-pause="{{ $locale === 'pl' ? 'Pauza' : 'Pause' }}" aria-pressed="true">
                {{ $locale === 'pl' ? 'Pauza' : 'Pause' }}
            </button>
            <button type="button" class="hero-carousel-control" data-hero-prev aria-label="{{ $locale === 'pl' ? 'Poprzedni slajd' : 'Previous slide' }}">
                <i data-lucide="arrow-left" class="h-5 w-5"></i>
            </button>
            <div class="flex items-center gap-2" aria-label="{{ $locale === 'pl' ? 'Wybierz slajd' : 'Choose slide' }}">
                @foreach ($heroSlides as $slide)
                    <button type="button" class="hero-carousel-dot {{ $loop->first ? 'is-active' : '' }}" data-hero-dot="{{ $loop->index }}" aria-label="{{ $locale === 'pl' ? 'Slajd' : 'Slide' }} {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
            <button type="button" class="hero-carousel-control" data-hero-next aria-label="{{ $locale === 'pl' ? 'Następny slajd' : 'Next slide' }}">
                <i data-lucide="arrow-right" class="h-5 w-5"></i>
            </button>
        </div>
    @endif
</section>

<section class="bg-amber-50">
    <blockquote class="mx-auto max-w-5xl px-6 py-12 text-center font-display text-2xl leading-relaxed text-gray-900 sm:text-3xl">
        {{ $copy['home.quote'] }}
    </blockquote>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-12 max-w-2xl">
            <p class="section-kicker">DOCTOR'S ROOM</p>
            <h2 class="section-title">{{ $copy['home.pillars'] }}</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            <article class="pillar-card">
                <span class="icon-box"><i data-lucide="stethoscope" class="h-7 w-7"></i></span>
                <h3>{{ $copy['home.pillar_consults'] }}</h3>
                <p>{{ $copy['home.pillar_consults_text'] }}</p>
            </article>
            <article class="pillar-card">
                <span class="icon-box"><i data-lucide="microscope" class="h-7 w-7"></i></span>
                <h3>{{ $copy['home.pillar_lab'] }}</h3>
                <p>{{ $copy['home.pillar_lab_text'] }}</p>
            </article>
            <article class="pillar-card">
                <span class="icon-box"><i data-lucide="pill" class="h-7 w-7"></i></span>
                <h3>{{ $copy['home.pillar_pharmacy'] }}</h3>
                <p>{{ $copy['home.pillar_pharmacy_text'] }}</p>
            </article>
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <p class="section-kicker">{{ $locale === 'pl' ? 'Campus' : 'The Campus' }}</p>
                <h2 class="section-title">{{ $copy['home.ecosystem'] }}</h2>
                <p class="mt-5 max-w-xl text-lg leading-8 text-gray-600">{{ $copy['home.ecosystem_text'] }}</p>
                <a href="/impact" class="mt-7 inline-flex items-center gap-2 font-bold text-teal-700">
                    {{ $locale === 'pl' ? 'Poznaj campus' : 'Discover the campus' }}
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </a>
            </div>
            <div class="relative min-h-[430px] rounded-3xl bg-teal-800 p-8 text-white">
                <div class="ecosystem-node ecosystem-main">
                    <i data-lucide="hospital" class="h-7 w-7"></i>
                    <strong>DOCTOR'S ROOM</strong>
                </div>
                <div class="ecosystem-node ecosystem-school"><i data-lucide="graduation-cap" class="h-6 w-6"></i><strong>Kids Haven School</strong></div>
                <div class="ecosystem-node ecosystem-gym"><i data-lucide="dumbbell" class="h-6 w-6"></i><strong>Gym Center</strong></div>
                <div class="ecosystem-node ecosystem-community"><i data-lucide="users" class="h-6 w-6"></i><strong>Community Center</strong></div>
                <div class="ecosystem-node ecosystem-art"><i data-lucide="palette" class="h-6 w-6"></i><strong>Art Residence</strong></div>
            </div>
        </div>
    </div>
</section>

<section class="bg-teal-700 py-20 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-4xl">{{ $copy['home.stats'] }}</h2>
        <div class="mt-10 grid gap-px overflow-hidden rounded-2xl bg-white/20 sm:grid-cols-2 lg:grid-cols-4">
            <article class="impact-stat"><strong data-counter="100" data-suffix="%">100%</strong><span>{{ $locale === 'pl' ? 'darmowa opieka dla dzieci z grupy ryzyka' : 'free care for vulnerable children' }}</span></article>
            <article class="impact-stat"><strong data-counter="4" data-suffix="+">4+</strong><span>{{ $locale === 'pl' ? 'szkoły społecznościowe i specjalne' : 'community & special-needs schools served' }}</span></article>
            <article class="impact-stat"><strong data-counter="1" data-suffix="+">1+</strong><span>{{ $locale === 'pl' ? 'międzynarodowe partnerstwo wolontariackie' : 'international medical volunteer partners' }}</span></article>
            <article class="impact-stat"><strong data-counter="4" data-suffix="">4</strong><span>{{ $locale === 'pl' ? 'diagnostyczne i dystrybucyjne usługi na miejscu' : 'on-site diagnostic & dispensary services' }}</span></article>
        </div>
    </div>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl items-stretch gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_1fr] lg:px-8">
        <div class="relative min-h-[400px] overflow-hidden rounded-3xl bg-gradient-to-br from-teal-600 to-teal-900 p-8">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(255,255,255,.22),transparent_25%)]"></div>
            <i data-lucide="hand-heart" class="absolute bottom-8 right-8 h-32 w-32 text-white/20"></i>
        </div>
        <div class="flex flex-col justify-center rounded-3xl border border-gray-100 bg-stone-50 p-8 sm:p-12">
            <p class="section-kicker">{{ $locale === 'pl' ? 'Wolontariat medyczny' : 'Medical Volunteering' }}</p>
            <h2 class="section-title">{{ $copy['home.volunteering'] }}</h2>
            <p class="mt-5 text-lg leading-8 text-gray-600">{{ $copy['home.volunteering_text'] }}</p>
            <a href="/volunteering" class="mt-7 inline-flex items-center gap-2 self-start font-bold text-teal-700">
                {{ $copy['home.volunteer_cta'] }} <i data-lucide="arrow-right" class="h-5 w-5"></i>
            </a>
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="section-title">{{ $copy['home.stories'] }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article class="story-card">
                <div class="story-image bg-teal-700"><i data-lucide="building-2"></i></div>
                <p class="story-date">{{ \App\Support\Clinic::formatDate('2026-10-31') }}</p>
                <h3>{{ $locale === 'pl' ? 'Otwarcie campusu i kliniki' : 'Campus & Clinic Opening' }}</h3>
                <p>{{ $locale === 'pl' ? 'Nowa przestrzeń opieki pediatrycznej otwiera się dla społeczności Tema.' : 'A new pediatric healthcare space opens for the Tema community.' }}</p>
            </article>
            <article class="story-card">
                <div class="story-image bg-orange-500"><i data-lucide="eye"></i></div>
                <p class="story-date">{{ $locale === 'pl' ? 'Kolejna aktualizacja' : 'Community outreach' }}</p>
                <h3>{{ $locale === 'pl' ? 'Pediatryczne i okulistyczne badania w Tema' : 'Pediatric & Eye Care Outreach in Tema' }}</h3>
                <p>{{ $locale === 'pl' ? 'Mobilne działania zwiększają dostęp do badań, leczenia i edukacji.' : 'Outreach activities expand access to screening, care, and education.' }}</p>
            </article>
            <article class="story-card">
                <div class="story-image bg-gray-800"><i data-lucide="globe-2"></i></div>
                <p class="story-date">{{ $locale === 'pl' ? 'Wymiana medyczna' : 'Medical partnership' }}</p>
                <h3>{{ $locale === 'pl' ? 'Wymiana Wolontariuszy z Uniwersytetu Medycznego w Warszawie' : 'Medical University of Warsaw Volunteer Exchange' }}</h3>
                <p>{{ $locale === 'pl' ? 'Uczestnicy dzielą wiedzę kliniczną i uczą się kulturowo.' : 'Volunteers share clinical knowledge and learn through collaboration.' }}</p>
            </article>
        </div>
    </div>
</section>

<section class="bg-white px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 rounded-3xl bg-orange-500 px-8 py-10 text-white sm:px-12 lg:flex-row lg:items-center">
        <div>
            <h2 class="font-display text-3xl sm:text-4xl">{{ $copy['home.donate_title'] }}</h2>
            <p class="mt-3 text-orange-50">{{ $copy['home.donate_text'] }}</p>
        </div>
        <a href="/donate" class="shrink-0 rounded-full bg-white px-6 py-4 font-bold text-orange-600">{{ $copy['home.donate_cta'] }}</a>
    </div>
</section>
@endsection
