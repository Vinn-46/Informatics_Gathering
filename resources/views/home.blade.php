@extends('layouts.app')

@section('title', config('event.nama'))

@section('content')
    {{-- Hero --}}
    <section class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-sky-500 text-white">
        <div class="mx-auto max-w-6xl px-4 py-20 text-center sm:px-6 sm:py-28">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">{{ config('event.tanggal') }}</p>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-6xl">{{ config('event.nama') }}</h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-indigo-50">{{ config('event.tagline') }}</p>
            <p class="mt-2 text-indigo-100">{{ config('event.tempat') }}</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ auth()->user()->homeUrl() }}"
                        class="inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                        Buka {{ auth()->user()->isPanitia() ? 'panel panitia' : 'dashboard' }}
                    </a>
                @else
                    <a href="{{ route('registration') }}"
                        class="inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                        Daftar sekarang
                    </a>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center rounded-lg border border-white/60 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">
                        Sudah punya akun? Masuk
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-20 px-4 py-16 sm:px-6">

        @include('partials.flash')

        {{-- Tentang acara --}}
        <section id="tentang" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Tentang Acara</h2>
            <div class="mt-4 grid gap-8 lg:grid-cols-3">
                <div class="space-y-4 text-slate-600 lg:col-span-2">
                    @foreach (config('event.deskripsi') as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <dl class="space-y-4">
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.tanggal') }}</dd>
                    </div>
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tempat</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.tempat') }}</dd>
                    </div>
                    <div class="card">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Biaya pendaftaran</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ config('event.payment.biaya') }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Timeline --}}
        <section id="timeline" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Timeline Acara</h2>
            <p class="mt-1 text-sm text-slate-500">Jadwal dapat berubah sewaktu-waktu. Cek halaman ini atau dashboard Anda untuk pembaruan.</p>
            <div class="mt-6">
                @include('partials.timeline', ['timelines' => $timelines])
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="scroll-mt-20">
            <h2 class="text-2xl font-bold text-slate-900">Pertanyaan yang Sering Diajukan</h2>
            <div class="mt-6 space-y-3">
                @foreach (config('event.faq') as $faq)
                    <details class="group rounded-xl border border-slate-200 bg-white p-4 open:shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                            {{ $faq['tanya'] }}
                            <span class="inline-block text-xl leading-none text-indigo-600 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-600">{{ $faq['jawab'] }}</p>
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
                            Chat WhatsApp &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Ajakan mendaftar --}}
        @guest
            <section class="rounded-2xl bg-indigo-600 px-6 py-10 text-center text-white">
                <h2 class="text-2xl font-bold">Siap bergabung?</h2>
                <p class="mt-2 text-indigo-100">Pendaftaran hanya butuh dua langkah: isi data diri, lalu unggah bukti pembayaran.</p>
                <a href="{{ route('registration') }}"
                    class="mt-6 inline-flex items-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                    Daftar sekarang
                </a>
            </section>
        @endguest
    </div>
@endsection