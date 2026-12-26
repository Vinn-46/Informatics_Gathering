<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('event.nama'))</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="truncate text-lg font-bold text-indigo-700">{{ config('event.nama') }}</a>

            <nav class="flex items-center gap-2 text-sm font-medium sm:gap-3">
                @guest
                    <a href="{{ route('home') }}#timeline" class="hidden px-2 text-slate-600 hover:text-slate-900 md:inline">Timeline</a>
                    <a href="{{ route('home') }}#faq" class="hidden px-2 text-slate-600 hover:text-slate-900 md:inline">FAQ</a>
                    <a href="{{ route('home') }}#kontak" class="hidden px-2 text-slate-600 hover:text-slate-900 md:inline">Kontak</a>
                    <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                    <a href="{{ route('registration') }}" class="btn-primary">Daftar</a>
                @endguest

                @auth
                    <a href="{{ auth()->user()->homeUrl() }}" class="btn-secondary">
                        {{ auth()->user()->isPanitia() ? 'Panel Panitia' : 'Dashboard' }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-danger">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:px-6">
            <p>&copy; {{ date('Y') }} {{ config('event.nama') }}. Seluruh hak cipta dilindungi.</p>
            <p>{{ config('event.tanggal') }} &middot; {{ config('event.tempat') }}</p>
        </div>
    </footer>
</body>
</html>