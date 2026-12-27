import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';
import {
    createIcons,
    ChevronDown, Settings, UserPen, UserRound,
    ArrowLeft, ArrowRight, BookOpen, Calendar, CalendarDays, Check, CircleAlert, CircleCheck,
    Clock, Copy, Download, ExternalLink, Eye, EyeOff, House, KeyRound, LayoutDashboard,
    LoaderCircle, Lock, LogIn, LogOut, MapPin, Menu, MessageCircle, Pencil, Plus, RotateCcw,
    Save, Search, Send, Trash2, Upload, UserCheck, UserPlus, Users, Wallet, X,
} from 'lucide';

// Ikon Lucide. Di HTML cukup tulis <i data-lucide="eye"></i>.
// Memakai ikon baru? Tambahkan namanya (PascalCase) di import di atas DAN di daftar ini.
const icons = {
    ChevronDown, Settings, UserPen, UserRound,
    ArrowLeft, ArrowRight, BookOpen, Calendar, CalendarDays, Check, CircleAlert, CircleCheck,
    Clock, Copy, Download, ExternalLink, Eye, EyeOff, House, KeyRound, LayoutDashboard,
    LoaderCircle, Lock, LogIn, LogOut, MapPin, Menu, MessageCircle, Pencil, Plus, RotateCcw,
    Save, Search, Send, Trash2, Upload, UserCheck, UserPlus, Users, Wallet, X,
};
const drawIcons = () => createIcons({ icons });
const icon = (name, classes = 'size-4 shrink-0') => `<i data-lucide="${name}" class="${classes}"></i>`;

drawIcons(); // harus paling awal, sebelum isi tombol disimpan

// 1. Tombol Lihat / Sembunyikan untuk semua kolom password
document.querySelectorAll('input[type="password"]').forEach((input) => {
    const wrapper = document.createElement('div');
    wrapper.className = 'relative';
    input.before(wrapper);
    wrapper.append(input);
    input.classList.add('pr-12');

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'absolute inset-y-0 right-0 cursor-pointer px-3 text-slate-500 hover:text-indigo-600';
    button.innerHTML = icon('eye', 'size-5');
    button.setAttribute('aria-label', 'Tampilkan password');

    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.innerHTML = icon(show ? 'eye-off' : 'eye', 'size-5');
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        drawIcons();
    });
    wrapper.append(button);
});
drawIcons();

// 2. Tombol Salin. navigator.clipboard hanya ada di HTTPS / localhost,
//    jadi disediakan cara cadangan untuk HP yang membuka lewat http://192.168...
function copyFallback(text) {
    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.append(area);
    area.select();
    area.setSelectionRange(0, text.length); // untuk iPhone
    const ok = document.execCommand('copy');
    area.remove();
    return ok;
}

document.querySelectorAll('[data-copy]').forEach((button) => {
    const label = button.innerHTML;

    button.addEventListener('click', async () => {
        const text = button.dataset.copy;
        let ok = false;

        try {
            await navigator.clipboard.writeText(text);
            ok = true;
        } catch {
            ok = copyFallback(text);
        }

        button.innerHTML = ok ? `${icon('check')} Tersalin` : `${icon('circle-alert')} Gagal, salin manual`;
        drawIcons();
        setTimeout(() => (button.innerHTML = label), 2000);
    });
});

// 3. Menu tarik-turun: Akun, menu HP, dan menu panitia
const dropdowns = [...document.querySelectorAll('[data-dropdown]')];

function setDropdown(dropdown, open) {
    dropdown.classList.toggle('is-open', open);
    dropdown.querySelector('[data-dropdown-button]').setAttribute('aria-expanded', String(open));
}

dropdowns.forEach((dropdown) => {
    dropdown.querySelector('[data-dropdown-button]').addEventListener('click', () => {
        const open = !dropdown.classList.contains('is-open');
        dropdowns.forEach((other) => setDropdown(other, false)); // hanya satu yang terbuka
        setDropdown(dropdown, open);
    });
    dropdown.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setDropdown(dropdown, false)));
});

