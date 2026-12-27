@extends('layouts.app')

@section('title', 'Kelola Timeline')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <h1 class="mb-6 text-3xl font-bold text-slate-900">Timeline Acara</h1>

        @include('partials.panitia-nav', ['active' => 'timeline'])

        <div class="grid gap-6 lg:grid-cols-5">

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
                                        <span class="font-medium text-slate-900">{{ $item->waktu_mulai->translatedFormat('d M Y') }}</span>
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
                                        <a href="{{ route('panitia.timeline.edit', $item) }}" class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline"><i data-lucide="pencil" class="size-3.5"></i> Ubah</a>
                                        <form method="POST" action="{{ route('panitia.timeline.destroy', $item) }}" class="ml-3 inline"
                                            onsubmit="return confirm('Hapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex cursor-pointer items-center gap-1 font-semibold text-red-600 hover:underline"><i data-lucide="trash-2" class="size-3.5"></i> Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada jadwal. Tambahkan lewat form di samping.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Form tambah --}}
            <section class="card self-start lg:col-span-2">
                <h2 class="mb-4 text-lg font-semibold text-slate-900">Tambah jadwal</h2>
                @include('panitia.timeline._form', [
                    'action' => route('panitia.timeline.store'),
                    'method' => 'POST',
                    'submit' => 'Tambah jadwal',
                ])
            </section>
        </div>
    </div>
@endsection