@php
    $tabs = [
        'dashboard' => ['label' => 'Ringkasan', 'url' => route('panitia.dashboard')],
        'peserta' => ['label' => 'Peserta', 'url' => route('panitia.peserta.index')],
        'timeline' => ['label' => 'Timeline', 'url' => route('panitia.timeline.index')],
        'guidebook' => ['label' => 'Guide Book', 'url' => route('panitia.guidebook.edit')],
    ];
@endphp
<div class="mb-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
    @foreach ($tabs as $key => $tab)
        <a href="{{ $tab['url'] }}"
            class="rounded-lg px-4 py-2 text-sm font-semibold {{ ($active ?? '') === $key ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ $tab['label'] }}
        </a>
    @endforeach
</div>