@extends('layouts.app')

@php
    $title = $locale === 'pl' ? 'Strona jest przygotowywana' : 'This page is being prepared';
@endphp

@section('title', $title)

@section('content')
<section class="relative isolate grid min-h-[60vh] place-items-center overflow-hidden bg-teal-800 px-4 py-20 text-center text-white" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 max-w-xl">
        <p class="mb-3 text-xs font-bold uppercase tracking-[0.24em] text-orange-300">DOCTOR'S ROOM</p>
        <h1 class="font-display text-5xl">{{ $title }}</h1>
        <p class="mt-5 text-lg leading-8 text-white/90">
            {{ $locale === 'pl' ? 'Treść tej sekcji zostanie dodana w kolejnej fazie projektu.' : 'This section is being completed as part of the next project phase.' }}
        </p>
        <a href="{{ route('home') }}" class="mt-8 inline-block rounded-full bg-teal-700 px-6 py-4 font-bold text-white">
            {{ $locale === 'pl' ? 'Powrót do strony głównej' : 'Return to Home' }}
        </a>
    </div>
</section>
@endsection
