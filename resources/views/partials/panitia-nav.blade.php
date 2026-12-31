@php
    $tabs = [
        'dashboard' => ['icon' => 'layout-dashboard', 'label' => __('Ringkasan'), 'url' => route('panitia.dashboard')],
        'peserta' => ['icon' => 'users', 'label' => __('Data Peserta'), 'url' => route('panitia.peserta.index')],
        'settings' => [
            'icon' => 'settings',
            'label' => __('Pengaturan Acara'),
            'url' => route('panitia.event-settings'),
        ],
    ];
    $current = $tabs[$active] ?? $tabs['dashboard'];
@endphp

<div class="panel-tabs">
    {{-- HP: satu tombol yang membuka daftar menu --}}
    <div class="relative mb-6 sm:hidden" data-dropdown>
        <button type="button" class="tab tab-active w-full justify-between py-3" data-dropdown-button
            aria-expanded="false" aria-controls="panitia-menu">
            <span class="inline-flex items-center gap-2">
                <i data-lucide="{{ $current['icon'] }}" class="size-4"></i>
                {{ $current['label'] }}
            </span>
            <i data-lucide="chevron-down" class="chevron size-4"></i>
        </button>

        <div id="panitia-menu" class="dropdown-panel inset-x-0 z-30 space-y-1" data-dropdown-panel>
            @foreach ($tabs as $key => $tab)
                <a href="{{ $tab['url'] }}" class="tab flex py-3 {{ $active === $key ? 'tab-active' : 'tab-idle' }}"
                    @if ($active === $key) aria-current="page" @endif>
                    <i data-lucide="{{ $tab['icon'] }}" class="size-4"></i>
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Layar lebar: tab sejajar --}}
    <div class="mb-6 hidden flex-wrap gap-2 border-b border-slate-200 pb-3 sm:flex">
        @foreach ($tabs as $key => $tab)
            <a href="{{ $tab['url'] }}" class="tab {{ $active === $key ? 'tab-active' : 'tab-idle' }}"
                @if ($active === $key) aria-current="page" @endif>
                <i data-lucide="{{ $tab['icon'] }}" class="size-4"></i>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</div>
