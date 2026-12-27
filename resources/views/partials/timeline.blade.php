{{-- Daftar jadwal acara dikelompokkan per hari. Dipakai di homepage dan dashboard peserta. --}}
@php
    $days = $timelines->groupBy(fn ($item) => $item->waktu_mulai->toDateString());
@endphp

@if ($timelines->isEmpty())
    <p class="text-slate-500">Jadwal acara akan segera diumumkan.</p>
@else
    <div class="space-y-8">
        @foreach ($days as $date => $items)
            <div>
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-indigo-700">
                    {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                </h3>

                <ol class="space-y-3 border-l-2 border-indigo-100 pl-5">
                    @foreach ($items as $item)
                        <li class="relative">
                            <span class="absolute left-[-1.62rem] top-5 h-3 w-3 rounded-full border-2 border-white bg-indigo-500"></span>
                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="font-semibold text-slate-900">{{ $item->judul }}</h4>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-3 py-0.5 text-xs font-semibold text-indigo-700"><i data-lucide="clock" class="size-3.5"></i> {{ $item->timeRange() }}</span>
                                </div>
                                @if ($item->lokasi)
                                    <p class="mt-1 flex items-center gap-1 text-xs font-medium text-slate-500">
                                        <i data-lucide="map-pin" class="size-3.5 shrink-0"></i>
                                        <span class="sr-only">Lokasi:</span> {{ $item->lokasi }}
                                    </p>
                                @endif
                                @if ($item->deskripsi)
                                    <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endforeach
    </div>
@endif