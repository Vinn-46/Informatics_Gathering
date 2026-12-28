@php
    $styles = [
        'belum_bayar' => 'bg-slate-100 text-slate-700',
        'menunggu' => 'bg-amber-100 text-amber-800',
        'terverifikasi' => 'bg-emerald-100 text-emerald-800',
        'ditolak' => 'bg-red-100 text-red-800',
    ];
@endphp
<span
    class="inline-flex items-center rounded-full px-3 pt-1 pb-1.5 text-xs font-semibold {{ $styles[$status] ?? $styles['belum_bayar'] }}">
    {{ $label }}
</span>
