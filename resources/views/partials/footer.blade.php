<footer class="bg-gray-900 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div>
            <div class="flex items-center gap-3">
                <img class="h-12 w-12 shrink-0 object-contain" src="{{ asset('doctors-room-logo.png') }}" alt="">
                <p class="font-display text-2xl">DOCTOR'S ROOM</p>
            </div>
            <p class="mt-4 max-w-xs text-sm leading-7 text-gray-300">{{ $copy['footer.summary'] }}</p>
            <a class="mt-5 inline-block text-sm font-bold text-teal-300 hover:text-white" href="https://omenaafoundation.com/en/" target="_blank" rel="noopener noreferrer">An Initiative of Omenaa Foundation</a>
        </div>
        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">{{ $copy['footer.quick'] }}</h2>
            <nav class="mt-5 flex flex-col gap-3 text-sm text-gray-300" aria-label="Footer quick links">
                <a class="hover:text-white" href="{{ route('about') }}">{{ $copy['nav.about'] }}</a>
                <a class="hover:text-white" href="/services">{{ $copy['nav.services'] }}</a>
                <a class="hover:text-white" href="/volunteering">{{ $copy['nav.volunteering'] }}</a>
                <a class="hover:text-white" href="/impact">{{ $copy['nav.impact'] }}</a>
                <a class="hover:text-white" href="/news">{{ $copy['nav.news'] }}</a>
            </nav>
        </div>
        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">{{ $copy['footer.campus'] }}</h2>
            <address class="mt-5 not-italic text-sm leading-7 text-gray-300">
                Omenaa Sport &amp; Art Campus<br>
                Community Center<br>
                Near Tema, Ghana
                <div class="mt-4 flex flex-col">
                    <a class="hover:text-white" href="tel:+233202411155">0202411155</a>
                    <a class="hover:text-white" href="tel:+233204686798">0204686798</a>
                    <a class="hover:text-white" href="mailto:info@doctorsroom.com">info@doctorsroom.com</a>
                </div>
                <p class="mt-4"><strong class="text-white">{{ $copy['footer.hours'] }}:</strong><br>{{ $copy['footer.hours_value'] }}</p>
            </address>
        </div>
        <div>
            <h2 class="text-sm font-bold uppercase tracking-wider">{{ $copy['footer.updates'] }}</h2>
            <form class="mt-5 flex" action="#" method="post">
                <label class="sr-only" for="footer-email">{{ $copy['footer.email_placeholder'] }}</label>
                <input id="footer-email" name="email" type="email" required placeholder="{{ $copy['footer.email_placeholder'] }}" class="min-w-0 flex-1 rounded-l-md border border-gray-700 bg-gray-800 px-3 py-3 text-sm text-white placeholder:text-gray-400">
                <button type="submit" class="rounded-r-md bg-orange-500 px-4 text-sm font-bold text-white">{{ $copy['footer.subscribe'] }}</button>
            </form>
            <a class="mt-5 inline-block text-sm font-bold text-teal-300 hover:text-white" href="/staff">{{ $copy['nav.staff'] }}</a>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-5 text-xs text-gray-400 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <span>&copy; {{ date('Y') }} {{ $copy['footer.copyright'] }}</span>
                <a class="hover:text-white" href="/privacy">Privacy Policy</a>
                <a class="hover:text-white" href="/safeguarding">Safeguarding</a>
            </div>
            <p class="md:text-right">Designed and Developed by <a class="font-semibold text-gray-300 transition hover:text-white" href="{{ route('superadmin.login') }}">DALE QUIST</a> [Enabl Technologies]</p>
        </div>
    </div>
</footer>
