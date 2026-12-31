@extends('layouts.app')

@section('title', __('Detail Peserta'))

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <a href="{{ route('panitia.peserta.index') }}"
            class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:underline"><i
                data-lucide="arrow-left" class="size-4 shrink-0"></i> {{ __('Kembali ke daftar peserta') }}</a>
        <h1 class="mt-2 mb-6 text-3xl font-bold text-slate-900">{{ $peserta->user->name }}</h1>

        <div class="grid gap-4 lg:grid-cols-2">

            {{-- Kolom kiri: data peserta + verifikasi data --}}
            <div class="space-y-4">
                <section class="card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('Data peserta') }}</h2>
                        @include('partials.status-badge', [
                            'status' => $peserta->status_data,
                            'label' => $peserta->dataStatusLabel(),
                        ])
                    </div>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-slate-500">{{ __('Nama lengkap') }}</dt>
                            <dd class="font-medium text-slate-900">{{ $peserta->user->name }}</dd>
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
                            <dd class="font-medium text-slate-900">{{ $peserta->user->username }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">{{ __('Mendaftar pada') }}</dt>
                            <dd class="font-medium text-slate-900">
                                {{ $peserta->created_at->translatedFormat('d F Y, H:i') }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="card">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('Verifikasi data') }}</h2>
                    @if ($peserta->notes_data)
                        <p class="mt-2 text-sm text-slate-600">{{ __('Catatan saat ini:') }} {{ $peserta->notes_data }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('panitia.peserta.verify-data', $peserta) }}"
                        class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="review_status_data" class="label">{{ __('Status') }}</label>
                            <select id="review_status_data" name="status" class="input">
                                @foreach (\App\Models\Peserta::DATA_STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($peserta->status_data === $key)>{{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="review_data_notes"
                                class="label">{{ __('Catatan untuk peserta (wajib jika ditolak)') }}</label>
                            <textarea id="review_data_notes" name="notes" rows="3" maxlength="500" class="input">{{ old('notes', $peserta->notes_data) }}</textarea>
                            @error('notes')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary"><i data-lucide="save" class="size-4 shrink-0"></i>
                            {{ __('Simpan status data') }}</button>
                    </form>
                </section>
            </div>

            {{-- Kolom kanan: pembayaran --}}
            <section class="card self-start">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('Pembayaran') }}</h2>
                    @include('partials.status-badge', [
                        'status' => $peserta->status_payment,
                        'label' => $peserta->paymentStatusLabel(),
                    ])
                </div>

                @if ($peserta->hasProof())
                    <p class="mt-3 text-sm text-slate-600">
                        {{ __('Diunggah :date', ['date' => $peserta->proof_uploaded_at?->translatedFormat('d F Y, H:i')]) }}
                        &middot;
                        <a href="{{ route('payment.proof', $peserta) }}" target="_blank"
                            class="font-semibold text-indigo-600 hover:underline"><i data-lucide="external-link"
                                class="mr-1 inline size-3.5"></i> {{ __('Buka di tab baru') }}</a>
                    </p>

                    <div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                        @if ($peserta->proofIsPdf())
                            <iframe src="{{ route('payment.proof', $peserta) }}" class="h-96 w-full"
                                title="{{ __('Bukti pembayaran') }}"></iframe>
                        @else
                            <img src="{{ route('payment.proof', $peserta) }}" alt="{{ __('Bukti pembayaran') }}"
                                class="mx-auto max-h-96 w-auto">
                        @endif
                    </div>

                    @if ($peserta->notes_payment)
                        <p class="mt-3 text-sm text-slate-600">{{ __('Catatan saat ini:') }} {{ $peserta->notes_payment }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('panitia.peserta.verify-payment', $peserta) }}"
                        class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="review_payment_status" class="label">{{ __('Status') }}</label>
                            <select id="review_payment_status" name="status" class="input">
                                @foreach (\App\Models\Peserta::REVIEW_PAYMENT_STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($peserta->status_payment === $key)>{{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="review_payment_notes"
                                class="label">{{ __('Catatan untuk peserta (wajib jika ditolak)') }}</label>
                            <textarea id="review_payment_notes" name="notes" rows="3" maxlength="500" class="input">{{ old('notes', $peserta->notes_payment) }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary"><i data-lucide="save" class="size-4 shrink-0"></i>
                            {{ __('Simpan status pembayaran') }}</button>
                    </form>
                @else
                    <p class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        {{ __('Peserta belum mengunggah bukti pembayaran.') }}</p>
                @endif
            </section>
        </div>

        <section class="card mt-4">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Kelola akun') }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ __('Reset password jika peserta lupa. Hapus hanya untuk data ganda atau tidak valid.') }}</p>

            <div class="btn-stack mt-4 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('panitia.peserta.reset-password', $peserta) }}"
                    onsubmit="return confirm(@js(__('Buat password baru untuk peserta ini? Password lama tidak berlaku lagi.')));">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-secondary"><i data-lucide="key-round" class="size-4 shrink-0"></i>
                        {{ __('Reset password') }}</button>
                </form>

                <form method="POST" action="{{ route('panitia.peserta.destroy', $peserta) }}"
                    onsubmit="return confirm(@js(__('Hapus peserta ini beserta akun dan bukti pembayarannya? Tidak bisa dibatalkan.')));">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger"><i data-lucide="trash-2" class="size-4 shrink-0"></i>
                        {{ __('Hapus peserta') }}</button>
                </form>
            </div>
        </section>
    </div>
@endsection
