import flatpickr from "flatpickr";
import { Indonesian } from "flatpickr/dist/l10n/id.js";
import "flatpickr/dist/flatpickr.min.css";
import {
    createIcons,
    ChevronLeft,
    ChevronRight,
    ChevronDown,
    Settings,
    UserPen,
    UserRound,
    ArrowLeft,
    ArrowRight,
    BookOpen,
    Calendar,
    CalendarDays,
    Check,
    CircleAlert,
    CircleCheck,
    Clock,
    Copy,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    House,
    KeyRound,
    LayoutDashboard,
    LoaderCircle,
    Lock,
    LogIn,
    LogOut,
    MapPin,
    Menu,
    MessageCircle,
    Pencil,
    Plus,
    RotateCcw,
    Save,
    Search,
    Send,
    Trash2,
    Upload,
    UserCheck,
    UserPlus,
    Users,
    Wallet,
    X,
    FileText,
    Image,
    Sun,
    Moon,
    MonitorCog,
} from "lucide";

// Ikon Lucide. Di HTML cukup tulis <i data-lucide="eye"></i>.
// Memakai ikon baru? Tambahkan namanya (PascalCase) di import di atas DAN di daftar ini.
const icons = {
    ChevronLeft,
    ChevronRight,
    ChevronDown,
    Settings,
    UserPen,
    UserRound,
    ArrowLeft,
    ArrowRight,
    BookOpen,
    Calendar,
    CalendarDays,
    Check,
    CircleAlert,
    CircleCheck,
    Clock,
    Copy,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    House,
    KeyRound,
    LayoutDashboard,
    LoaderCircle,
    Lock,
    LogIn,
    LogOut,
    MapPin,
    Menu,
    MessageCircle,
    Pencil,
    Plus,
    RotateCcw,
    Save,
    Search,
    Send,
    Trash2,
    Upload,
    UserCheck,
    UserPlus,
    Users,
    Wallet,
    X,
    FileText,
    Image,
    Sun,
    Moon,
    MonitorCog,
};
const drawIcons = () => createIcons({ icons });

// Bahasa halaman (lihat <html lang>). t('teks Indonesia', 'English text')
const EN = document.documentElement.lang === "en";
const t = (id, en) => (EN ? en : id);
const icon = (name, classes = "size-4 shrink-0") =>
    `<i data-lucide="${name}" class="${classes}"></i>`;

drawIcons(); // harus paling awal, sebelum isi tombol disimpan

// 1. Tombol Lihat / Sembunyikan untuk semua kolom password
document.querySelectorAll('input[type="password"]').forEach((input) => {
    const wrapper = document.createElement("div");
    wrapper.className = "relative";
    input.before(wrapper);
    wrapper.append(input);
    input.classList.add("pr-12");

    const button = document.createElement("button");
    button.type = "button";
    button.className =
        "absolute inset-y-0 right-0 cursor-pointer px-3 text-slate-500 hover:text-indigo-600";
    button.innerHTML = icon("eye", "size-5");
    button.setAttribute("aria-label", t("Tampilkan password", "Show password"));

    button.addEventListener("click", () => {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        button.innerHTML = icon(show ? "eye-off" : "eye", "size-5");
        button.setAttribute(
            "aria-label",
            show
                ? t("Sembunyikan password", "Hide password")
                : t("Tampilkan password", "Show password"),
        );
        drawIcons();
    });
    wrapper.append(button);
});
drawIcons();

// 2. Tombol Salin. navigator.clipboard hanya ada di HTTPS / localhost,
//    jadi disediakan cara cadangan untuk HP yang membuka lewat http://192.168...
function copyFallback(text) {
    const area = document.createElement("textarea");
    area.value = text;
    area.setAttribute("readonly", "");
    area.style.position = "fixed";
    area.style.opacity = "0";
    document.body.append(area);
    area.select();
    area.setSelectionRange(0, text.length); // untuk iPhone
    const ok = document.execCommand("copy");
    area.remove();
    return ok;
}

