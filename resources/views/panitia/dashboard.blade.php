@extends('layouts.app')

@section('title', 'Panel Panitia')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Panel panitia</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-900">Ringkasan & Rekap</h1>
            </div>
            <a href="{{ route('panitia.export') }}" class="btn-primary hidden sm:inline-flex"><i data-lucide="download"
                    class="size-4 shrink-0"></i> Unduh rekap (CSV)</a>
        </div>

        @include('partials.panitia-nav', ['active' => 'dashboard'])

        {{-- Angka utama --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="card stat-card">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total peserta</p>
                <p class="stat-value text-3xl font-bold text-slate-900">{{ $total }}</p>
            </div>
            <a href="{{ route('panitia.peserta.index', ['status_data' => 'menunggu']) }}"
                class="card stat-card hover:border-amber-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Data menunggu verifikasi</p>
                <p class="stat-value text-3xl font-bold text-amber-600">{{ $dataCounts['menunggu'] ?? 0 }}</p>
            </a>
            <a href="{{ route('panitia.peserta.index', ['status_payment' => 'menunggu']) }}"
                class="card stat-card hover:border-amber-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran menunggu verifikasi</p>
                <p class="stat-value text-3xl font-bold text-amber-600">{{ $paymentCounts['menunggu'] ?? 0 }}</p>
            </a>
            <a href="{{ route('panitia.peserta.index', ['status_payment' => 'terverifikasi']) }}"
                class="card stat-card hover:border-emerald-300">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran lunas</p>
                <p class="stat-value text-3xl font-bold text-emerald-600">{{ $paymentCounts['terverifikasi'] ?? 0 }}</p>
            </a>
        </div>

        {{-- HP: tombol unduh berada di bawah card angka --}}
        <a href="{{ route('panitia.export') }}" class="btn-primary mt-4 sm:hidden"><i data-lucide="download"
                class="size-4 shrink-0"></i> Unduh rekap (CSV)</a>

        {{-- Rekap --}}
        <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <section class="card">
                <h2 class="font-semibold text-slate-900">Status data</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::DATA_STATUSES as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ $label }}</span><span
                                class="font-semibold">{{ $dataCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card">
                <h2 class="font-semibold text-slate-900">Status pembayaran</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::PAYMENT_STATUSES as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ $label }}</span><span
                                class="font-semibold">{{ $paymentCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card">
                <h2 class="font-semibold text-slate-900">Pola makan</h2>
                <ul class="mt-3 divide-y divide-slate-100 text-sm">
                    @foreach (\App\Models\Peserta::DIETS as $key => $label)
                        <li class="flex justify-between py-2"><span>{{ $label }}</span><span
                                class="font-semibold">{{ $dietCounts[$key] ?? 0 }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section class="card md:col-span-1">
                <h2 class="font-semibold text-slate-900">Peserta per program studi</h2>
                @if ($programCounts->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">Belum ada peserta.</p>
                @else
                    <ul class="mt-3 max-h-72 divide-y divide-slate-100 overflow-y-auto text-sm">
                        @foreach ($programCounts as $row)
                            <li class="flex justify-between gap-4 py-2"><span>{{ $row->program_studi }}</span><span
                                    class="font-semibold">{{ $row->total }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="card md:col-span-1 lg:col-span-2">
                <h2 class="font-semibold text-slate-900">Peserta dengan alergi ({{ $allergyList->count() }})</h2>
                @if ($allergyList->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">Tidak ada peserta yang mencantumkan alergi.</p>
                @else
                    <ul class="mt-3 max-h-72 divide-y divide-slate-100 overflow-y-auto text-sm">
                        @foreach ($allergyList as $p)
                            <li class="py-2">
                                <a href="{{ route('panitia.peserta.show', $p) }}"
                                    class="font-medium text-indigo-600 hover:underline">{{ $p->user->name }}</a>
                                <span class="text-slate-500">({{ $p->nrp }})</span>
                                <p class="text-slate-700">{{ $p->alergi }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
