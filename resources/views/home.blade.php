@extends('layouts.app')

@section('title', config('event.nama'))

@section('content')
    {{-- Hero --}}
    <section
        class="flex min-h-[calc(100dvh-4rem)] items-center bg-linear-to-br from-indigo-700 via-indigo-600 to-sky-500 text-white">
        <div class="mx-auto w-full max-w-6xl px-4 py-10 text-center sm:px-6">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">{{ config('event.tanggal') }}</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-6xl">{{ config('event.nama') }}</h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-indigo-50">{{ config('event.tagline') }}</p>
            <p class="mt-2 text-indigo-100">{{ config('event.tempat') }}</p>

            <div class="btn-stack mx-auto mt-8 flex max-w-xs flex-wrap justify-center gap-3 sm:max-w-none">
                @auth
                    <a href="{{ auth()->user()->homeUrl() }}"
                        class="btn-hero inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                        <i data-lucide="layout-dashboard" class="mr-2 size-4"></i> Buka
                        {{ auth()->user()->isPanitia() ? 'panel panitia' : 'dashboard' }}
                    </a>
                @else
                    @if (!$closedReason)
                        <a href="{{ route('registration') }}"
                            class="btn-hero inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                            <i data-lucide="user-plus" class="mr-2 size-4"></i> Daftar sekarang
                        </a>
                    @endif
                    <a href="{{ route('login') }}"
                        class="btn-hero inline-flex items-center justify-center rounded-lg border border-white/60 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">
                        <i data-lucide="log-in" class="mr-2 size-4"></i> Sudah punya akun? Masuk
                    </a>
                @endauth
            </div>

            <p class="mt-4 text-sm font-medium text-indigo-100">
                @if ($closedReason)
                    {{ $closedReason }}
                @else
                    @if ($deadlineText)
                        Pendaftaran ditutup {{ $deadlineText }}.
                    @endif
                    @if ($remaining !== null)
                        Sisa kuota: {{ $remaining }} peserta.
                    @endif
                @endif
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-20 px-4 py-16 sm:px-6">

        @include('partials.flash')

        {{-- Tentang acara --}}
        <section id="tentang" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Tentang Acara</h2>
            <div class="mt-4 grid gap-4 lg:grid-cols-3">
                <div class="space-y-4 text-slate-600 lg:col-span-2">
                    @foreach (config('event.deskripsi') as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <dl class="space-y-4">
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500"><span
                                class="flex items-center gap-2"><i data-lucide="calendar" class="size-4 shrink-0"></i>
                                Tanggal</span></dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.tanggal') }}</dd>
                    </div>
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500"><span
                                class="flex items-center gap-2"><i data-lucide="map-pin" class="size-4 shrink-0"></i>
                                Tempat</span></dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.tempat') }}</dd>
                    </div>
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500"><span
                                class="flex items-center gap-2"><i data-lucide="wallet" class="size-4 shrink-0"></i> Biaya
                                pendaftaran</span></dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.payment.biaya') }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Timeline --}}
        <section id="timeline" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Timeline Acara</h2>
            <p class="mt-1 text-sm text-slate-500">Jadwal dapat berubah sewaktu-waktu. Cek halaman ini atau dashboard Anda
                untuk pembaruan.</p>
            <div class="mt-6">
                @include('partials.timeline', ['timelines' => $timelines])
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Pertanyaan yang Sering Diajukan</h2>
            <div class="mt-6 space-y-4">
                @foreach (config('event.faq') as $faq)
                    <details class="rounded-xl border border-slate-200 bg-white px-4 transition-shadow hover:shadow-sm"
                        data-accordion>
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-semibold text-slate-900">
                            {{ $faq['tanya'] }}
                            <span class="faq-icon shrink-0 text-indigo-600"><i data-lucide="plus" class="size-5"></i></span>
                        </summary>
                        <p class="pb-4 text-sm text-slate-600">{{ $faq['jawab'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- Contact person --}}
        <section id="kontak" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Contact Person</h2>
            <p class="mt-1 text-sm text-slate-500">Ada pertanyaan? Hubungi panitia lewat WhatsApp.</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('event.kontak') as $contact)
                    <div class="card">
                        <p class="font-semibold text-slate-900">{{ $contact['nama'] }}</p>
                        <p class="text-sm text-slate-500">{{ $contact['peran'] }}</p>
                        <a href="https://wa.me/{{ $contact['no_wa'] }}" target="_blank" rel="noopener noreferrer"
                            class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:underline">
                            <i data-lucide="message-circle" class="mr-1.5 size-4"></i> Chat WhatsApp
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Ajakan mendaftar --}}
        @if (!auth()->check() && !$closedReason)
            <section class="rounded-2xl bg-indigo-600 px-6 py-10 text-center text-white">
                <h2 class="text-2xl font-bold">Siap bergabung?</h2>
                <p class="mt-2 text-indigo-100">Pendaftaran hanya butuh dua langkah: isi data diri, lalu unggah bukti
                    pembayaran.</p>
                <a href="{{ route('registration') }}"
                    class="mt-6 inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                    <i data-lucide="user-plus" class="mr-2 size-4"></i> Daftar sekarang
                </a>
            </section>
        @endif
    </div>
@endsection
