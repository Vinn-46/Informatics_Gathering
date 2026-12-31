@extends('layouts.app')

@section('title', 'FAQ - ' . config('event.nama'))

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-slate-900">FAQ</h1>
            <p class="mt-2 text-slate-500">{{ __('Pertanyaan yang sering diajukan') }}</p>
        </div>

        <div class="mt-8 space-y-4">
            @foreach (config('event.faq') as $faq)
                <details class="rounded-xl border border-slate-200 bg-white px-4 transition-shadow hover:shadow-sm"
                    data-accordion>
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-semibold text-slate-900">
                        {{ __($faq['tanya']) }}
                        <span class="faq-icon shrink-0 text-indigo-600"><i data-lucide="plus" class="size-5"></i></span>
                    </summary>
                    <p class="pb-4 text-sm text-slate-600">{{ __($faq['jawab']) }}</p>
                </details>
            @endforeach
        </div>

        <div class="card mt-10 text-center">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Masih ada pertanyaan?') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Panitia siap membantu lewat WhatsApp.') }}</p>
            <a href="{{ route('contact') }}" class="btn-primary mt-4"><i data-lucide="message-circle"
                    class="size-4 shrink-0"></i> {{ __('Hubungi panitia') }}</a>
        </div>
    </div>
@endsection
