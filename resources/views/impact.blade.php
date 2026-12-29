@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Campus i wpływ' : 'Campus & Impact')
@section('meta_description', $locale === 'pl' ? 'Wpływ społeczności DOCTOR\'S ROOM i Omenaa Sport & Art Campus.' : 'Community reach and holistic impact across the Omenaa Sport & Art Campus.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Społeczność i campus' : 'Community & Campus' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Opieka, rozwój i wspólnota na jednym kampusie' : 'Care, growth, and community at one campus' }}</h1>
    </div>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                <p class="section-kicker">{{ $locale === 'pl' ? 'Zasięg społeczności' : 'Community Reach' }}</p>
                <h2 class="section-title">{{ $locale === 'pl' ? 'Wsparcie dla dzieci i rodzin' : 'Support for children and families' }}</h2>
                <p class="mt-6 text-lg leading-8 text-gray-600">{{ $locale === 'pl' ? 'Nasze działania obejmują Kids Haven School, Centrum Ochrony Dziecka i domy dla dzieci w Tema, uczniów głuchych oraz lokalne rodziny.' : 'Our reach includes Kids Haven School, the Child Protection Center and orphanages in Tema, deaf students, and local families.' }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($locale === 'pl' ? [
                    ['graduation-cap', 'Kids Haven School', 'Regularna opieka i profilaktyka w środowisku edukacyjnym.'],
                    ['house', 'Centrum i domy dziecka', 'Wsparcie dla dzieci potrzebujących ochrony i stabilnej opieki.'],
                    ['hand', 'Uczniowie głusi', 'Badanie i komunikacja dostosowane do lokalnych potrzeb.'],
                    ['users', 'Rodziny Tema', 'Dostępne poradnictwo i kierowanie do leczenia.'],
                ] : [
                    ['graduation-cap', 'Kids Haven School', 'Regular care and prevention within the learning environment.'],
                    ['house', 'Protection Center & Orphanages', 'Support for children who need protection and stable care.'],
                    ['hand', 'Deaf Students', 'Screening and communication adapted to local needs.'],
                    ['users', 'Tema Families', 'Accessible guidance and timely referral into care.'],
                ] as [$icon, $title, $text])
                    <article class="rounded-2xl bg-stone-50 p-6">
                        <i data-lucide="{{ $icon }}" class="h-7 w-7 text-teal-700"></i>
                        <h3 class="mt-5 font-display text-2xl">{{ $title }}</h3>
                        <p class="mt-3 leading-7 text-gray-600">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Holistyczny campus' : 'Holistic Campus' }}</p>
        <h2 class="section-title">{{ $locale === 'pl' ? 'Każda przestrzeń wspiera zdrowe dziecko' : 'Every space supports a healthy child' }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($locale === 'pl' ? [
                ['heart-pulse', 'Centrum społeczności', 'Widoczna klinika łącząca opiekę zdrowotną z wsparciem lokalnym.'],
                ['dumbbell', 'Gym Center', 'Ruch i aktywność fizyczna wspierające zdrowie i rozwój.'],
                ['palette', 'Art Residence', 'Twórcza ekspresja i miejsce dla artystycznej społeczności.'],
            ] : [
                ['heart-pulse', 'Community Center', 'Visible health care connected to local support and access.'],
                ['dumbbell', 'Gym Center', 'Movement and physical activity supporting wellbeing.'],
                ['palette', 'Art Residence', 'Creative expression and a place for the artistic community.'],
            ] as [$icon, $title, $text])
                <article class="rounded-2xl border border-gray-100 bg-white p-8">
                    <span class="icon-box"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
                    <h3 class="mt-6 font-display text-3xl">{{ $title }}</h3>
                    <p class="mt-4 leading-7 text-gray-600">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
