@extends('layouts.app')

@section('title', __('Daftar'))

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        @include('partials.stepper', ['step' => 1])

        <div class="card">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Langkah 1: Data Peserta') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('Isi data dengan benar. Panitia akan memverifikasinya.') }}</p>

            <form method="POST" action="{{ route('registration.store') }}" class="mt-6 space-y-8">
                @csrf

                @include('partials.peserta-fields')

                <div>
                    <h2 class="mb-3 border-t border-slate-200 pt-6 text-lg font-semibold text-slate-900">
                        {{ __('Akun untuk login') }}</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="username" class="label label-required">Username</label>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required
                                minlength="4" maxlength="30" autocomplete="username" class="input">
                            <p class="mt-1 text-xs text-slate-500">
                                {{ __('4-30 karakter: huruf, angka, strip, atau underscore.') }}</p>
                            @error('username')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="label label-required">Password</label>
                            <input id="password" name="password" type="password" required minlength="8"
                                autocomplete="new-password" class="input">
                            <p class="mt-1 text-xs text-slate-500">{{ __('Minimal 8 karakter, berisi huruf dan angka.') }}
                            </p>
                            @error('password')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation"
                                class="label label-required">{{ __('Ulangi password') }}</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                minlength="8" autocomplete="new-password" class="input">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full">{{ __('Lanjut ke Pembayaran') }} <i
                        data-lucide="arrow-right" class="size-4 shrink-0"></i></button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                {{ __('Sudah punya akun?') }}
                <a href="{{ route('login') }}"
                    class="font-semibold text-indigo-600 hover:underline">{{ __('Masuk') }}</a>
            </p>
        </div>
    </div>
@endsection
