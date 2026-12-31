@extends('layouts.app')

@section('title', __('Pembayaran'))

@section('content')
    @php
        $payment = config('event.payment');
        $qrisExists = file_exists(public_path($payment['gambar_qris']));
        $fromRegistration = request()->boolean('registration');
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
        @if ($fromRegistration)
            @include('partials.stepper', ['step' => 2])
        @endif

        @include('partials.flash')

        <h1 class="text-2xl font-bold text-slate-900">
            {{ $fromRegistration ? __('Langkah 2:') . ' ' : '' }}{{ __('Pembayaran') }}</h1>
        <p class="mt-4 text-sm font-medium text-slate-500">{{ __('Biaya pendaftaran') }}</p>
        <p class="text-4xl font-extrabold tracking-tight tabular-nums text-slate-900">{{ $payment['biaya'] }}</p>
        <p class="mt-2 text-slate-600">{{ __('Bayar lewat QRIS atau transfer bank, lalu unggah bukti pembayarannya.') }}</p>

        <div class="mt-6 grid gap-4 md:grid-cols-2">
            {{-- QRIS --}}
            <div class="card text-center">
                <h2 class="font-semibold text-slate-900">{{ __('Bayar dengan QRIS') }}</h2>
                @if ($qrisExists)
                    <img src="{{ asset($payment['gambar_qris']) }}" alt="{{ __('QRIS pembayaran') }}"
                        class="mx-auto mt-4 max-h-80 rounded-lg border border-slate-200">
                @else
                    <div class="mt-4 rounded-lg border-2 border-dashed border-slate-300 p-8 text-sm text-slate-500">
                        {{ __('Gambar QRIS belum dipasang.') }}<br>
                        {{ __('Taruh file') }} <code class="rounded bg-slate-100 px-1">{{ $payment['gambar_qris'] }}</code>
                        {{ __('di folder') }} <code class="rounded bg-slate-100 px-1">public</code>.
                    </div>
                @endif
            </div>

            {{-- Transfer bank --}}
            <div class="card">
                <h2 class="font-semibold text-slate-900">{{ __('Transfer bank') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-slate-500">Bank</dt>
                        <dd class="font-semibold text-slate-900">{{ $payment['nama_bank'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('Nomor rekening') }}</dt>
                        <dd class="flex items-center gap-3">
                            <span
                                class="text-lg font-bold tracking-wide text-slate-900">{{ $payment['no_rekening'] }}</span>
                            <button type="button" class="btn-secondary btn-inline text-xs"
                                data-copy="{{ $payment['no_rekening'] }}">
                                <i data-lucide="copy" class="size-3.5"></i> {{ __('Salin') }}
                            </button>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">{{ __('Atas nama') }}</dt>
                        <dd class="font-semibold text-slate-900">{{ $payment['atas_nama'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Status + unggah bukti --}}
        <div class="card mt-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">{{ __('Bukti pembayaran') }}</h2>
                @include('partials.status-badge', [
                    'status' => $peserta->status_payment,
                    'label' => $peserta->paymentStatusLabel(),
                ])
            </div>

            @if ($peserta->status_payment === 'ditolak' && $peserta->notes_payment)
                <p class="mt-3 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
                    <span class="font-semibold">{{ __('Catatan panitia:') }}</span> {{ $peserta->notes_payment }}
                </p>
            @endif

            @if ($peserta->hasProof())
                <p class="mt-3 text-sm text-slate-600">
                    {{ __('Bukti yang sudah diunggah:') }}
                    <a href="{{ route('payment.proof', $peserta) }}" target="_blank"
                        class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline"><i
                            data-lucide="external-link" class="size-3.5"></i> {{ __('Lihat file') }}</a>
                </p>
            @endif

            @if ($peserta->status_payment === 'terverifikasi')
                <p class="mt-4 text-sm font-medium text-emerald-700">
                    {{ __('Pembayaran Anda sudah terverifikasi. Terima kasih!') }}</p>
                <a href="{{ route('dashboard') }}" class="btn-primary mt-4"><i data-lucide="layout-dashboard"
                        class="size-4 shrink-0"></i> {{ __('Ke dashboard') }}</a>
            @else
                <form method="POST" action="{{ route('payment.store') }}" enctype="multipart/form-data"
                    class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="payment_proof" class="label label-required">
                            {{ $peserta->hasProof() ? __('Unggah ulang bukti pembayaran') : __('Unggah bukti pembayaran') }}
                        </label>
                        <input id="payment_proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.pdf" required
                            data-max-mb="5" data-preview="#proof-preview"
                            class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-medium">
                        <p class="mt-1 text-xs text-slate-500">{{ __('Format JPG, PNG, atau PDF. Maksimal 5 MB.') }}</p>
                        <div id="proof-preview" class="mt-3 text-sm text-slate-600"></div>
                        @error('payment_proof')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="btn-stack flex flex-wrap gap-3">
                        <button type="submit" class="btn-primary"><i data-lucide="send" class="size-4 shrink-0"></i>
                            {{ __('Kirim bukti pembayaran') }}</button>
                        @if ($fromRegistration)
                            <a href="{{ route('dashboard') }}" class="btn-secondary"><i data-lucide="clock"
                                    class="size-4 shrink-0"></i> {{ __('Saya unggah nanti') }}</a>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
