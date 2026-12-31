{{-- Pengaturan website: tombol di kanan bawah setiap halaman.
     Tombol geser dan Tampilan diurus partials/theme.blade.php; Bahasa lewat route "locale". --}}
<div class="settings" data-dropdown>
    <button type="button" class="settings-fab" data-dropdown-button aria-expanded="false" aria-controls="site-settings"
        aria-label="{{ __('Pengaturan website') }}">
        <i data-lucide="monitor-cog" class="icon-closed size-5"></i>
        <i data-lucide="x" class="icon-open size-5"></i>
    </button>

    <div id="site-settings" class="settings-panel" data-dropdown-panel role="group"
        aria-label="{{ __('Pengaturan website') }}">
        <div class="scroll-area is-fade" data-scroll-indicator>
            <div>
                <div>
                    <label class="settings-row">
                        <span>
                            <span class="settings-title">{{ __('Animasi halus') }}</span>
                            <span
                                class="settings-note if-motion">{{ __('Matikan jika perangkat terasa berat.') }}</span>
                            <span
                                class="settings-note if-reduced">{{ __('Perangkat Anda meminta gerakan dikurangi.') }}</span>
                        </span>
                        <input type="checkbox" class="toggle" data-pref="anim">
                    </label>

                    <label class="settings-row">
                        <span>
                            <span class="settings-title">{{ __('Blur latar') }}</span>
                            <span class="settings-note">{{ __('Navbar tembus pandang dan buram.') }}</span>
                        </span>
                        <input type="checkbox" class="toggle" data-pref="blur">
                    </label>

                    <label class="settings-row">
                        <span>
                            <span class="settings-title">{{ __('Teks lebih besar') }}</span>
                            <span class="settings-note">{{ __('Perbesar tulisan dan tombol.') }}</span>
                        </span>
                        <input type="checkbox" class="toggle" data-pref="big">
                    </label>
                </div>

                <p class="settings-label">{{ __('Bahasa') }}</p>
                <div class="segmented is-inline">
                    <a href="{{ route('locale', 'id') }}" data-locale lang="id"
                        @if (app()->getLocale() === 'id') aria-current="true" @endif>
                        <svg class="flag" viewBox="0 0 32 32" aria-hidden="true">
                            <path fill="#fff" d="M0 0h32v32H0z" />
                            <path fill="#e70011" d="M0 0h32v16H0z" />
                        </svg>
                        Indonesia
                    </a>
                    <a href="{{ route('locale', 'en') }}" data-locale lang="en"
                        @if (app()->getLocale() === 'en') aria-current="true" @endif>
                        <svg class="flag" viewBox="0 0 32 32" aria-hidden="true">
                            <path fill="#012169" d="M0 0h32v32H0z" />
                            <path stroke="#fff" stroke-width="6" d="m0 0 32 32M32 0 0 32" />
                            <path stroke="#c8102e" stroke-width="2.4" d="m0 0 32 32M32 0 0 32" />
                            <path stroke="#fff" stroke-width="10" d="M16 0v32M0 16h32" />
                            <path stroke="#c8102e" stroke-width="6" d="M16 0v32M0 16h32" />
                        </svg>
                        English
                    </a>
                </div>

                <p class="settings-label">{{ __('Tampilan') }}</p>
                <div class="segmented" role="group" aria-label="{{ __('Tampilan') }}">
                    <button type="button" data-theme-choice="light" aria-pressed="false"><i data-lucide="sun"
                            class="size-5"></i> {{ __('Terang') }}</button>
                    <button type="button" data-theme-choice="dark" aria-pressed="false"><i data-lucide="moon"
                            class="size-5"></i> {{ __('Gelap') }}</button>
                    <button type="button" data-theme-choice="system" aria-pressed="false"><i data-lucide="monitor-cog"
                            class="size-5"></i> {{ __('Sistem') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
