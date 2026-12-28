<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-slate-800">
    <main class="card w-full max-w-md text-center">
        <p class="text-5xl font-extrabold text-indigo-600">@yield('code')</p>
        <h1 class="mt-3 text-xl font-bold text-slate-900">@yield('title')</h1>
        <p class="mt-2 text-sm text-slate-600">@yield('message')</p>
        <a href="{{ url('/') }}" class="btn-primary mt-6"><i data-lucide="house" class="size-4 shrink-0"></i>
            Kembali ke beranda</a>
    </main>
</body>

</html>
