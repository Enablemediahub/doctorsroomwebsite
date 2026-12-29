@extends('admin.layout')

@section('title', $role === 'superadmin' ? 'Superadmin sign in' : 'Admin sign in')

@section('content')
<main class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-3" aria-label="Return to DOCTOR'S ROOM home">
            <img class="h-12 w-12 shrink-0 object-contain" src="{{ asset('doctors-room-logo.png') }}" alt="">
            <span class="text-lg font-extrabold tracking-tight text-gray-900">DOCTOR'S ROOM</span>
        </a>

        <section class="rounded-3xl border border-gray-100 bg-white p-7 shadow-[0_20px_60px_rgba(17,24,39,.08)] sm:p-9">
            <p class="section-kicker">Secure portal</p>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                {{ $role === 'superadmin' ? 'Superadmin sign in' : 'Admin sign in' }}
            </h1>
            <p class="mt-3 leading-7 text-gray-600">Sign in with your assigned email and password to manage the homepage slides.</p>

            <form class="mt-8 space-y-5" method="POST" action="{{ route($role.'.authenticate') }}">
                @csrf
                <div>
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-input @error('email') invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $defaultEmail) }}" autocomplete="username" required>
                    @error('email')
                        <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="password">Password</label>
                    <div class="relative">
                        <input class="form-input pr-20 @error('password') invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required autofocus>
                        <button class="absolute inset-y-0 right-3 my-auto h-10 rounded-lg px-3 text-sm font-bold text-teal-700 transition hover:bg-teal-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700" type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false">Show</button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <button class="w-full rounded-full bg-teal-700 px-5 py-3.5 font-bold text-white transition hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700" type="submit">
                    Sign in
                </button>
            </form>

            <a class="mt-6 inline-flex text-sm font-semibold text-gray-600 hover:text-teal-700" href="{{ route('home') }}">Return to website</a>
        </section>
    </div>
</main>
@endsection
