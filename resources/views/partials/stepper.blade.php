@php
    $steps = [1 => __('Data Peserta'), 2 => __('Pembayaran')];
@endphp
<ol class="mb-8 flex items-center justify-center gap-3 text-sm font-semibold">
    @foreach ($steps as $number => $label)
        <li class="flex items-center gap-2">
            <span
                class="flex h-8 w-8 items-center justify-center rounded-full {{ $number <= $step ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                {{ $number }}
            </span>
            <span class="{{ $number <= $step ? 'text-slate-900' : 'text-slate-400' }}">{{ $label }}</span>
        </li>
        @if (!$loop->last)
            <li class="h-px w-10 bg-slate-300" aria-hidden="true"></li>
        @endif
    @endforeach
</ol>
