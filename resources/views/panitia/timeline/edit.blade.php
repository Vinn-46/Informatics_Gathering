@extends('layouts.app')

@section('title', __('Ubah Jadwal'))

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        @include('partials.flash')

        <div class="card">
            <h1 class="mb-6 text-2xl font-bold text-slate-900">{{ __('Ubah Jadwal') }}</h1>

            @include('panitia.timeline._form', [
                'action' => route('panitia.timeline.update', $timeline),
                'method' => 'PUT',
                'timeline' => $timeline,
                'submit' => __('Simpan perubahan'),
            ])
        </div>
    </div>
@endsection
