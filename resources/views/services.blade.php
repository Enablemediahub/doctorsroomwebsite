@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Usługi kliniczne' : 'Clinical Services')
@section('meta_description', $locale === 'pl' ? 'Usługi pediatryczne, diagnostyczne i profilaktyczne DOCTOR\'S ROOM.' : 'Pediatric, laboratory, vision, pharmacy and education services at DOCTOR\'S ROOM.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Opieka kliniczna' : 'Clinical Care' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Wszechstronna opieka dla każdego dziecka' : 'Complete care for every child' }}</h1>
        <p class="mt-6 max-w-3xl text-xl leading-9 text-teal-50">{{ $locale === 'pl' ? 'Darmowe usługi pediatryczne, diagnostyczne i edukacyjne dostępne na miejscu.' : 'Free pediatric, diagnostic, and educational services delivered close to families.' }}</p>
    </div>
</section>

<section class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2">
            @php
                $services = $locale === 'pl' ? [
                    ['stethoscope', 'Klinika pediatryczna', 'Konsultacje ambulatoryjne, monitorowanie wzrostu, leczenie ostrych i przewlekłych problemów oraz kontrola wcześniejszych diagnoz.'],
                    ['microscope', 'Laboratorium i diagnostyka punktowa', 'Morfologia, szybkie testy malaria RDT, badanie moczu, glukoza we krwi i inne badania przesiewowe.'],
                    ['eye', 'Badanie wzroku i słuchu', 'Ocena wzroku i słuchu oraz wsparcie dla głuchych dzieci z lokalnej szkoły państwowej.'],
                    ['pill', 'Dyspensacja i konsultacje lekowe', 'Darmowe podstawowe leki z jasnymi instrukcjami dotyczącymi dawkowania i bezpieczeństwa.'],
                    ['book-open', 'Warsztaty zdrowia i higieny', 'Praktyczne zajęcia dla dzieci i opiekunów dotyczące higieny, odżywiania, profilaktyki i zdrowia.'],
                ] : [
                    ['stethoscope', 'Pediatric Outpatient Clinic', 'Outpatient consultations, growth monitoring, acute and chronic care, and follow-up for existing conditions.'],
                    ['microscope', 'Laboratory & Point-of-Care Diagnostics', 'Full Blood Count, Malaria RDT, urinalysis, blood glucose, and screening tests.'],
                    ['eye', 'Vision & Hearing Screening', 'Vision and hearing assessment, with tailored support for deaf children from the local state school.'],
                    ['pill', 'Dispensary & Medication Counseling', 'Free essential medicines with clear dosing and medication-safety guidance.'],
                    ['book-open', 'Health & Hygiene Education Workshops', 'Practical sessions for children and guardians covering hygiene, nutrition, prevention, and wellbeing.'],
                ];
            @endphp
            @foreach ($services as [$icon, $title, $text])
                <article class="rounded-2xl border border-gray-100 p-8 shadow-[0_12px_40px_rgba(17,24,39,.05)]">
                    <span class="icon-box"><i data-lucide="{{ $icon }}" class="h-7 w-7"></i></span>
                    <h2 class="mt-6 font-display text-3xl">{{ $title }}</h2>
                    <p class="mt-4 leading-8 text-gray-600">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-stone-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="section-kicker">{{ $locale === 'pl' ? 'Dla opiekunów i pacjentów' : 'For Guardians & Patients' }}</p>
        <h2 class="section-title">{{ $locale === 'pl' ? 'Przewodnik po klinice' : 'Clinic Patient Guide' }}</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <article class="value-card"><div><h3>{{ $locale === 'pl' ? 'Godziny i dojazd' : 'Hours & Directions' }}</h3><p>{{ $locale === 'pl' ? 'Poniedziałek - piątek, 8:00 - 16:00. Omenaa Sport & Art Campus, Community Center, niedaleko Tema.' : 'Monday to Friday, 8:00 to 16:00. Omenaa Sport & Art Campus, Community Center, near Tema.' }}</p></div></article>
            <article class="value-card"><div><h3>{{ $locale === 'pl' ? 'Ochrona dziecka' : 'Child Safeguarding' }}</h3><p>{{ $locale === 'pl' ? 'Prywatność, przestrzeń godnego leczenia i ścisłe standardy ochrony dzieci obowiązują w całej klinice.' : 'Privacy, dignified care, and clear safeguarding standards apply throughout every clinical encounter.' }}</p></div></article>
            <article class="value-card"><div><h3>{{ $locale === 'pl' ? 'Zgoda opiekuna' : 'Guardian Consent' }}</h3><p>{{ $locale === 'pl' ? 'Opiekunowie otrzymują jasne informacje i proszeni są o zgodę przed leczeniem dziecka.' : 'Guardians receive clear information and are asked to consent before clinical care.' }}</p></div></article>
        </div>
    </div>
</section>
@endsection
