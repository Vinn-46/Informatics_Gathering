{{-- Menu "Akun" di navbar. Isinya berbeda untuk tamu, peserta, dan panitia. --}}
<div class="relative" data-dropdown>
    <button type="button" class="btn-secondary nav-btn" data-dropdown-button aria-expanded="false"
        aria-controls="account-menu">
        <i data-lucide="user-round" class="size-4 shrink-0"></i>
        <span class="hidden sm:inline">{{ __('Akun') }}</span>
        <i data-lucide="chevron-down" class="chevron size-4 shrink-0"></i>
    </button>

    <div id="account-menu" class="dropdown-panel account-menu right-0 w-64" data-dropdown-panel>
        @guest
            <a href="{{ route('login') }}" class="menu-item"><i data-lucide="log-in" class="size-4 shrink-0"></i>
                {{ __('Login') }}</a>
            <a href="{{ route('registration') }}" class="menu-item"><i data-lucide="user-plus" class="size-4 shrink-0"></i>
                {{ __('Daftar') }}</a>
        @endguest

        @auth
            <div class="mb-2 space-y-0.5 border-b border-slate-100 px-2 pt-1.5 pb-3">
                <p class="truncate font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs font-normal text-slate-500">{{ auth()->user()->username }}</p>
            </div>

            <a href="{{ auth()->user()->homeUrl() }}" class="menu-item">
                <i data-lucide="layout-dashboard" class="size-4 shrink-0"></i>
                {{ auth()->user()->isPanitia() ? __('Panel Panitia') : 'Dashboard' }}
            </a>

            <details data-accordion>
                <summary class="menu-item cursor-pointer list-none">
                    <i data-lucide="settings" class="size-4 shrink-0"></i>
                    <span class="flex-1">{{ __('Pengaturan Akun') }}</span>
                    <i data-lucide="chevron-down" class="chevron size-4 shrink-0"></i>
                </summary>
                <div class="ml-5 border-l border-slate-200 pl-2">
                    @if (auth()->user()->isPeserta())
                        <a href="{{ route('peserta.data.edit') }}" class="menu-item"><i data-lucide="user-pen"
                                class="size-4 shrink-0"></i> {{ __('Ubah Data') }}</a>
                    @endif
                    <a href="{{ route('password.edit') }}" class="menu-item"><i data-lucide="key-round"
                            class="size-4 shrink-0"></i> {{ __('Password') }}</a>
                </div>
            </details>

            <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-slate-100 pt-2">
                @csrf
                <button type="submit" class="menu-item text-red-600"><i data-lucide="log-out" class="size-4 shrink-0"></i>
                    {{ __('Logout') }}</button>
            </form>
        @endauth

    </div>
</div>
