@php
    // halaman 404 tidak lewat middleware web, jadi bahasanya dipilih di sini
    \App\Http\Middleware\SetLocale::apply(request());
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - {{ __(trim($__env->yieldContent('title'))) }}</title>
    @include('partials.theme')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-slate-800">
    <main class="card w-full max-w-md text-center">
        <p class="text-5xl font-extrabold text-indigo-600">@yield('code')</p>
        <h1 class="mt-3 text-xl font-bold text-slate-900">{{ __(trim($__env->yieldContent('title'))) }}</h1>
        <p class="mt-2 text-sm text-slate-600">{{ __(trim($__env->yieldContent('message'))) }}</p>
        <a href="{{ url('/') }}" class="btn-primary mt-6"><i data-lucide="house" class="size-4 shrink-0"></i>
            {{ __('Kembali ke beranda') }}</a>
    </main>
</body>

</html>
