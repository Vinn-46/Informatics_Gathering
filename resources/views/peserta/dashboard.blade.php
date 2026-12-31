@extends('layouts.app')

@section('title', __('Dashboard Peserta'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">{{ __('Dashboard peserta') }}</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ __('Halo, :name', ['name' => auth()->user()->name]) }}</h1>
            <p class="mt-1 text-slate-500">{{ $peserta->nrp }} &middot; {{ $peserta->program_studi }}</p>
        </div>

        {{-- Tiga kartu status --}}
        <div class="grid gap-4 md:grid-cols-3">

            <div class="card">
                <h2 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-slate-500"><i
                        data-lucide="user-check" class="size-4 shrink-0"></i> {{ __('Verifikasi data') }}</h2>
                <div class="mt-3">
                    @include('partials.status-badge', [
                        'status' => $peserta->status_data,
                        'label' => $peserta->dataStatusLabel(),
                    ])
                </div>

                @if ($peserta->status_data === 'ditolak' && $peserta->notes_data)
                    <p class="mt-3 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-800">
                        <span class="font-semibold">{{ __('Catatan panitia:') }}</span> {{ $peserta->notes_data }}
                    </p>
                @endif

                @if ($peserta->status_data !== 'terverifikasi')
                    <a href="{{ route('peserta.data.edit') }}"
                        class="mt-4 inline-block text-sm font-semibold text-indigo-600 hover:underline">
                        {{ $peserta->status_data === 'ditolak' ? __('Perbaiki data') : __('Ubah data') }} <i
                            data-lucide="arrow-right" class="inline size-4"></i>
                    </a>
                @endif
            </div>

            <div class="card">
                <h2 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-slate-500"><i
                        data-lucide="wallet" class="size-4 shrink-0"></i> {{ __('Status pembayaran') }}</h2>
                <div class="mt-3">
                    @include('partials.status-badge', [
                        'status' => $peserta->status_payment,
                        'label' => $peserta->paymentStatusLabel(),
                    ])
                </div>

                @if ($peserta->status_payment === 'ditolak' && $peserta->notes_payment)
                    <p class="mt-3 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-800">
                        <span class="font-semibold">{{ __('Catatan panitia:') }}</span> {{ $peserta->notes_payment }}
                    </p>
                @endif

                @if ($peserta->status_payment === 'belum_bayar')
                    <p class="mt-3 text-sm text-slate-600">{{ __('Anda belum mengunggah bukti pembayaran.') }}</p>
                @endif

                @if ($peserta->status_payment !== 'terverifikasi')
                    <a href="{{ route('payment.show') }}" class="btn-primary mt-4">
                        <i data-lucide="upload" class="size-4 shrink-0"></i>
                        {{ $peserta->hasProof() ? __('Unggah ulang bukti') : __('Bayar dan unggah bukti') }}
                    </a>
                @endif

                @if ($peserta->hasProof())
                    <a href="{{ route('payment.proof', $peserta) }}" target="_blank"
                        class="mt-3 block text-sm font-semibold text-indigo-600 hover:underline"><i
                            data-lucide="external-link" class="mr-1 inline size-3.5"></i>
                        {{ __('Lihat bukti yang diunggah') }}</a>
                @endif
            </div>

            <div class="card">
                <h2 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-slate-500"><i
                        data-lucide="book-open" class="size-4 shrink-0"></i> Guide book</h2>
                @if ($guidebookLocked)
                    <p class="with-icon mt-3 text-sm text-slate-600">
                        <i data-lucide="lock"></i>
                        <span>{{ __('Guide book bisa diunduh setelah pembayaran Anda terverifikasi.') }}</span>
                    </p>
                @elseif ($guidebookReady)
                    <p class="mt-3 text-sm text-slate-600">
                        {{ __('Guide book acara sudah tersedia. Unduh dan baca sebelum acara dimulai.') }}</p>
                    <a href="{{ route('guidebook.download') }}" class="btn-primary mt-4"><i data-lucide="download"
                            class="size-4 shrink-0"></i> {{ __('Unduh Guide Book (PDF)') }}</a>
                @else
                    <p class="mt-3 text-sm text-slate-600">{{ __('Guide book belum tersedia. Cek lagi nanti.') }}</p>
                @endif
            </div>
        </div>

        {{-- Timeline dan data diri --}}
        <div class="mt-4 grid gap-4 lg:grid-cols-3">
            <section class="card min-w-0 lg:col-span-2">
                <h2 class="text-xl font-bold text-slate-900">{{ __('Timeline Acara') }}</h2>
                <div class="mt-4">
                    @include('partials.timeline', ['timelines' => $timelines])
                </div>
            </section>

            <section class="card self-start">
                <h2 class="text-xl font-bold text-slate-900">{{ __('Data diri') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-500">{{ __('Nama lengkap') }}</dt>
                        <dd class="font-medium text-slate-900">{{ auth()->user()->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">NRP</dt>
                        <dd class="font-medium text-slate-900">{{ $peserta->nrp }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('Program studi') }}</dt>
                        <dd class="font-medium text-slate-900">{{ $peserta->program_studi }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('No. telepon') }}</dt>
                        <dd class="font-medium text-slate-900">{{ $peserta->no_telp }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('Alergi') }}</dt>
                        <dd class="font-medium text-slate-900">{{ $peserta->alergiLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('Pola makan') }}</dt>
                        <dd class="font-medium text-slate-900">{{ $peserta->dietLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Username</dt>
                        <dd class="font-medium text-slate-900">{{ auth()->user()->username }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>
@endsection
