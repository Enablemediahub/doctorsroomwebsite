@extends('layouts.app')

@section('title', $copy['about.title'])
@section('meta_description', $copy['about.lead'])

@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $copy['about.kicker'] }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $copy['about.title'] }}</h1>
        <p class="mt-7 max-w-3xl text-xl leading-9 text-teal-50">{{ $copy['about.lead'] }}</p>
    </div>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div>
            <p class="section-kicker">{{ $locale === 'pl' ? 'Nasza historia' : 'Our History' }}</p>
            <h2 class="section-title">{{ $copy['about.history_title'] }}</h2>
            <p class="mt-6 text-lg leading-8 text-gray-600">{{ $copy['about.history'] }}</p>
        </div>
        <div class="min-h-[380px] rounded-3xl bg-gradient-to-br from-teal-700 via-teal-600 to-gray-900 p-8 text-white">
            <div class="flex h-full items-end">
                <blockquote class="border-l-4 border-orange-400 pl-6 font-display text-3xl leading-snug">
                    {{ $copy['home.quote'] }}
                </blockquote>
            </div>
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Zespół' : 'People' }}</p>
        <h2 class="section-title">{{ $copy['about.team_title'] }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article class="team-card md:col-span-1">
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-teal-100 text-teal-700"><i data-lucide="user-round" class="h-14 w-14"></i></div>
                <h3>Dr. Abigail Quist</h3>
                <p class="text-teal-700">{{ $copy['about.abigail_role'] }}</p>
            </article>
            <article class="team-card">
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-orange-100 text-orange-600"><i data-lucide="stethoscope" class="h-14 w-14"></i></div>
                <h3>{{ $locale === 'pl' ? 'Specjaliści-goście' : 'Visiting Specialists' }}</h3>
                <p>{{ $locale === 'pl' ? 'Lekarze i okulisty partnerskie instytucje.' : 'Physicians and eye care specialists from partner institutions.' }}</p>
            </article>
            <article class="team-card">
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-gray-200 text-gray-700"><i data-lucide="microscope" class="h-14 w-14"></i></div>
                <h3>{{ $locale === 'pl' ? 'Pielęgniarki i laboratorium' : 'Nurses & Laboratory Scientists' }}</h3>
                <p>{{ $locale === 'pl' ? 'Codzienna opieka, diagnostyka i wsparcie pacjentów.' : 'Daily care, diagnostics, and patient support.' }}</p>
            </article>
        </div>
        <p class="mt-8 max-w-3xl text-lg leading-8 text-gray-600">{{ $copy['about.team_text'] }}</p>
    </div>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Jak pracujemy' : 'How We Work' }}</p>
        <h2 class="section-title">{{ $copy['about.values_title'] }}</h2>
        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            @foreach ([
                ['dignity', 'heart'],
                ['access', 'door-open'],
                ['excellence', 'badge-check'],
                ['cooperation', 'handshake'],
            ] as [$key, $icon])
                <article class="value-card">
                    <span class="icon-box"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
                    <div>
                        <h3>{{ $copy["value.$key"] }}</h3>
                        <p>{{ $copy["value.{$key}_text"] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
