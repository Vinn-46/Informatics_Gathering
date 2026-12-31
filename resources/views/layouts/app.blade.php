<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('event.nama'))</title>
    @include('partials.theme')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        // Urutan halaman, untuk menentukan arah animasi: angka naik = geser maju, turun = mundur
        $pageOrder = match (true) {
            request()->routeIs('home') => 0,
            request()->routeIs('faq') => 0.3,
            request()->routeIs('contact') => 0.6,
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
                class="brand-font brand-color line-clamp-2 min-w-0 leading-tight text-[length:clamp(0.875rem,4.5vw,1.125rem)]">{{ config('event.nama') }}</a>

            @php
                $onHome = request()->routeIs('home');
                // Halaman umum: beranda, FAQ, dan Kontak memakai menu yang sama
                $public = request()->routeIs('home', 'faq', 'contact');
                $base = $onHome ? '' : route('home');
                $links = ($onHome ? [] : [['Home', route('home'), false]]) + [
                    1 => [__('Tentang'), $base . '#tentang', false],
                    2 => ['Timeline', $base . '#timeline', false],
                    3 => ['FAQ', route('faq'), request()->routeIs('faq')],
                    4 => [__('Kontak'), route('contact'), request()->routeIs('contact')],
                ];
            @endphp

            <nav class="flex shrink-0 items-center gap-2 text-sm font-medium sm:gap-3">
                @if ($public)
                    @foreach ($links as [$label, $url, $active])
                        <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                            class="hidden px-2 transition-colors hover:text-indigo-700 md:inline {{ $active ? 'font-semibold text-indigo-700' : 'text-slate-600' }}">{{ $label }}</a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}"
                        class="inline-flex h-9 items-center gap-2 rounded-lg px-3 text-slate-600 transition-colors hover:bg-slate-100 hover:text-indigo-700">
                        <i data-lucide="house" class="size-4 shrink-0"></i>
                        <span class="sr-only sm:not-sr-only">Home</span>
                    </a>
                @endif

                @include('partials.account-menu')

                @if ($public)
                    <div class="md:hidden" data-dropdown>
                        <button type="button" class="btn-secondary nav-btn" data-dropdown-button aria-expanded="false"
                            aria-controls="mobile-menu" aria-label="{{ __('Menu halaman') }}">
                            <i data-lucide="menu" class="icon-closed size-5"></i>
                            <i data-lucide="x" class="icon-open size-5"></i>
                        </button>
                        <div id="mobile-menu" class="dropdown-panel inset-x-4" data-dropdown-panel>
                            @foreach ($links as [$label, $url, $active])
                                <a href="{{ $url }}"
                                    class="menu-item {{ $active ? 'bg-slate-100 font-semibold' : '' }}">{{ $label }}</a>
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
        {{-- Di halaman umum footer diperluas --}}
        @if ($public)
            <div
                class="mx-auto grid max-w-6xl gap-8 border-b border-slate-100 px-4 py-10 text-sm sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <p class="brand-font brand-color text-lg">{{ config('event.nama') }}</p>
                    <p class="mt-2 max-w-sm text-slate-500">{{ __(config('event.tagline')) }}</p>
                </div>

                <div>
                    <p class="footer-title">Menu</p>
                    <ul class="space-y-2">
                        @foreach ($links as [$label, $url])
                            <li><a href="{{ $url }}" class="footer-link">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <p class="footer-title">{{ __('Akun') }}</p>
                    <ul class="space-y-2">
                        @auth
                            <li><a href="{{ auth()->user()->homeUrl() }}" class="footer-link">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('registration') }}" class="footer-link">{{ __('Daftar') }}</a></li>
                            <li><a href="{{ route('login') }}" class="footer-link">{{ __('Masuk') }}</a></li>
                        @endauth
                    </ul>
                </div>

                @if (config('event.sosial'))
                    <div>
                        <p class="footer-title">{{ __('Ikuti Kami') }}</p>
                        <ul class="space-y-2">
                            @foreach (config('event.sosial') as $name => $url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                        class="footer-link">{{ $name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (config('event.sponsor'))
                    <div>
                        <p class="footer-title">Sponsor</p>
                        <div class="flex flex-wrap items-center gap-4">
                            @foreach (config('event.sponsor') as $sponsor)
                                <img src="{{ asset($sponsor['logo']) }}" alt="{{ $sponsor['nama'] }}"
                                    class="h-10 w-auto" loading="lazy">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- jarak bawah ekstra supaya teks tidak tertutup tombol Pengaturan --}}
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 pt-6 pb-20 text-center text-sm text-slate-500 sm:flex-row sm:px-6 xl:pb-6">
            <p>&copy; {{ date('Y') }} {{ config('event.nama') }}. {{ __('Seluruh hak cipta dilindungi.') }}</p>
            <p>{{ __(config('event.tanggal')) }} &middot; {{ __(config('event.tempat')) }}</p>
        </div>
    </footer>

    @include('partials.settings')
</body>

</html>
