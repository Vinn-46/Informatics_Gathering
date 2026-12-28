@extends('layouts.app')

@section('title', 'Pengaturan Acara')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Panel panitia</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">Pengaturan Acara</h1>
        </div>

        @include('partials.panitia-nav', ['active' => 'settings'])

        {{-- ========== Timeline ========== --}}
        <h2 class="section-title"><i data-lucide="calendar-days" class="size-5 shrink-0"></i> Timeline</h2>

        <div class="grid gap-4 lg:grid-cols-5">
            {{-- Daftar jadwal --}}
            <section class="lg:col-span-3">
                <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="table-stack w-full text-left text-sm sm:min-w-lg">
                        <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Waktu</th>
                                <th class="px-4 py-3 font-semibold">Kegiatan</th>
                                <th class="px-4 py-3 font-semibold"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($timelines as $item)
                                <tr class="align-top hover:bg-slate-50">
                                    <td data-label="Waktu" class="whitespace-nowrap px-4 py-3">
                                        <div>
                                            <span
                                                class="font-medium text-slate-900">{{ $item->waktu_mulai->translatedFormat('d M Y') }}</span>
                                            <span class="block text-xs text-slate-500">{{ $item->timeRange() }}</span>
                                        </div>
                                    </td>
                                    <td data-label="Kegiatan" class="px-4 py-3">
                                        <div>
                                            <span class="font-medium text-slate-900">{{ $item->judul }}</span>
                                            @if ($item->lokasi)
                                                <span class="block text-xs text-slate-500">{{ $item->lokasi }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <a href="{{ route('panitia.timeline.edit', $item) }}"
                                            class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline"><i
                                                data-lucide="pencil" class="size-3.5"></i> Ubah</a>
                                        <form method="POST" action="{{ route('panitia.timeline.destroy', $item) }}"
                                            class="ml-3 inline" onsubmit="return confirm('Hapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex cursor-pointer items-center gap-1 font-semibold text-red-600 hover:underline"><i
                                                    data-lucide="trash-2" class="size-3.5"></i> Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada jadwal.
                                        Tambahkan lewat form Tambah jadwal.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Form tambah --}}
            <section class="card self-start lg:col-span-2">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">Tambah jadwal</h3>
                @include('panitia.timeline._form', [
                    'action' => route('panitia.timeline.store'),
                    'method' => 'POST',
                    'submit' => 'Tambah jadwal',
                ])
            </section>
        </div>

        {{-- ========== Guide book ========== --}}
        <h2 class="section-title mt-10"><i data-lucide="book-open" class="size-5 shrink-0"></i> Guide Book</h2>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="card">
                <h3 class="text-lg font-semibold text-slate-900">File saat ini</h3>

                @if ($exists)
                    <p class="mt-3 text-sm text-slate-600">
                        Guide book sudah diunggah ({{ $sizeMb }} MB), terakhir diperbarui
                        {{ $updatedAt->translatedFormat('d F Y, H:i') }}.
                        Peserta dapat mengunduhnya dari dashboard mereka.
                    </p>
                    <div class="btn-stack mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('panitia.guidebook.download') }}" class="btn-secondary"><i data-lucide="download"
                                class="size-4 shrink-0"></i> Unduh / cek file</a>
                        <form method="POST" action="{{ route('panitia.guidebook.destroy') }}"
                            onsubmit="return confirm('Hapus guide book? Peserta tidak akan bisa mengunduhnya lagi.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger"><i data-lucide="trash-2" class="size-4 shrink-0"></i>
                                Hapus guide book</button>
                        </form>
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-600">Belum ada guide book. Unggah file PDF lewat form di bawah.</p>
                @endif
            </section>

            <section class="card">
                <h3 class="text-lg font-semibold text-slate-900">{{ $exists ? 'Ganti guide book' : 'Unggah guide book' }}
                </h3>

                <form method="POST" action="{{ route('panitia.guidebook.update') }}" enctype="multipart/form-data"
                    class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="guidebook" class="label label-required">File PDF</label>
                        <input id="guidebook" name="guidebook" type="file" accept="application/pdf,.pdf" required
                            data-max-mb="20"
                            class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-medium">
                        <p class="mt-1 text-xs text-slate-500">Hanya PDF, maksimal 20 MB. File lama akan diganti.</p>
                        @error('guidebook')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary"><i data-lucide="upload" class="size-4 shrink-0"></i>
                        {{ $exists ? 'Ganti file' : 'Unggah' }}</button>
                </form>
            </section>
        </div>
    </div>
@endsection
