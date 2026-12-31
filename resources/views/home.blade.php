@extends('layouts.app')

@section('title', config('event.nama'))

@section('content')
    {{-- Hero --}}
    <section
        class="flex min-h-[calc(100dvh-4rem)] items-center bg-gradient-to-br from-indigo-700 via-indigo-600 to-sky-500 text-white">
        <div class="mx-auto w-full max-w-6xl px-4 py-10 text-center sm:px-6">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">{{ __(config('event.tanggal')) }}</p>
            <h1 class="brand-font mt-3 text-4xl sm:text-6xl">{{ config('event.nama') }}</h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-indigo-50">{{ __(config('event.tagline')) }}</p>
            <p class="mt-2 text-indigo-100">{{ __(config('event.tempat')) }}</p>

            {{-- Tombol dan kartu Buku Panduan berbagi satu lebar --}}
            <div class="mx-auto mt-8 w-full max-w-xs sm:max-w-xl">
                <div class="btn-stack flex flex-wrap justify-center gap-3 sm:*:flex-1">
                    @auth
                        <a href="{{ auth()->user()->homeUrl() }}"
                            class="btn-hero inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                            <i data-lucide="layout-dashboard" class="mr-2 size-4"></i>
                            {{ auth()->user()->isPanitia() ? __('Buka panel panitia') : __('Buka dashboard') }}
                        </a>
                    @else
                        @if (!$closedReason)
                            <a href="{{ route('registration') }}"
                                class="btn-hero inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                                <i data-lucide="user-plus" class="mr-2 size-4"></i> {{ __('Daftar sekarang') }}
                            </a>
                        @endif
                        <a href="{{ route('login') }}"
                            class="btn-hero inline-flex items-center justify-center rounded-lg border border-white/60 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">
                            <i data-lucide="log-in" class="mr-2 size-4"></i> {{ __('Sudah punya akun? Masuk') }}
                        </a>
                    @endauth
                </div>

                <p class="mt-4 text-sm font-medium text-indigo-100">
                    @if ($closedReason)
                        {{ $closedReason }}
                    @else
                        @if ($deadlineText)
                            {{ __('Pendaftaran ditutup :date.', ['date' => $deadlineText]) }}
                        @endif
                        @if ($remaining !== null)
                            {{ __('Sisa kuota: :count peserta.', ['count' => $remaining]) }}
                        @endif
                    @endif
                </p>

                {{-- Kartu guide book --}}
                <div class="card mt-8 flex flex-col items-center gap-3 text-center text-slate-800 sm:flex-row sm:text-left">
                    <span class="grid size-12 shrink-0 place-items-center rounded-lg bg-indigo-50 text-indigo-600"><i
                            data-lucide="file-text" class="size-6"></i></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-900">{{ __('Buku Panduan') }}</p>
                        <p class="text-sm text-slate-500">{{ $guidebook['info'] }}</p>
                    </div>
                    @if ($guidebook['url'])
                        <a href="{{ $guidebook['url'] }}" class="btn-primary shrink-0"><i data-lucide="download"
                                class="size-4 shrink-0"></i> {{ $guidebook['label'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-20 px-4 py-16 sm:px-6">

        @include('partials.flash')

        {{-- Info singkat: langsung terlihat setelah hero --}}
        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach ([['calendar', __('Tanggal'), __(config('event.tanggal'))], ['map-pin', __('Tempat'), __(config('event.tempat'))], ['wallet', __('Biaya pendaftaran'), config('event.payment.biaya')]] as [$icon, $label, $value])
                <div class="card flex items-center gap-4 sm:flex-col sm:text-center">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-indigo-50 text-indigo-600"><i
                            data-lucide="{{ $icon }}" class="size-6"></i></span>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $value }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>

        {{-- Tentang acara, dengan galeri di sebelahnya --}}
        @php
            $photos = config('event.galeri', []);
            $video = config('event.video');
        @endphp
        <section id="tentang"
            class="grid scroll-mt-20 items-start gap-8 {{ $photos || $video ? 'lg:grid-cols-2' : '' }}">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ __('Tentang Acara') }}</h2>
                <div class="mt-4 space-y-4 text-slate-600">
                    @foreach (config('event.deskripsi') as $paragraph)
                        <p>{{ __($paragraph) }}</p>
                    @endforeach
                </div>
            </div>

            @if ($photos || $video)
                <div class="min-w-0 space-y-4">
                    @if ($photos)
                        <div data-scroller>
                            <ul class="gallery-track" data-track tabindex="0" aria-label="{{ __('Galeri foto') }}">
                                @foreach ($photos as $photo)
                                    <li class="gallery-slide">
                                        @if ($photo['gambar'])
                                            <img src="{{ asset($photo['gambar']) }}" alt="{{ __($photo['judul']) }}"
                                                loading="lazy">
                                        @else
                                            <span class="flex flex-col items-center gap-2"><i data-lucide="image"
                                                    class="size-8"></i> {{ __($photo['judul']) }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <div class="timeline-nav mt-3 justify-end" data-scroll-nav hidden>
                                <button type="button" class="scroll-button" data-scroll="-1"
                                    aria-label="{{ __('Foto sebelumnya') }}"><i data-lucide="chevron-left"
                                        class="size-4"></i></button>
                                <button type="button" class="scroll-button" data-scroll="1"
                                    aria-label="{{ __('Foto berikutnya') }}"><i data-lucide="chevron-right"
                                        class="size-4"></i></button>
                            </div>
                        </div>
                    @endif

                    @if ($video)
                        <div class="aspect-video overflow-hidden rounded-2xl border border-slate-200 bg-slate-900">
                            <iframe class="size-full" src="https://www.youtube-nocookie.com/embed/{{ $video }}"
                                title="Video {{ config('event.nama') }}" loading="lazy"
                                allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    @endif
                </div>
            @endif
        </section>

        {{-- Timeline --}}
        <section id="timeline" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">{{ __('Timeline Acara') }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ __('Jadwal dapat berubah sewaktu-waktu. Cek halaman ini atau dashboard Anda untuk pembaruan.') }}</p>
            <div class="mt-6">
                @include('partials.timeline', ['timelines' => $timelines])
            </div>
        </section>

        {{-- Ajakan mendaftar --}}
        @if (!auth()->check() && !$closedReason)
            <section class="rounded-2xl bg-indigo-600 px-6 py-10 text-center text-white">
                <h2 class="text-2xl font-bold">{{ __('Siap bergabung?') }}</h2>
                <p class="mt-2 text-indigo-100">
                    {{ __('Pendaftaran hanya butuh dua langkah: isi data diri, lalu unggah bukti pembayaran.') }}</p>
                <a href="{{ route('registration') }}"
                    class="mt-6 inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                    <i data-lucide="user-plus" class="mr-2 size-4"></i> {{ __('Daftar sekarang') }}
                </a>
            </section>
        @endif
    </div>
@endsection
