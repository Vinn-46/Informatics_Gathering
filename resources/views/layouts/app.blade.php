<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('event.nama'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        // Urutan halaman, untuk menentukan arah animasi: angka naik = geser maju, turun = mundur
        $pageOrder = match (true) {
            request()->routeIs('home') => 0,
            request()->routeIs('login') => 1,
            request()->routeIs('registration') => 2,
            request()->routeIs('payment.show') => 3,
            request()->routeIs('dashboard', 'panitia.dashboard') => 4,
            request()->routeIs('peserta.data.edit', 'panitia.peserta.index') => 5,
            request()->routeIs('panitia.peserta.show') => 5.5,
            request()->routeIs('panitia.event-settings') => 6,
            request()->routeIs('panitia.timeline.edit') => 6.5,
            default => 7,
        };
    @endphp
    {{-- Ditulis langsung di <head> supaya berjalan sebelum halaman digambar --}}
    <script>
        (() => {
            const apply = () => {
                const current = {{ $pageOrder }};
                let direction = 'none';
                try {
                    const previous = sessionStorage.getItem('pageOrder');
                    if (previous !== null && Number(previous) !== current) {
                        direction = current > Number(previous) ? 'forward' : 'back';
                    }
                    sessionStorage.setItem('pageOrder', current);
                } catch {}
                document.documentElement.dataset.direction = direction;
            };
            // pagereveal juga jalan saat menekan tombol Back
            if ('onpagereveal' in window) addEventListener('pagereveal', apply);
            else apply();
        })();
    </script>
</head>

<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}"
                class="truncate text-lg font-bold text-indigo-700">{{ config('event.nama') }}</a>

            @php
                $onHome = request()->routeIs('home');
                $sections = ['timeline' => 'Timeline', 'faq' => 'FAQ', 'kontak' => 'Kontak'];
            @endphp

            <nav class="flex shrink-0 items-center gap-2 text-sm font-medium sm:gap-3">
                @if ($onHome)
                    @foreach ($sections as $anchor => $label)
                        <a href="#{{ $anchor }}"
                            class="hidden px-2 text-slate-600 transition-colors hover:text-indigo-700 md:inline">{{ $label }}</a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}"
                        class="inline-flex h-9 items-center gap-2 rounded-lg px-3 text-slate-600 transition-colors hover:bg-slate-100 hover:text-indigo-700">
                        <i data-lucide="house" class="size-4 shrink-0"></i>
                        <span class="sr-only sm:not-sr-only">Home</span>
                    </a>
                @endif

                @include('partials.account-menu')

                @if ($onHome)
                    <div class="md:hidden" data-dropdown>
                        <button type="button" class="btn-secondary nav-btn" data-dropdown-button aria-expanded="false"
                            aria-controls="mobile-menu" aria-label="Menu halaman">
                            <i data-lucide="menu" class="icon-closed size-5"></i>
                            <i data-lucide="x" class="icon-open size-5"></i>
                        </button>
                        <div id="mobile-menu" class="dropdown-panel inset-x-4" data-dropdown-panel>
                            @foreach ($sections as $anchor => $label)
                                <a href="#{{ $anchor }}" class="menu-item">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-6 text-center text-sm text-slate-500 sm:flex-row sm:px-6">
            <p>&copy; {{ date('Y') }} {{ config('event.nama') }}. Seluruh hak cipta dilindungi.</p>
            <p>{{ config('event.tanggal') }} &middot; {{ config('event.tempat') }}</p>
        </div>
    </footer>
</body>

</html>