document.querySelectorAll("[data-copy]").forEach((button) => {
    const label = button.innerHTML;

    button.addEventListener("click", async () => {
        const text = button.dataset.copy;
        let ok = false;

        try {
            await navigator.clipboard.writeText(text);
            ok = true;
        } catch {
            ok = copyFallback(text);
        }

        button.innerHTML = ok
            ? `${icon("check")} ${t("Tersalin", "Copied")}`
            : `${icon("circle-alert")} ${t("Gagal, salin manual", "Failed, copy manually")}`;
        drawIcons();
        setTimeout(() => (button.innerHTML = label), 2000);
    });
});

// 3a. <select> diganti tampilan dropdown sendiri. <select> asli tetap ada (tersembunyi)
//     supaya form dan validasi "required" bekerja seperti biasa.
document.querySelectorAll("select.input").forEach((select, number) => {
    const id = select.id || `select-${number}`;
    const wrapper = document.createElement("div");
    wrapper.className = "relative";
    wrapper.dataset.dropdown = "";
    select.before(wrapper);

    const button = document.createElement("button");
    button.type = "button";
    button.id = id; // <label for="..."> sekarang menunjuk tombol ini
    button.className = "input select-button";
    button.dataset.dropdownButton = "";
    button.setAttribute("role", "combobox");
    button.setAttribute("aria-haspopup", "listbox");
    button.setAttribute("aria-expanded", "false");
    button.setAttribute("aria-controls", `${id}-list`);
    button.innerHTML = `<span class="truncate"></span>${icon("chevron-down", "chevron size-4 shrink-0")}`;

    const list = document.createElement("ul");
    list.id = `${id}-list`;
    list.className = "dropdown-panel select-panel inset-x-0";
    list.dataset.dropdownPanel = "";
    list.setAttribute("role", "listbox");

    let active = 0;
    const items = [...select.options].map((option, index) => {
        const item = document.createElement("li");
        item.id = `${id}-option-${index}`;
        item.className = "menu-item select-option";
        item.setAttribute("role", "option");
        const text = document.createElement("span");
        text.textContent = option.textContent.trim();
        item.append(text);
        item.insertAdjacentHTML("beforeend", icon("check"));
        item.addEventListener("mousedown", (event) => event.preventDefault()); // fokus tetap di tombol
        item.addEventListener("click", () => choose(index));
        list.append(item);
        return item;
    });

    const highlight = (index, scroll = false) => {
        active = Math.max(0, Math.min(index, items.length - 1));
        items.forEach((item, i) =>
            item.classList.toggle("is-active", i === active),
        );
        button.setAttribute("aria-activedescendant", items[active].id);
        if (scroll) items[active].scrollIntoView({ block: "nearest" });
    };

    const refresh = () => {
        button.querySelector("span").textContent =
            items[select.selectedIndex]?.textContent ?? "";
        button.classList.toggle("is-empty", select.value === "");
        items.forEach((item, i) =>
            item.setAttribute(
                "aria-selected",
                String(i === select.selectedIndex),
            ),
        );
    };

    const choose = (index) => {
        select.selectedIndex = index;
        select.dispatchEvent(new Event("change", { bubbles: true }));
        button.classList.remove("is-invalid");
        refresh();
        setDropdown(wrapper, false);
        button.focus();
    };

    button.addEventListener("click", () => highlight(select.selectedIndex));
    button.addEventListener("keydown", (event) => {
        const open = wrapper.classList.contains("is-open");
        const moves = {
            ArrowDown: active + 1,
            ArrowUp: active - 1,
            Home: 0,
            End: items.length - 1,
        };

        if (event.key in moves) {
            event.preventDefault();
            if (!open) setDropdown(wrapper, true);
            highlight(open ? moves[event.key] : select.selectedIndex, true);
        } else if (open && (event.key === "Enter" || event.key === " ")) {
            event.preventDefault();
            choose(active);
        } else if (event.key === "Tab") {
            setDropdown(wrapper, false);
        } else if (event.key.length === 1 && event.key !== " ") {
            // ketik huruf pertama untuk melompat ke pilihan
            const order = [...items.keys()].map(
                (i) => (active + 1 + i) % items.length,
            );
            const found = order.find((i) =>
                items[i].textContent
                    .toLowerCase()
                    .startsWith(event.key.toLowerCase()),
            );
            if (found === undefined) return;
            setDropdown(wrapper, true);
            highlight(found, true);
        }
    });

    select.addEventListener("invalid", () =>
        button.classList.add("is-invalid"),
    );
    select.removeAttribute("id");
    select.className = "select-native";
    select.tabIndex = -1;
    select.setAttribute("aria-hidden", "true");
    wrapper.append(button, list, select);
    refresh();
});
drawIcons();

