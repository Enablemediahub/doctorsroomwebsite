@php
    use App\Support\Clinic;
    $locale = Clinic::locale();
    $copy = config("translations.$locale");
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F766E">
    <meta name="description" content="@yield('meta_description', 'Free pediatric healthcare at Omenaa Sport & Art Campus near Tema, Ghana.')">
    <title>@yield('title', 'DOCTOR\'S ROOM') | DOCTOR'S ROOM</title>
    <link rel="icon" type="image/png" href="{{ asset('doctors-room-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-gray-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-white focus:px-4 focus:py-2">Skip to content</a>
    @include('partials.header', compact('locale', 'copy'))

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer', compact('locale', 'copy'))
</body>
</html>
