{{-- Pilihan dari panel Pengaturan: tema, animasi, blur, ukuran teks.
     Ditulis langsung di <head> supaya sudah benar sebelum halaman digambar --}}
<meta name="theme-color" content="#ffffff">
<script>
    (() => {
        const system = matchMedia('(prefers-color-scheme: dark)');
        let memory = 'system'; // dipakai kalau browser menolak localStorage

        const read = () => {
            try {
                return localStorage.getItem('theme') || memory;
            } catch {
                return memory;
            }
        };

        const apply = () => {
            const choice = read();
            const dark = choice === 'dark' || (choice === 'system' && system.matches);
            document.documentElement.classList.toggle('dark', dark);
            document.querySelector('meta[name="theme-color"]').content = dark ? '#131c2e' : '#ffffff';
            document.querySelectorAll('[data-theme-choice]').forEach((button) => {
                button.setAttribute('aria-pressed', String(button.dataset.themeChoice === choice));
            });
        };

        apply();
        system.addEventListener('change', apply); // HP/laptop berganti mode
        addEventListener('DOMContentLoaded', apply); // tandai tombol yang aktif
        addEventListener('pageshow', apply); // kembali dengan tombol Back
        addEventListener('storage', apply); // diganti dari tab lain

        // Tombol geser (data-pref). Nilai = keadaan toggle; class dipasang di <html>
        const root = document.documentElement;
        const reduce = matchMedia('(prefers-reduced-motion: reduce)');
        const prefs = {
            anim: true,
            blur: true,
            big: false
        }; // nilai bawaan
        const chosen = {}; // dipakai kalau browser menolak localStorage

        const pref = (name) => {
            try {
                const saved = localStorage.getItem(`pref-${name}`);
                if (saved !== null) return saved === '1';
            } catch {}
            return chosen[name] ?? prefs[name];
        };

        const applyPrefs = () => {
            root.classList.toggle('no-anim', !pref('anim'));
            root.classList.toggle('no-blur', !pref('blur'));
            root.classList.toggle('big-text', pref('big'));
            document.querySelectorAll('[data-pref]').forEach((input) => {
                const locked = input.dataset.pref === 'anim' && reduce
                .matches; // perangkat meminta tanpa gerakan
                input.disabled = locked;
                input.checked = !locked && pref(input.dataset.pref);
            });
        };

        applyPrefs();
        addEventListener('DOMContentLoaded', applyPrefs);
        addEventListener('pageshow', applyPrefs);
        addEventListener('storage', applyPrefs);
        reduce.addEventListener('change', applyPrefs);

        document.addEventListener('change', (event) => {
            const input = event.target.closest('[data-pref]');
            if (!input) return;
            chosen[input.dataset.pref] = input.checked;
            try {
                localStorage.setItem(`pref-${input.dataset.pref}`, input.checked ? '1' : '0');
            } catch {}
            applyPrefs();
        });

        // animasi dimatikan: pindah halaman juga tanpa geser
        addEventListener('pagereveal', (event) => {
            if (!pref('anim')) event.viewTransition?.skipTransition();
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-theme-choice]');
            if (!button) return;
            memory = button.dataset.themeChoice;
            try {
                localStorage.setItem('theme', memory);
            } catch {}
            apply();
        });
    })();
</script>
