@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Aktualności i historie' : 'News & Stories')
@section('meta_description', $locale === 'pl' ? 'Aktualności, działania i historie z DOCTOR\'S ROOM.' : 'Announcements, outreach updates and stories from DOCTOR\'S ROOM.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Aktualności' : 'Updates' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Historie z kliniki i campusu' : 'Stories from the clinic and campus' }}</h1>
    </div>
</section>

<section class="bg-stone-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" aria-label="{{ $locale === 'pl' ? 'Filtry aktualności' : 'Story filters' }}">
            <button class="news-filter rounded-full bg-teal-700 px-5 py-3 text-sm font-bold text-white" data-filter="all" type="button">{{ $locale === 'pl' ? 'Wszystkie' : 'All Stories' }}</button>
            <button class="news-filter rounded-full border border-gray-200 bg-white px-5 py-3 text-sm font-bold text-gray-700" data-filter="campus" type="button">{{ $locale === 'pl' ? 'Campus' : 'Campus' }}</button>
            <button class="news-filter rounded-full border border-gray-200 bg-white px-5 py-3 text-sm font-bold text-gray-700" data-filter="care" type="button">{{ $locale === 'pl' ? 'Opieka' : 'Care' }}</button>
            <button class="news-filter rounded-full border border-gray-200 bg-white px-5 py-3 text-sm font-bold text-gray-700" data-filter="exchange" type="button">{{ $locale === 'pl' ? 'Wymiana' : 'Exchange' }}</button>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3" id="news-grid">
            @php
                $stories = $locale === 'pl' ? [
                    ['campus', '31/10/2026', 'Otwarcie campusu i kliniki', 'DOCTOR\'S ROOM otwiera nową przestrzeń pediatryczną na Omenaa Sport & Art Campus przy Comunidad Center.', 'building-2'],
                    ['care', 'Aktualizacja opieki', 'Badania wzroku i profilaktyki', 'Mobilne i przedszkolne działania zwiększają dostęp do badania wzroku i edukacji zdrowotnej w Tema.', 'eye'],
                    ['exchange', 'Partnerstwo', 'Wymiana z Uniwersytetem Medycznym w Warszawie', 'Współpraca kliniczna łączy lekarzy i studentów z Ghaną i Polską w procesie uczenia się i wspólnej opieki.', 'globe-2'],
                ] : [
                    ['campus', '31/10/2026', 'Campus & Clinic Opening', 'DOCTOR\'S ROOM opens a new pediatric care space at the Omenaa Sport & Art Campus, Community Center.', 'building-2'],
                    ['care', 'Community outreach', 'Vision & Preventive Screening', 'Mobile and school-based activities expand access to vision screening and health education across Tema.', 'eye'],
                    ['exchange', 'Medical partnership', 'Medical University of Warsaw Exchange', 'Clinical collaboration connects Ghanaian and Polish clinicians and students through shared care and learning.', 'globe-2'],
                ];
            @endphp
            @foreach ($stories as [$category, $date, $title, $summary, $icon])
                <article class="story-card news-story" data-category="{{ $category }}">
                    <button class="w-full text-left" type="button" aria-expanded="false">
                        <div class="story-image {{ $category === 'campus' ? 'bg-teal-700' : ($category === 'care' ? 'bg-orange-500' : 'bg-gray-800') }}"><i data-lucide="{{ $icon }}"></i></div>
                        <p class="story-date">{{ $date }}</p>
                        <h3>{{ $title }}</h3>
                        <p class="news-summary">{{ $summary }}</p>
                        <span class="mt-3 inline-block px-3 pb-3 text-sm font-bold text-teal-700">{{ $locale === 'pl' ? 'Czytaj więcej' : 'Read story' }}</span>
                    </button>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