// 3. Menu tarik-turun: Akun, menu HP, dan menu panitia
const dropdowns = [...document.querySelectorAll("[data-dropdown]")];

function setDropdown(dropdown, open) {
    dropdown.classList.toggle("is-open", open);
    dropdown
        .querySelector("[data-dropdown-button]")
        .setAttribute("aria-expanded", String(open));
}

dropdowns.forEach((dropdown) => {
    dropdown
        .querySelector("[data-dropdown-button]")
        .addEventListener("click", () => {
            const open = !dropdown.classList.contains("is-open");
            dropdowns.forEach((other) => setDropdown(other, false)); // hanya satu yang terbuka
            setDropdown(dropdown, open);
        });
    dropdown
        .querySelectorAll("a")
        .forEach((link) =>
            link.addEventListener("click", () => setDropdown(dropdown, false)),
        );
});

document.addEventListener("click", (event) => {
    dropdowns
        .filter((d) => !d.contains(event.target))
        .forEach((d) => setDropdown(d, false));
});

document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    dropdowns
        .filter((d) => d.classList.contains("is-open"))
        .forEach((d) => {
            setDropdown(d, false);
            d.querySelector("[data-dropdown-button]").focus();
        });
});

// Buka / tutup yang halus untuk FAQ dan "Pengaturan Akun"
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
// tanpa animasi: diminta perangkat, atau dimatikan di panel Pengaturan
const calm = () =>
    reducedMotion.matches ||
    document.documentElement.classList.contains("no-anim");

document.querySelectorAll("details[data-accordion]").forEach((details) => {
    const summary = details.querySelector("summary");
    let animation = null;

    summary.addEventListener("click", (event) => {
        event.preventDefault();

        const open = !details.classList.contains("is-open");
        const from = details.offsetHeight; // tinggi saat ini, juga kalau animasi belum selesai
        animation?.cancel();

        details.classList.toggle("is-open", open);
        details.open = true; // isi harus terlihat selama animasi

        const border = details.offsetHeight - details.clientHeight;
        const to = open ? details.offsetHeight : summary.offsetHeight + border;

        details.style.overflow = "hidden";
        animation = details.animate(
            { height: [`${from}px`, `${to}px`] },
            {
                duration: calm() ? 0 : 320,
                easing: "cubic-bezier(0.4, 0, 0.2, 1)",
            },
        );
        animation.onfinish = () => {
            details.open = open;
            details.style.overflow = "";
            animation = null;
        };
    });
});

// 3b. Filter yang langsung diterapkan begitu pilihannya berubah (form diberi data-auto-submit)
document.querySelectorAll("form[data-auto-submit] select").forEach((select) => {
    const initial = select.value;

    select.addEventListener("change", () => {
        if (select.value !== initial) select.form.requestSubmit(); // memilih yang sama tidak memuat ulang
    });
});

// 4. Cegah klik ganda pada semua form POST
document.addEventListener("submit", (event) => {
    const form = event.target;
    // defaultPrevented = dibatalkan, misalnya memilih "Batal" di kotak konfirmasi
    if (event.defaultPrevented || form.method !== "post") return;

    if (form.dataset.sending) {
        event.preventDefault();
        return;
    }
    form.dataset.sending = "1";

    const button = event.submitter;
    if (button) {
        button.dataset.label = button.innerHTML;
        setTimeout(() => {
            button.disabled = true;
            button.classList.add("opacity-60");
            button.innerHTML = `${icon("loader-circle", "size-4 animate-spin")} ${t("Mengirim...", "Sending...")}`;
            drawIcons();
        });
    }
});

// Aktifkan lagi kalau pengguna menekan tombol Back
window.addEventListener("pageshow", (event) => {
    if (!event.persisted) return;
    document.querySelectorAll("form[data-sending]").forEach((form) => {
        delete form.dataset.sending;
        form.querySelectorAll("button[data-label]").forEach((button) => {
            button.disabled = false;
            button.classList.remove("opacity-60");
            button.innerHTML = button.dataset.label;
        });
    });
});

