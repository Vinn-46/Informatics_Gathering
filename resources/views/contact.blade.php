@extends('layouts.app')

@section('title', __('Kontak') . ' - ' . config('event.nama'))

@section('content')
    @php
        // Bisa diubah lewat 'peta' di config/event.php; nilai di sini dipakai kalau belum diisi
        $place = config('event.peta.nama', 'Ubaya Training Center');
        $address = config('event.peta.alamat', 'Jl. Udayana, Tamiajeng, Trawas, Mojokerto, Jawa Timur');
        $query = urlencode($place . ', ' . $address);
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-slate-900">{{ __('Kontak') }}</h1>
            <p class="mt-2 text-slate-500">{{ __('Informasi lebih lanjut tentang :name', ['name' => config('event.nama')]) }}
            </p>
        </div>

        <div class="mt-8 grid items-start gap-4 lg:grid-cols-5">
            <div class="space-y-4 lg:col-span-2">
                <section class="card">
                    <h2 class="text-lg font-semibold text-slate-900">Contact Person</h2>
                    <ul class="mt-2 divide-y divide-slate-100">
                        @foreach (config('event.kontak') as $contact)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-900">{{ $contact['nama'] }}</p>
                                    <p class="text-sm text-slate-500">{{ __($contact['peran']) }}</p>
                                </div>
                                <a href="https://wa.me/{{ $contact['no_wa'] }}" target="_blank" rel="noopener noreferrer"
                                    class="btn-secondary btn-inline shrink-0"><i data-lucide="message-circle"
                                        class="size-4 shrink-0"></i> WhatsApp</a>
                            </li>
                        @endforeach
                    </ul>
                </section>

                @if (config('event.sosial'))
                    <section class="card">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('Media Sosial') }}</h2>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach (config('event.sosial') as $name => $url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                        class="footer-link"><i data-lucide="external-link" class="size-4 shrink-0"></i>
                                        {{ $name }}</a></li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <section class="card lg:col-span-3">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('Lokasi') }}</h2>
                <p class="with-icon mt-2 text-sm text-slate-600"><i data-lucide="map-pin"></i>
                    <span><strong>{{ $place }}</strong><br>{{ $address }}</span></p>

                <div class="mt-4 aspect-square overflow-hidden rounded-xl border border-slate-200 sm:aspect-video">
                    <iframe class="size-full"
                        src="https://maps.google.com/maps?q={{ $query }}&z=15&hl={{ app()->getLocale() }}&output=embed"
                        title="{{ __('Peta :place', ['place' => $place]) }}" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query={{ $query }}" target="_blank"
                    rel="noopener noreferrer" class="btn-secondary mt-4"><i data-lucide="external-link"
                        class="size-4 shrink-0"></i> {{ __('Buka di Google Maps') }}</a>
            </section>
        </div>
    </div>
@endsection
