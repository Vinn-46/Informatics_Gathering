@extends('layouts.app')

@section('title', __('Ganti Password'))

@section('content')
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        @include('partials.flash')

        <div class="card">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Ganti Password') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('Minimal 8 karakter, berisi huruf dan angka.') }}</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <p class="text-xs text-slate-500">{{ __('Kolom bertanda') }} <span class="text-red-600">*</span>
                    {{ __('wajib diisi.') }}</p>

                <div>
                    <label for="current_password" class="label label-required">{{ __('Password lama') }}</label>
                    <input id="current_password" name="current_password" type="password" required
                        autocomplete="current-password" class="input">
                    @error('current_password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label label-required">{{ __('Password baru') }}</label>
                    <input id="password" name="password" type="password" required minlength="8"
                        autocomplete="new-password" class="input">
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label label-required">{{ __('Ulangi password baru') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                        autocomplete="new-password" class="input">
                </div>

                <button type="submit" class="btn-primary w-full"><i data-lucide="save" class="size-4 shrink-0"></i>
                    {{ __('Simpan password') }}</button>
            </form>
        </div>
    </div>
@endsection
