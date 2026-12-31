@extends('layouts.app')

@section('title', __('Masuk'))

@section('content')
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        @include('partials.flash')

        <div class="card">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('Masuk') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('Gunakan username dan password akun Anda.') }}</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="username" class="label label-required">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                        autocomplete="username" class="input">
                    @error('username')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label label-required">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="input">
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1">
                    {{ __('Ingat saya di perangkat ini') }}
                </label>

                <button type="submit" class="btn-primary w-full"><i data-lucide="log-in" class="size-4 shrink-0"></i>
                    {{ __('Masuk') }}</button>

                <p class="text-center text-xs text-slate-500">
                    {{ __('Lupa password? Hubungi panitia untuk dibuatkan password baru.') }}</p>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                {{ __('Belum punya akun?') }}
                <a href="{{ route('registration') }}"
                    class="font-semibold text-indigo-600 hover:underline">{{ __('Daftar') }}</a>
            </p>
        </div>
    </div>
@endsection
