@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Kontakt' : 'Contact')
@section('meta_description', $locale === 'pl' ? 'Skontaktuj się z DOCTOR\'S ROOM niedaleko Tema w Ghanie.' : 'Contact DOCTOR\'S ROOM near Tema, Ghana.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Skontaktuj się z nami' : 'Get in Touch' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Jesteśmy obok społeczności' : 'Here for the community' }}</h1>
    </div>
</section>

<section class="bg-white py-20">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[.75fr_1.25fr] lg:px-8">
        <div>
            <h2 class="section-title">{{ $locale === 'pl' ? 'DOCTOR\'S ROOM' : 'DOCTOR\'S ROOM' }}</h2>
            <address class="mt-6 not-italic leading-8 text-gray-600">
                Omenaa Sport &amp; Art Campus<br>
                Community Center<br>
                Near Tema, Ghana
            </address>
            <div class="mt-6 flex flex-col gap-3 font-bold text-teal-700">
                <a href="tel:+233202411155">0202411155</a>
                <a href="tel:+233204686798">0204686798</a>
                <a href="mailto:info@doctorsroom.com">info@doctorsroom.com</a>
            </div>
            <div class="mt-8 min-h-64 rounded-2xl border border-gray-100 bg-stone-50 p-6">
                <span class="icon-box"><i data-lucide="map-pin" class="h-7 w-7"></i></span>
                <p class="mt-5 font-bold text-gray-900">{{ $locale === 'pl' ? 'Mapa: Omenaa Sport & Art Campus' : 'Map: Omenaa Sport & Art Campus' }}</p>
                <p class="mt-2 text-sm text-gray-600">{{ $locale === 'pl' ? 'Podgląd lokalizacji zostanie podłączony.' : 'Map embed placeholder ready for clinic coordinates.' }}</p>
            </div>
        </div>

        <div class="rounded-3xl bg-stone-50 p-6 sm:p-8">
            <h2 class="font-display text-3xl">{{ $locale === 'pl' ? 'Wyślij wiadomość' : 'Send an Inquiry' }}</h2>
            <form id="contact-form" class="mt-7 grid gap-5 sm:grid-cols-2" novalidate>
                <div>
                    <label class="form-label" for="contact-name">{{ $locale === 'pl' ? 'Imię i nazwisko' : 'Name' }}</label>
                    <input class="form-input" id="contact-name" name="name" type="text" required>
                </div>
                <div>
                    <label class="form-label" for="contact-email">Email</label>
                    <input class="form-input" id="contact-email" name="email" type="email" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="contact-subject">{{ $locale === 'pl' ? 'Temat' : 'Subject' }}</label>
                    <input class="form-input" id="contact-subject" name="subject" type="text" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="contact-message">{{ $locale === 'pl' ? 'Wiadomość' : 'Message' }}</label>
                    <textarea class="form-input min-h-32" id="contact-message" name="message" required></textarea>
                </div>
                <button class="sm:col-span-2 rounded-full bg-teal-700 px-6 py-4 font-bold text-white" type="submit">{{ $locale === 'pl' ? 'Wyślij wiadomość' : 'Send Message' }}</button>
                <p id="contact-confirmation" class="hidden sm:col-span-2 rounded-xl bg-teal-50 p-4 font-bold text-teal-800" role="status">{{ $locale === 'pl' ? 'Dziękujemy. Twoja wiadomość została przyjęta.' : 'Thank you. Your inquiry has been received.' }}</p>
            </form>
        </div>
    </div>
</section>
@endsection