// 5. Cek ukuran file dan pratinjau sebelum diunggah
document
    .querySelectorAll('input[type="file"][data-max-mb]')
    .forEach((input) => {
        const preview = document.querySelector(input.dataset.preview || null);
        let url = null;

        input.addEventListener("change", () => {
            const file = input.files[0];
            const maxMb = Number(input.dataset.maxMb);

            if (url) URL.revokeObjectURL(url);
            url = null;
            preview?.replaceChildren();
            input.setCustomValidity("");
            if (!file) return;

            if (file.size > maxMb * 1024 * 1024) {
                input.setCustomValidity(
                    t(
                        `Ukuran file maksimal ${maxMb} MB.`,
                        `The file may not be larger than ${maxMb} MB.`,
                    ),
                );
                input.reportValidity();
                input.value = "";
                input.setCustomValidity("");
                return;
            }

            if (!preview) return;

            if (file.type.startsWith("image/")) {
                const image = document.createElement("img");
                url = URL.createObjectURL(file);
                image.src = url;
                image.alt = t(
                    "Pratinjau bukti pembayaran",
                    "Payment proof preview",
                );
                image.className = "max-h-64 rounded-lg border border-slate-200";
                preview.append(image);
            } else {
                preview.textContent = `${t("File dipilih", "Selected file")}: ${file.name}`;
            }
        });
    });

// 6. Pemilih tanggal yang selalu dd/mm/yyyy (tanpa jam)
flatpickr("[data-datepicker]", {
    ...(EN ? {} : { locale: Indonesian }),
    dateFormat: "Y-m-d", // yang dikirim ke server
    altInput: true,
    altFormat: "d/m/Y", // yang dilihat pengguna
    disableMobile: true,
    onReady: (dates, value, picker) => {
        // kolom tampilan mengambil id asli supaya <label> tetap berfungsi
        picker.altInput.id = picker.input.id;
        picker.input.removeAttribute("id");
    },
});

// 7. Timeline menyamping: tombol geser, dan langsung tampilkan kegiatan yang sedang berlangsung
document.querySelectorAll("[data-scroller]").forEach((scroller) => {
    const track = scroller.querySelector("[data-track]");
    const nav = scroller.querySelector("[data-scroll-nav]");
    const [previous, next] = nav.querySelectorAll("button");

    const update = () => {
        const max = track.scrollWidth - track.clientWidth;
        nav.hidden = max <= 1;
        // dipakai galeri untuk gradasi di tepi
        scroller.classList.toggle("more-left", track.scrollLeft > 1);
        scroller.classList.toggle("more-right", track.scrollLeft < max - 1);
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= max - 1;
    };

    [previous, next].forEach((button) => {
        button.addEventListener("click", () => {
            const step =
                track.firstElementChild.offsetWidth +
                parseFloat(getComputedStyle(track).columnGap);
            track.scrollBy({
                left: Number(button.dataset.scroll) * step,
                behavior: calm() ? "instant" : "smooth",
            });
        });
    });

    const current = track.querySelector(".is-now, .is-next");
    if (current)
        track.scrollLeft =
            current.offsetLeft - track.firstElementChild.offsetLeft;

    track.addEventListener("scroll", update, { passive: true });
    new ResizeObserver(update).observe(track);
    update();
});

