@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Wspieraj klinikę' : 'Support & Donate')
@section('meta_description', $locale === 'pl' ? 'Wspieraj lecznictwo, laboratorium i wizję dzieci w DOCTOR\'S ROOM.' : 'Support medicines, laboratory care and pediatric vision services.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Wsparcie i przejrzystość' : 'Support & Transparency' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Każde wsparcie zbliża dziecko do opieki' : 'Every gift helps a child receive care' }}</h1>
    </div>
</section>

<section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Alokacja funduszy' : 'Where Support Goes' }}</p>
        <h2 class="section-title">{{ $locale === 'pl' ? 'Bezpośrednio we wsparcie kliniczne' : 'Directly into clinical support' }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($locale === 'pl' ? [
                ['pill', 'Leki i apteka', 'Podstawowe leki pediatryczne i pomoc w dawkowaniu.'],
                ['flask-conical', 'Odczynniki i sprzęt', 'Testy laboratoryjne, materiały i konserwacja urządzeń.'],
                ['eye', 'Wzrok i opieka', 'Wspieranie badań przesiewowych i kierowanie do leczenia wzroku.'],
            ] : [
                ['pill', 'Medicines & Dispensary', 'Essential pediatric medicines and medication counseling.'],
                ['flask-conical', 'Lab Reagents & Equipment', 'Testing consumables, diagnostics, and equipment maintenance.'],
                ['eye', 'Pediatric Vision & Care', 'Screening support and referral for pediatric vision treatment.'],
            ] as [$icon, $title, $text])
                <article class="rounded-2xl border border-gray-100 p-8">
                    <span class="icon-box"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
                    <h3 class="mt-6 font-display text-3xl">{{ $title }}</h3>
                    <p class="mt-4 leading-7 text-gray-600">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Transfery i wpłaty' : 'Ways to Give' }}</p>
        <h2 class="section-title">{{ $locale === 'pl' ? 'Konto główne i miejsca płatności' : 'Bank & Transfer Accounts' }}</h2>
        <p class="mt-4 text-sm font-bold text-orange-600">{{ $locale === 'pl' ? 'Konfigurowalne dane kliniczne. Szczegóły zostaną potwierdzone przez administrację.' : 'Configurable clinic accounts. Final details must be confirmed by clinic administration.' }}</p>
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($locale === 'pl' ? [
                ['Główne / GHS', 'Bank', 'Ghana Commercial Bank', 'Numer rachunku do konfiguracji'],
                ['EUR', 'Międzynarodowy EUR', 'Bank do konfiguracji', 'IBAN do konfiguracji'],
                ['USD', 'Międzynarodowy USD', 'Bank do konfiguracji', 'SWIFT / rachunek do konfiguracji'],
                ['Mobilny / lokalny', 'Mobile Money / Bank', 'Możliwy do konfiguracji', 'Numer dostawcy do konfiguracji'],
            ] : [
                ['Main / GHS', 'Ghana GHS Account', 'Ghana bank placeholder', 'Account details configurable'],
                ['EUR', 'International EUR', 'Bank placeholder', 'IBAN configurable'],
                ['USD', 'International USD', 'Bank placeholder', 'SWIFT and account configurable'],
                ['Local Mobile / Bank', 'Local Mobile Money', 'Provider placeholder', 'Number configurable'],
            ] as [$currency, $title, $bank, $account])
                <article class="rounded-2xl bg-white p-6 shadow-[0_12px_40px_rgba(17,24,39,.05)]">
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-500">{{ $currency }}</p>
                    <h3 class="mt-4 font-display text-2xl">{{ $title }}</h3>
                    <p class="mt-3 text-sm text-gray-600">{{ $bank }}</p>
                    <p class="mt-2 text-sm font-bold text-gray-900">{{ $account }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-10 rounded-3xl bg-gray-900 p-8 text-white sm:p-10">
            <h3 class="font-display text-3xl">{{ $locale === 'pl' ? 'Dary rzeczowe i materiały medyczne' : 'In-Kind Medical Supplies' }}</h3>
            <p class="mt-4 leading-7 text-gray-300">{{ $locale === 'pl' ? 'Skontaktuj się z kliniką przed wysłaniem materiałów medycznych, aby sprawdzić przydatność i terminy ważności.' : 'Contact the clinic before shipping medical supplies to confirm suitability, expiry requirements, and local clearance.' }}</p>
            <a class="mt-6 inline-block font-bold text-teal-300" href="mailto:info@doctorsroom.com">info@doctorsroom.com</a>
        </div>
    </div>
</section>
@endsection
