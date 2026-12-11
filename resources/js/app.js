// SIAKAM — interaksi UI ringan tanpa framework.
// Plugin Bootstrap dimuat sesuai kebutuhan (code-split), bukan seluruh bundle.
let modalReady = false;
const loadModal = () =>
    import('bootstrap/js/dist/modal').then(({ default: Modal }) => {
        modalReady = true;
        return Modal;
    });

const openModal = (el) => {
    if (!el) return;
    loadModal().then((Modal) => Modal.getOrCreateInstance(el).show());
};

// Buka modal lewat atribut data-bs-* tanpa menunggu plugin selesai dimuat.
document.addEventListener('click', (e) => {
    if (modalReady) return;
    const trigger = e.target.closest('[data-bs-toggle="modal"]');
    if (!trigger) return;
    e.preventDefault();
    openModal(document.querySelector(trigger.dataset.bsTarget));
});

// Navigasi sidebar: drawer di layar kecil, rail di tablet, tetap di desktop.
const app = document.querySelector('[data-app]');
const navIsOpen = () => Boolean(app?.classList.contains('nav-open'));
const setNav = (open) => {
    app?.classList.toggle('nav-open', open);
    document.body.classList.toggle('nav-lock', open);
    document.querySelectorAll('[data-nav-toggle]').forEach((btn) =>
        btn.setAttribute('aria-expanded', open ? 'true' : 'false')
    );
};
document.querySelectorAll('[data-nav-toggle]').forEach((btn) =>
    btn.addEventListener('click', () => setNav(!navIsOpen()))
);
document.querySelectorAll('[data-nav-close]').forEach((el) =>
    el.addEventListener('click', () => setNav(false))
);

// Ciutkan/lebarkan sidebar (desktop & tablet). Preferensi disimpan di localStorage.
const sideToggle = document.querySelector('[data-side-collapse]');
const syncSideToggle = () => {
    if (!sideToggle) return;
    const compact = document.documentElement.classList.contains('side-compact');
    sideToggle.setAttribute('aria-expanded', compact ? 'false' : 'true');
    sideToggle.setAttribute('aria-label', compact ? 'Lebarkan sidebar' : 'Ciutkan sidebar');
};
sideToggle?.addEventListener('click', () => {
    const compact = document.documentElement.classList.toggle('side-compact');
    try {
        localStorage.setItem('siakam.sidebar', compact ? 'compact' : 'open');
    } catch (e) {}
    syncSideToggle();
});
syncSideToggle();

// Toggle klik untuk kolom password halaman registrasi. Nilai input tidak diubah.
document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.passwordToggle);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
});

// Password "tahan untuk melihat" pada halaman login. Nilai input tidak diubah.
document.querySelectorAll('[data-password-hold]').forEach((btn) => {
    const input = document.getElementById(btn.dataset.passwordHold);
    if (!input) return;
    const idleLabel = btn.getAttribute('aria-label');
    const show = () => {
        if (input.type === 'text') return;
        input.type = 'text';
        btn.setAttribute('aria-pressed', 'true');
        btn.setAttribute('aria-label', 'Password terlihat, lepaskan untuk menyembunyikan');
    };
    const hide = () => {
        if (input.type === 'password') return;
        input.type = 'password';
        btn.setAttribute('aria-pressed', 'false');
        btn.setAttribute('aria-label', idleLabel);
    };
    btn.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        show();
    });
    ['pointerup', 'pointercancel', 'pointerleave', 'lostpointercapture'].forEach((ev) =>
        btn.addEventListener(ev, hide)
    );
    btn.addEventListener('keydown', (e) => {
        if (e.key !== ' ' && e.key !== 'Enter') return;
        e.preventDefault();
        show();
    });
    btn.addEventListener('keyup', (e) => {
        if (e.key !== ' ' && e.key !== 'Enter') return;
        e.preventDefault();
        hide();
    });
    btn.addEventListener('blur', hide);
    window.addEventListener('blur', hide);
    document.addEventListener('visibilitychange', () => document.hidden && hide());
});

// Dropdown akun pada header.
const account = document.querySelector('[data-account]');
const accountBtn = account?.querySelector('[data-account-toggle]');
const accountMenu = account?.querySelector('.account-menu');
const setAccount = (open) => {
    accountBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
    accountMenu?.toggleAttribute('hidden', !open);
};
accountBtn?.addEventListener('click', () => {
    setAccount(accountBtn.getAttribute('aria-expanded') !== 'true');
});
document.addEventListener('click', (e) => {
    if (account && !account.contains(e.target)) setAccount(false);
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && accountBtn?.getAttribute('aria-expanded') === 'true') {
        setAccount(false);
        accountBtn.focus();
    }
});

// Dialog (modal)
document.querySelectorAll('[data-open]').forEach((btn) =>
    btn.addEventListener('click', () => document.getElementById(btn.dataset.open)?.showModal())
);
document.querySelectorAll('dialog').forEach((dlg) => {
    dlg.addEventListener('click', (e) => {
        if (e.target === dlg) dlg.close();
    });
});
document.querySelectorAll('[data-close]').forEach((btn) =>
    btn.addEventListener('click', () => btn.closest('dialog')?.close())
);