// 8. Kotak cari peserta. Card-nya tergulir seperti biasa; hanya kotak cari dan dua tombolnya
//    yang berpindah menjadi satu baris di bawah navbar. Kecepatannya: --speed di app.css
document.querySelectorAll("[data-search-mini]").forEach((mini) => {
    const full = document.getElementById(mini.dataset.searchMini);
    const header = document.querySelector("body > header");
    const selectors = ['input[type="search"]', 'button[type="submit"]', "a"];
    const inCard = selectors.map((selector) => full.querySelector(selector));
    const inRow = selectors.map((selector) => mini.querySelector(selector));
    const [fullInput] = inCard;
    const [miniInput] = inRow;

    let progress = 0; // 0 = masih di dalam card, 1 = sudah menjadi satu baris
    let target = 0;
    let frame = null;
    let last = 0;

    const ease = (t) => (t < 0.5 ? 4 * t ** 3 : 1 - (-2 * t + 2) ** 3 / 2);
    const mix = (a, b, t) => `${a + (b - a) * t}px`;

    // Gambar posisi di antara card (0) dan baris ringkas (1)
    const draw = () => {
        const focused = document.activeElement;
        const active = progress > 0;

        mini.style.height = "";
        inRow.forEach((el) =>
            Object.assign(el.style, {
                position: "",
                left: "",
                top: "",
                width: "",
                margin: "",
                transition: "",
            }),
        );
        mini.classList.toggle("is-visible", active);
        mini.inert = !active; // saat tersembunyi tidak bisa diklik atau difokus
        full.classList.toggle("is-docked", active);
        mini.style.setProperty("--fade", ease(progress));

        // kursor ketik ikut pindah, supaya keyboard HP tidak menutup
        if (active && focused === fullInput)
            miniInput.focus({ preventScroll: true });
        if (!active && focused === miniInput)
            fullInput.focus({ preventScroll: true });

        if (!active || progress === 1) return;

        const origin = mini.getBoundingClientRect();
        const ends = inRow.map((el) => ({
            left: el.offsetLeft,
            top: el.offsetTop,
            width: el.offsetWidth,
        }));
        mini.style.height = `${mini.offsetHeight}px`;

        inRow.forEach((el, i) => {
            const start = inCard[i].getBoundingClientRect(); // dibaca tiap frame, jadi tetap pas walau sedang di-scroll
            const end = ends[i];
            // tombol bergeser ke samping lebih dulu supaya tidak menimpa kotak cari
            const side = ease(i ? Math.min(1, progress * 2) : progress);
            Object.assign(el.style, {
                position: "absolute",
                margin: "0",
                transition: "none",
                left: mix(start.left - origin.left, end.left, side),
                width: mix(start.width, end.width, side),
                top: mix(start.top - origin.top, end.top, ease(progress)),
            });
        });
    };

    const tick = (now) => {
        const duration =
            parseFloat(getComputedStyle(mini).getPropertyValue("--speed")) *
                1000 || 500;
        const step = Math.max(0, now - last) / duration;
        last = now;
        progress =
            target > progress
                ? Math.min(target, progress + step)
                : Math.max(target, progress - step);
        draw();
        frame = progress === target ? null : requestAnimationFrame(tick);
    };

    const update = (animate = true) => {
        const top = header?.offsetHeight ?? 0;
        mini.parentElement.style.setProperty("--header-h", `${top}px`);

        // pindah ketika kotak cari di card sampai di posisi baris ringkas (jarak 6px mencegah bolak-balik)
        const line = top + parseFloat(getComputedStyle(mini).paddingTop);
        const next =
            fullInput.getBoundingClientRect().top <= line + (target ? 6 : 0)
                ? 1
                : 0;

        if (!animate || calm()) {
            cancelAnimationFrame(frame);
            frame = null;
            target = progress = next;
            draw();
            return;
        }

        target = next;
        if (!frame && progress !== target) {
            last = performance.now();
            frame = requestAnimationFrame(tick);
        }
    };

    // isi kata kunci selalu sama di kedua kotak
    miniInput.addEventListener("input", () => {
        fullInput.value = miniInput.value;
    });
    fullInput.addEventListener("input", () => {
        miniInput.value = fullInput.value;
    });

    addEventListener("scroll", () => update(), { passive: true });
    addEventListener("resize", () => update());
    update(false);
});

// 9. Penanda "bisa di-scroll": batang di kanan yang mengikuti posisi gulir
document.querySelectorAll("[data-scroll-indicator]").forEach((area) => {
    const box = area.firstElementChild;
    const bar = document.createElement("span");
    const thumb = document.createElement("span");
    bar.className = "scroll-bar";
    bar.setAttribute("aria-hidden", "true");
    bar.append(thumb);
    area.append(bar);

    const update = () => {
        const max = box.scrollHeight - box.clientHeight;
        area.classList.toggle("can-scroll", max > 1);
        area.classList.toggle("at-end", box.scrollTop >= max - 1);
        if (max <= 1) return;

        const size = Math.max(box.clientHeight / box.scrollHeight, 0.12);
        thumb.style.height = `${size * 100}%`;
        thumb.style.top = `${(box.scrollTop / max) * (1 - size) * 100}%`;
    };

    box.addEventListener("scroll", update, { passive: true });
    const resize = new ResizeObserver(update);
    resize.observe(box);
    if (box.firstElementChild) resize.observe(box.firstElementChild); // isi membesar, mis. "Teks lebih besar"
    new MutationObserver(update).observe(box, {
        childList: true,
        subtree: true,
        attributes: true,
    }); // isi PDF menyusul
    update();
});

