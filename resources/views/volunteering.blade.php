@extends('layouts.app')
@section('title', $locale === 'pl' ? 'Wolontariat medyczny' : 'Medical Volunteering')
@section('meta_description', $locale === 'pl' ? 'Zostań wolontariuszem medycznym na campusie DOCTOR\'S ROOM.' : 'Volunteer clinically with DOCTOR\'S ROOM in Ghana.')
@section('content')
<section class="relative isolate overflow-hidden bg-teal-800 py-20 text-white sm:py-24" data-hero-carousel>
    @include('partials.hero-background', ['heroSlides' => $heroSlides])
    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-orange-300">{{ $locale === 'pl' ? 'Współpraca kliniczna' : 'Clinical Collaboration' }}</p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl leading-tight sm:text-6xl">{{ $locale === 'pl' ? 'Współpracuj, ucz się i służ społeczności' : 'Collaborate, learn, and serve the community' }}</h1>
        <p class="mt-6 max-w-3xl text-xl leading-9 text-teal-50">{{ $locale === 'pl' ? 'Wymiana Polsko-ghańska dla lekarzy, pielęgniarek, specjalistów i studentów medycyny.' : 'A Polish-Ghanaian exchange for doctors, nurses, optometrists, specialists, and medical students.' }}</p>
    </div>
</section>

<section class="bg-white py-20">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[.85fr_1.15fr] lg:px-8">
        <div>
            <p class="section-kicker">{{ $locale === 'pl' ? 'Rola wolontariusza' : 'Volunteer Roles' }}</p>
            <h2 class="section-title">{{ $locale === 'pl' ? 'Wspieraj zespół kliniczny' : 'Support the clinical team' }}</h2>
            <ul class="mt-8 space-y-4 text-gray-700">
                @foreach ($locale === 'pl' ? ['Wizyty i konsultacje pediatryczne', 'Diagnostyka laboratoryjna i przesiewy', 'Badanie wzroku i słuchu', 'Edukacja zdrowotna i wsparcie pielęgniarek', 'Student medycyny pod lokalnym nadzorem'] : ['Pediatric consultations and outpatient care', 'Laboratory diagnostics and community screening', 'Vision and hearing screening', 'Health education and nursing support', 'Medical students under local supervision'] as $role)
                    <li class="flex gap-3"><i data-lucide="circle-check" class="mt-1 h-5 w-5 shrink-0 text-teal-700"></i><span>{{ $role }}</span></li>
                @endforeach
            </ul>
            <div class="mt-8 rounded-2xl bg-teal-50 p-6">
                <h3 class="font-display text-2xl">{{ $locale === 'pl' ? 'Zakwaterowanie i przygotowanie' : 'Accommodation & Preparation' }}</h3>
                <p class="mt-3 leading-7 text-gray-600">{{ $locale === 'pl' ? 'Wolontariusze mieszkają na Omenaa Sport & Art Campus, w Art Residence. Prosimy o potwierdzenie licencji, ubezpieczenia i zasad licencyjnych przed przyjazdem.' : 'Volunteers stay at Omenaa Sport & Art Campus / Art Residence. Confirm professional licensure, insurance, credentials, and Ghana practice requirements before travel.' }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-gray-100 bg-stone-50 p-6 sm:p-8">
            <h2 class="font-display text-3xl">{{ $locale === 'pl' ? 'Zgłoszenie wolontariatu' : 'Volunteer Inquiry' }}</h2>
            <form id="volunteer-form" class="mt-7 grid gap-5 sm:grid-cols-2" novalidate>
                @foreach ([
                    ['name', $locale === 'pl' ? 'Imię i nazwisko' : 'Name', 'text'],
                    ['email', 'Email', 'email'],
                    ['role', $locale === 'pl' ? 'Specjalność / Rola' : 'Specialty / Role', 'text'],
                    ['institution', $locale === 'pl' ? 'Instytucja' : 'Institution', 'text'],
                ] as [$field, $label, $type])
                    <div>
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input class="form-input" id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" required>
                    </div>
                @endforeach
                <div>
                    <label class="form-label" for="preferred-dates">{{ $locale === 'pl' ? 'Preferowane daty' : 'Preferred Dates' }}</label>
                    <input class="form-input" id="preferred-dates" name="preferred_dates" type="text" required placeholder="dd/mm/yyyy - dd/mm/yyyy">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="volunteer-message">{{ $locale === 'pl' ? 'Wiadomość' : 'Message' }}</label>
                    <textarea class="form-input min-h-32" id="volunteer-message" name="message" required></textarea>
                </div>
                <button class="sm:col-span-2 rounded-full bg-orange-500 px-6 py-4 font-bold text-white" type="submit">{{ $locale === 'pl' ? 'Wyślij zgłoszenie' : 'Send Inquiry' }}</button>
                <p id="volunteer-confirmation" class="hidden sm:col-span-2 rounded-xl bg-teal-50 p-4 font-bold text-teal-800" role="status">{{ $locale === 'pl' ? 'Dziękujemy. Zgłoszenie zostało przygotowane do wysyłki.' : 'Thank you. Your inquiry is ready and has been recorded for confirmation.' }}</p>
            </form>
        </div>
    </div>
</section>
@endsection