document.addEventListener('click', (event) => {
    dropdowns.filter((d) => !d.contains(event.target)).forEach((d) => setDropdown(d, false));
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    dropdowns.filter((d) => d.classList.contains('is-open')).forEach((d) => {
        setDropdown(d, false);
        d.querySelector('[data-dropdown-button]').focus();
    });
});

// Buka / tutup yang halus untuk FAQ dan "Pengaturan Akun"
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('details[data-accordion]').forEach((details) => {
    const summary = details.querySelector('summary');
    let animation = null;

    summary.addEventListener('click', (event) => {
        event.preventDefault();

        const open = !details.classList.contains('is-open');
        const from = details.offsetHeight; // tinggi saat ini, juga kalau animasi belum selesai
        animation?.cancel();

        details.classList.toggle('is-open', open);
        details.open = true; // isi harus terlihat selama animasi

        const border = details.offsetHeight - details.clientHeight;
        const to = open ? details.offsetHeight : summary.offsetHeight + border;

        details.style.overflow = 'hidden';
        animation = details.animate(
            { height: [`${from}px`, `${to}px`] },
            { duration: reducedMotion.matches ? 0 : 320, easing: 'cubic-bezier(0.4, 0, 0.2, 1)' },
        );
        animation.onfinish = () => {
            details.open = open;
            details.style.overflow = '';
            animation = null;
        };
    });
});

// 4. Cegah klik ganda pada semua form POST
document.addEventListener('submit', (event) => {
    const form = event.target;
    // defaultPrevented = dibatalkan, misalnya memilih "Batal" di kotak konfirmasi
    if (event.defaultPrevented || form.method !== 'post') return;

    if (form.dataset.sending) {
        event.preventDefault();
        return;
    }
    form.dataset.sending = '1';

    const button = event.submitter;
    if (button) {
        button.dataset.label = button.innerHTML;
        setTimeout(() => {
            button.disabled = true;
            button.classList.add('opacity-60');
            button.innerHTML = `${icon('loader-circle', 'size-4 animate-spin')} Mengirim...`;
            drawIcons();
        });
    }
});

// Aktifkan lagi kalau pengguna menekan tombol Back
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('form[data-sending]').forEach((form) => {
        delete form.dataset.sending;
        form.querySelectorAll('button[data-label]').forEach((button) => {
            button.disabled = false;
            button.classList.remove('opacity-60');
            button.innerHTML = button.dataset.label;
        });
    });
});

// 5. Cek ukuran file dan pratinjau sebelum diunggah
document.querySelectorAll('input[type="file"][data-max-mb]').forEach((input) => {
    const preview = document.querySelector(input.dataset.preview || null);
    let url = null;

    input.addEventListener('change', () => {
        const file = input.files[0];
        const maxMb = Number(input.dataset.maxMb);

        if (url) URL.revokeObjectURL(url);
        url = null;
        preview?.replaceChildren();
        input.setCustomValidity('');
        if (!file) return;

        if (file.size > maxMb * 1024 * 1024) {
            input.setCustomValidity(`Ukuran file maksimal ${maxMb} MB.`);
            input.reportValidity();
            input.value = '';
            input.setCustomValidity('');
            return;
        }

        if (!preview) return;

        if (file.type.startsWith('image/')) {
            const image = document.createElement('img');
            url = URL.createObjectURL(file);
            image.src = url;
            image.alt = 'Pratinjau bukti pembayaran';
            image.className = 'max-h-64 rounded-lg border border-slate-200';
            preview.append(image);
        } else {
            preview.textContent = `File dipilih: ${file.name}`;
        }
    });
});

// 6. Pemilih tanggal yang selalu dd/mm/yyyy dan jam 24
flatpickr('[data-datetime]', {
    locale: Indonesian,
    enableTime: true,
    time_24hr: true,
    dateFormat: 'Y-m-d H:i', // yang dikirim ke server
    altInput: true,
    altFormat: 'd/m/Y H:i',  // yang dilihat pengguna
    disableMobile: true,
    onReady: (dates, value, picker) => {
        // kolom tampilan mengambil id asli supaya <label> tetap berfungsi
        picker.altInput.id = picker.input.id;
        picker.input.removeAttribute('id');
    },
});