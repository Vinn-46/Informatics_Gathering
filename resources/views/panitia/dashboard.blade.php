@extends('layouts.app')

@section('title', __('Panel Panitia'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">{{ __('Panel panitia') }}</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ __('Ringkasan & Rekap') }}</h1>
            </div>
            <a href="{{ route('panitia.export') }}" class="btn-primary hidden sm:inline-flex"><i data-lucide="download"
                    class="size-4 shrink-0"></i> {{ __('Unduh rekap (CSV)') }}</a>
        </div>

        @include('partials.panitia-nav', ['active' => 'dashboard'])

        {{-- Angka utama, masing-masing dengan pembandingnya --}}
        @php
            $percent = fn($count, $of) => $of > 0 ? round(($count / $of) * 100) . '%' : '0%';
        @endphp
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card stat-card">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Total peserta') }}</p>
                <p class="stat-value text-3xl font-bold text-slate-900">{{ $total }}</p>
                <p class="stat-note">
                    @if ($quota > 0)
                        {{ __(':percent dari kuota :quota', ['percent' => $percent($total, $quota), 'quota' => $quota]) }}
                    @else
                        {{ __('+:count dalam 7 hari', ['count' => $newThisWeek]) }}
                    @endif
                </p>
            </div>
            <a href="{{ route('panitia.peserta.index', ['status_data' => 'menunggu']) }}"
                class="card stat-card hover:border-amber-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Data menunggu verifikasi') }}
                </p>
                <p class="stat-value text-3xl font-bold text-amber-600">{{ $dataCounts['menunggu'] ?? 0 }}</p>
                <p class="stat-note">
                    {{ __(':percent dari :total peserta', ['percent' => $percent($dataCounts['menunggu'] ?? 0, $total), 'total' => $total]) }}
                </p>
            </a>
            <a href="{{ route('panitia.peserta.index', ['status_payment' => 'menunggu']) }}"
                class="card stat-card hover:border-amber-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    {{ __('Pembayaran menunggu verifikasi') }}</p>
                <p class="stat-value text-3xl font-bold text-amber-600">{{ $paymentCounts['menunggu'] ?? 0 }}</p>
                <p class="stat-note">
                    {{ __(':percent dari :total peserta', ['percent' => $percent($paymentCounts['menunggu'] ?? 0, $total), 'total' => $total]) }}
                </p>
            </a>
            <a href="{{ route('panitia.peserta.index', ['status_payment' => 'terverifikasi']) }}"
                class="card stat-card hover:border-emerald-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Pembayaran lunas') }}</p>
                <p class="stat-value text-3xl font-bold text-emerald-600">{{ $paymentCounts['terverifikasi'] ?? 0 }}</p>
                <p class="stat-note">
                    {{ __(':percent dari :total peserta', ['percent' => $percent($paymentCounts['terverifikasi'] ?? 0, $total), 'total' => $total]) }}
                </p>
            </a>
        </div>

        {{-- HP: tombol unduh berada di bawah card angka --}}
        <a href="{{ route('panitia.export') }}" class="btn-primary mt-4 sm:hidden"><i data-lucide="download"
                class="size-4 shrink-0"></i> {{ __('Unduh rekap (CSV)') }}</a>

        {{-- Rekap --}}
        <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <section class="card">
                <h2 class="font-semibold text-slate-900">{{ __('Status data') }}</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::DATA_STATUSES as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ __($label) }}</span><span
                                class="font-semibold">{{ $dataCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card">
                <h2 class="font-semibold text-slate-900">{{ __('Status pembayaran') }}</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::PAYMENT_STATUSES as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ __($label) }}</span><span
                                class="font-semibold">{{ $paymentCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card">
                <h2 class="font-semibold text-slate-900">{{ __('Pola makan') }}</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::DIETS as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ __($label) }}</span><span
                                class="font-semibold">{{ $dietCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card md:col-span-1">
                <h2 class="font-semibold text-slate-900">{{ __('Peserta per program studi') }}</h2>
                @if ($programCounts->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">{{ __('Belum ada peserta.') }}</p>
                @else
                    <div class="scroll-area is-fade mt-3" data-scroll-indicator>
                        <ul class="max-h-72 divide-y divide-slate-100 overflow-y-auto text-sm" tabindex="0">
                            @foreach ($programCounts as $row)
                                <li class="flex justify-between gap-4 py-2"><span>{{ $row->program_studi }}</span><span
                                        class="font-semibold">{{ $row->total }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            <section class="card md:col-span-1 lg:col-span-2">
                <h2 class="font-semibold text-slate-900">{{ __('Peserta dengan alergi') }} ({{ $allergyList->count() }})
                </h2>
                @if ($allergyList->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">{{ __('Tidak ada peserta yang mencantumkan alergi.') }}</p>
                @else
                    <div class="scroll-area is-fade mt-3" data-scroll-indicator>
                        <ul class="max-h-72 divide-y divide-slate-100 overflow-y-auto text-sm" tabindex="0">
                            @foreach ($allergyList as $p)
                                <li class="py-2">
                                    <a href="{{ route('panitia.peserta.show', $p) }}"
                                        class="font-medium text-indigo-600 hover:underline">{{ $p->user->name }}</a>
                                    <span class="text-slate-500">({{ $p->nrp }})</span>
                                    <p class="text-slate-700">{{ $p->alergi }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
