@extends('layouts.app')

@section('title', __('Ubah Data'))

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        @include('partials.flash')

        <div class="card">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Ubah Data Peserta') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('Setelah disimpan, data akan diverifikasi ulang oleh panitia.') }}
            </p>

            @if ($peserta->status_data === 'ditolak' && $peserta->notes_data)
                <p class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
                    <span class="font-semibold">{{ __('Catatan panitia:') }}</span> {{ $peserta->notes_data }}
                </p>
            @endif

            <form method="POST" action="{{ route('peserta.data.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                @include('partials.peserta-fields')

                <div class="btn-stack flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary"><i data-lucide="save" class="size-4 shrink-0"></i>
                        {{ __('Simpan perubahan') }}</button>
                    <a href="{{ route('dashboard') }}" class="btn-secondary"><i data-lucide="x" class="size-4 shrink-0"></i>
                        {{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