// Isi dialog "ubah akun" dari atribut data-* pada tombol
const setField = (form, name, value) => {
    const el = form.querySelector(`[name="${name}"]`);
    if (el) el.value = value;
};
document.querySelectorAll('[data-edit]').forEach((btn) =>
    btn.addEventListener('click', () => {
        const dlg = document.getElementById('dlg-edit');
        if (!dlg) return;
        const form = dlg.querySelector('form');
        form.action = btn.dataset.action;
        setField(form, 'user_id', btn.dataset.id);
        setField(form, 'name', btn.dataset.name);
        setField(form, 'email', btn.dataset.email);
        setField(form, 'is_active', btn.dataset.active);
        setField(form, 'password', '');
        setField(form, 'password_confirmation', '');
        if (dlg.classList.contains('modal')) openModal(dlg);
        else dlg.showModal();
    })
);

// Buka kembali modal Bootstrap yang gagal validasi agar pesan error terlihat.
document.querySelectorAll('.modal[data-auto-open]').forEach(openModal);

// Dropdown ruangan mengikuti gedung yang dipilih
const building = document.querySelector('[data-building]');
const room = document.querySelector('[data-room]');
if (building && room) {
    const rooms = JSON.parse(room.dataset.rooms || '{}');
    const fill = () => {
        const keep = room.dataset.selected;
        room.innerHTML = '<option value="">' + (building.value ? 'Pilih ruangan' : 'Pilih gedung dulu') + '</option>';
        (rooms[building.value] || []).forEach((r) => {
            const label = r.floor ? `Lantai ${r.floor} · ${r.name}` : r.name;
            room.add(new Option(label, r.id, false, String(r.id) === String(keep)));
        });
        room.disabled = !building.value;
    };
    building.addEventListener('change', () => {
        room.dataset.selected = '';
        fill();
    });
    fill();
}

// Pratinjau foto bukti sebelum diunggah
const photoInput = document.querySelector('[data-photo-input]');
const photoPreview = document.querySelector('[data-photo-preview]');
if (photoInput && photoPreview) {
    const cameraSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h3l2-3h6l2 3h3v13H4z"/><circle cx="12" cy="13" r="4"/></svg>';
    const trashSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>';

    const clearPreview = () => {
        photoPreview.innerHTML = '<span>' + cameraSvg + ' Pratinjau foto akan muncul di sini.</span>';
        photoInput.value = '';
    };

    photoInput.addEventListener('change', () => {
        const file = photoInput.files?.[0];
        photoPreview.innerHTML = '';
        if (!file) {
            clearPreview();
            return;
        }
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.alt = 'Pratinjau foto bukti';

        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'btn btn-sm btn-ghost';
        clearBtn.style.marginTop = '8px';
        clearBtn.innerHTML = trashSvg + ' Hapus foto';
        clearBtn.addEventListener('click', clearPreview);

        photoPreview.appendChild(img);
        photoPreview.appendChild(clearBtn);
    });
}

// Konfirmasi hapus tanpa inline handler
document.querySelectorAll('form[data-confirm]').forEach((form) =>
    form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    })
);

// Filter yang langsung menerapkan pilihan
document.querySelectorAll('[data-auto]').forEach((el) =>
    el.addEventListener('change', () => el.closest('form')?.submit())
);

// Pencarian laporan: kirim form setelah 300 ms tanpa mengetik (debounce).
const searchInput = document.querySelector('[data-search]');
if (searchInput) {
    let timer;
    searchInput.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => searchInput.form?.requestSubmit(), 300);
    });

    // Kembalikan fokus ke kolom pencarian setelah halaman dimuat ulang.
    if (new URLSearchParams(location.search).has('q')) {
        searchInput.focus({ preventScroll: true });
        searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
    }
}

// Anchor aktif mengikuti posisi scroll (halaman Monitoring).
const spy = document.querySelector('[data-spy]');
if (spy) {
    const links = [...spy.querySelectorAll('a[href^="#"]')];
    const targets = links.map((a) => document.querySelector(a.getAttribute('href'))).filter(Boolean);
    const sync = () => {
        let current = links[0];
        targets.forEach((target, i) => {
            if (target.getBoundingClientRect().top <= 140) current = links[i];
        });
        links.forEach((link) => link.classList.toggle('on', link === current));
    };
    sync();
    window.addEventListener('scroll', sync, { passive: true });
}

// Tutup navigasi setelah memilih menu, menekan Escape, atau melebarkan layar.
document.querySelectorAll('.side-nav a').forEach((link) =>
    link.addEventListener('click', () => setNav(false))
);
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') setNav(false);
});
window.addEventListener('resize', () => {
    if (window.innerWidth > 860) setNav(false);
}, { passive: true });

// Cegah klik ganda: nonaktifkan tombol setelah form dikirim.
document.querySelectorAll('form').forEach((form) =>
    form.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const btn = form.querySelector('button[type="submit"], button:not([type])');
        if (btn) setTimeout(() => { btn.disabled = true; btn.classList.add('is-disabled'); }, 0);
    })
);
