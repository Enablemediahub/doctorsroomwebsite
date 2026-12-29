<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F766E">
    <title>@yield('title', 'Dashboard') | DOCTOR'S ROOM</title>
    <link rel="icon" type="image/png" href="{{ asset('doctors-room-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-gray-900 antialiased">
    <div class="min-h-screen lg:flex">
        @include('admin.partials.sidebar', ['role' => $role, 'pages' => $pages, 'selectedPage' => $selectedPage])

        <div class="min-w-0 flex-1 lg:ml-72">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-gray-200 bg-white/90 px-4 backdrop-blur sm:px-8">
                <p class="text-sm font-semibold capitalize text-gray-600">{{ $role }} portal</p>
                <form method="POST" action="{{ route($role.'.logout') }}">
                    @csrf
                    <button class="rounded-full border border-gray-200 px-4 py-2 text-sm font-bold text-gray-700 transition hover:border-gray-400 hover:text-gray-950" type="submit">Sign out</button>
                </form>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-8 sm:py-10">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