// 10. Pratinjau Guide Book. Laptop memakai penampil PDF bawaan browser; HP (yang tidak bisa
//     menampilkan PDF di dalam halaman) digambar dengan PDF.js, halaman demi halaman
async function drawPdf(box, url) {
    try {
        const [pdfjs, { default: workerUrl }] = await Promise.all([
            import("pdfjs-dist/legacy/build/pdf.mjs"),
            import("pdfjs-dist/legacy/build/pdf.worker.min.mjs?url"),
        ]);
        pdfjs.GlobalWorkerOptions.workerSrc = workerUrl;
        const pdf = await pdfjs.getDocument({ url }).promise;
        const first = (await pdf.getPage(1)).getViewport({ scale: 1 });

        const draw = async (canvas) => {
            const page = await pdf.getPage(Number(canvas.dataset.page));
            const natural = page.getViewport({ scale: 1 });
            const scale =
                (canvas.clientWidth / natural.width) *
                Math.min(window.devicePixelRatio, 2);
            const viewport = page.getViewport({ scale });
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            canvas.style.aspectRatio = `${natural.width} / ${natural.height}`;
            await page.render({ canvas, viewport }).promise;
        };

        // halaman baru digambar saat hampir terlihat, supaya HP tidak berat
        const observer = new IntersectionObserver(
            (entries) => {
                entries
                    .filter((entry) => entry.isIntersecting)
                    .forEach((entry) => {
                        observer.unobserve(entry.target);
                        draw(entry.target).catch(console.error);
                    });
            },
            { root: box, rootMargin: "300px" },
        );

        box.replaceChildren();
        for (let number = 1; number <= pdf.numPages; number++) {
            const canvas = document.createElement("canvas");
            canvas.className = "pdf-page";
            canvas.dataset.page = number;
            canvas.style.aspectRatio = `${first.width} / ${first.height}`;
            canvas.setAttribute("role", "img");
            canvas.setAttribute(
                "aria-label",
                t(
                    `Halaman ${number} dari ${pdf.numPages}`,
                    `Page ${number} of ${pdf.numPages}`,
                ),
            );
            box.append(canvas);
            observer.observe(canvas);
        }
    } catch (error) {
        console.error(error);
        box.textContent = t(
            'Pratinjau tidak bisa ditampilkan. Gunakan "Buka di tab baru".',
            'The preview cannot be shown. Use "Open in new tab".',
        );
    }
}

document.querySelectorAll("[data-pdf]").forEach((box) => {
    const phone = window.matchMedia("(pointer: coarse)").matches;

    if (navigator.pdfViewerEnabled && !phone) {
        const frame = document.createElement("iframe");
        frame.src = `${box.dataset.pdf}#view=FitH`;
        frame.title = t("Pratinjau guide book", "Guide book preview");
        box.classList.add("is-native");
        box.replaceChildren(frame);
    } else {
        drawPdf(box, box.dataset.pdf);
    }
});

// 11. Ganti bahasa memuat ulang halaman: kembalikan posisi scroll dan buka lagi panel Pengaturan
document.querySelectorAll("[data-locale]").forEach((link) => {
    link.addEventListener("click", () => {
        try {
            sessionStorage.setItem("afterLocale", window.scrollY);
        } catch {}
    });
});

try {
    const saved = sessionStorage.getItem("afterLocale");
    if (saved !== null) {
        sessionStorage.removeItem("afterLocale");
        window.scrollTo({ top: Number(saved), behavior: "instant" });
        const settings = document.querySelector(".settings");
        if (settings) setDropdown(settings, true);
    }
} catch {}
