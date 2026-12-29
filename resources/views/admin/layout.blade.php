<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F766E">
    <title>@yield('title', 'Admin') | DOCTOR'S ROOM</title>
    <link rel="icon" type="image/png" href="{{ asset('doctors-room-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-gray-900 antialiased">
    @yield('content')
</body>
</html>
