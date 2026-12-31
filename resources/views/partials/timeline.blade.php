{{-- Timeline acara: judul, titik dengan garis putus-putus, lalu kartu tanggal.
     Dipakai di homepage dan dashboard peserta. --}}
@php
    $now = now();
    // Timeline dihitung per hari: mulai dari awal hari pertama sampai akhir hari terakhir
    $startOf = fn($item) => $item->waktu_mulai->copy()->startOfDay();
    $endOf = fn($item) => ($item->waktu_selesai ?? $item->waktu_mulai)->copy()->endOfDay();
    $running = $timelines->contains(fn($item) => $now->gte($startOf($item)) && $now->lte($endOf($item)));
    // Kegiatan terdekat yang akan datang hanya ditandai kalau tidak ada yang sedang berlangsung
    $next = $running ? null : $timelines->first(fn($item) => $now->lt($startOf($item)));
@endphp

@if ($timelines->isEmpty())
    <p class="text-slate-500">{{ __('Jadwal acara akan segera diumumkan.') }}</p>
@else
    <div class="timeline" data-scroller>
        {{-- Tombol geser, muncul hanya jika kolomnya tidak muat --}}
        <div class="timeline-nav" data-scroll-nav hidden>
            <button type="button" class="scroll-button" data-scroll="-1" aria-label="{{ __('Geser ke kiri') }}"><i
                    data-lucide="chevron-left" class="size-4"></i></button>
            <button type="button" class="scroll-button" data-scroll="1" aria-label="{{ __('Geser ke kanan') }}"><i
                    data-lucide="chevron-right" class="size-4"></i></button>
        </div>

        <ol class="timeline-track" data-track tabindex="0" aria-label="{{ __('Jadwal acara') }}">
            @foreach ($timelines as $item)
                @php
                    $start = $item->waktu_mulai;
                    $end = $item->waktu_selesai;

                    if ($now->lt($startOf($item))) {
                        $state = $next && $item->is($next) ? 'is-next' : 'is-later';
                    } else {
                        $state = $now->lte($endOf($item)) ? 'is-now' : 'is-past';
                    }

                    $isRange = $end && !$end->isSameDay($start);
                    $splitYear = $isRange && $end->year !== $start->year;
                @endphp

                <li class="timeline-item {{ $state }}">
                    <h4 class="timeline-title">{{ $item->judul }}</h4>

                    <div class="timeline-point" aria-hidden="true">
                        <span class="timeline-marker"></span>
                    </div>

                    <div class="timeline-card">
                        @if ($state === 'is-now')
                            <span class="sr-only">{{ __('Sedang berlangsung:') }}</span>
                        @endif

                        @if ($splitYear)
                            {{-- Beda tahun: tiap tanggal punya tahunnya sendiri --}}
                            <p class="timeline-dates">
                                <span><span class="timeline-date">{{ $start->translatedFormat('j M') }}</span> <span
                                        class="timeline-year">{{ $start->year }}</span></span>
                                <span class="timeline-dash" aria-hidden="true"></span><span
                                    class="sr-only">{{ __('sampai') }}</span>
                                <span><span class="timeline-date">{{ $end->translatedFormat('j M') }}</span> <span
                                        class="timeline-year">{{ $end->year }}</span></span>
                            </p>
                        @elseif ($isRange)
                            <p class="timeline-dates">
                                <span class="timeline-date">{{ $start->translatedFormat('j M') }}</span>
                                <span class="timeline-dash" aria-hidden="true"></span><span
                                    class="sr-only">{{ __('sampai') }}</span>
                                <span class="timeline-date">{{ $end->translatedFormat('j M') }}</span>
                            </p>
                            <p class="timeline-year">{{ $start->year }}</p>
                        @else
                            <p class="timeline-date">{{ $start->translatedFormat('j F') }}</p>
                            <p class="timeline-year">{{ $start->year }}</p>
                        @endif

                        {{-- Keterangan tambahan, hanya kalau diisi panitia --}}
                        @if ($item->lokasi || $item->deskripsi)
                            <div class="timeline-extra">
                                @if ($item->lokasi)
                                    <p><span class="sr-only">{{ __('Lokasi:') }}</span> {{ $item->lokasi }}</p>
                                @endif
                                @if ($item->deskripsi)
                                    <p class="whitespace-pre-line">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
@endif
