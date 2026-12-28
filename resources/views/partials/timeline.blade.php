{{-- Daftar jadwal acara dikelompokkan per hari. Dipakai di homepage dan dashboard peserta. --}}
@php
    $days = $timelines->groupBy(fn($item) => $item->waktu_mulai->toDateString());
@endphp

@if ($timelines->isEmpty())
    <p class="text-slate-500">Jadwal acara akan segera diumumkan.</p>
@else
    <div class="timeline">
        @foreach ($days as $date => $items)
            @php
                $dayLabel = \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y');
            @endphp
            <div data-scroller>
                <div class="timeline-head">
                    <h3 class="timeline-day">{{ $dayLabel }}</h3>

                    {{-- Tombol geser, muncul hanya jika kartunya tidak muat --}}
                    <div class="timeline-nav" data-scroll-nav hidden>
                        <button type="button" class="scroll-button" data-scroll="-1" aria-label="Geser ke kiri"><i
                                data-lucide="chevron-left" class="size-4"></i></button>
                        <button type="button" class="scroll-button" data-scroll="1" aria-label="Geser ke kanan"><i
                                data-lucide="chevron-right" class="size-4"></i></button>
                    </div>
                </div>

                <ol class="timeline-track" data-track tabindex="0" aria-label="Jadwal {{ $dayLabel }}">
                    @foreach ($items as $item)
                        @php
                            // Tanpa waktu selesai, kegiatan dianggap berlangsung 1 jam
                            $end = $item->waktu_selesai ?? $item->waktu_mulai->copy()->addHour();
                            $state = now()->lt($item->waktu_mulai)
                                ? 'is-next'
                                : (now()->lte($end)
                                    ? 'is-now'
                                    : 'is-past');
                        @endphp
                        <li class="timeline-item {{ $state }}">
                            <span class="timeline-marker" aria-hidden="true"></span>
                            <p class="timeline-time">
                                {{ $item->timeRange() }}
                                @if ($state === 'is-now')
                                    <span
                                        class="rounded-full bg-indigo-600 px-2 pt-0.5 pb-1 text-xs text-white">Berlangsung</span>
                                @endif
                            </p>

                            <div class="timeline-card">
                                <h4 class="font-semibold text-slate-900">{{ $item->judul }}</h4>
                                @if ($item->lokasi)
                                    <p class="with-icon mt-1 text-sm text-slate-500">
                                        <i data-lucide="map-pin"></i>
                                        <span><span class="sr-only">Lokasi:</span> {{ $item->lokasi }}</span>
                                    </p>
                                @endif
                                @if ($item->deskripsi)
                                    <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $item->deskripsi }}
                                    </p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endforeach
    </div>
@endif
