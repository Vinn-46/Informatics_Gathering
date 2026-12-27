@extends('layouts.app')

@section('title', 'Guide Book')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <h1 class="mb-6 text-3xl font-bold text-slate-900">Guide Book</h1>

        @include('partials.panitia-nav', ['active' => 'guidebook'])

        <section class="card">
            <h2 class="text-lg font-semibold text-slate-900">File saat ini</h2>

            @if ($exists)
                <p class="mt-3 text-sm text-slate-600">
                    Guide book sudah diunggah ({{ $sizeMb }} MB), terakhir diperbarui
                    {{ $updatedAt->translatedFormat('d F Y, H:i') }}.
                    Peserta dapat mengunduhnya dari dashboard mereka.
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ route('panitia.guidebook.download') }}" class="btn-secondary"><i data-lucide="download" class="size-4 shrink-0"></i> Unduh / cek file</a>
                    <form method="POST" action="{{ route('panitia.guidebook.destroy') }}"
                        onsubmit="return confirm('Hapus guide book? Peserta tidak akan bisa mengunduhnya lagi.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger"><i data-lucide="trash-2" class="size-4 shrink-0"></i> Hapus guide book</button>
                    </form>
                </div>
            @else
                <p class="mt-3 text-sm text-slate-600">Belum ada guide book. Unggah file PDF lewat form di bawah.</p>
            @endif
        </section>

        <section class="card mt-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ $exists ? 'Ganti guide book' : 'Unggah guide book' }}</h2>

            <form method="POST" action="{{ route('panitia.guidebook.update') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf

                <div>
                    <label for="guidebook" class="label label-required">File PDF</label>
                    <input id="guidebook" name="guidebook" type="file" accept="application/pdf,.pdf" required data-max-mb="20"
                        class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-medium">
                    <p class="mt-1 text-xs text-slate-500">Hanya PDF, maksimal 20 MB. File lama akan diganti.</p>
                    @error('guidebook') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary"><i data-lucide="upload" class="size-4 shrink-0"></i> {{ $exists ? 'Ganti file' : 'Unggah' }}</button>
            </form>
        </section>
    </div>
@endsection