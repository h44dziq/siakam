// Plugin Modal Bootstrap untuk halaman yang memakai modal.
// Dimuat terpisah agar halaman tanpa modal tidak mengunduh JS ini.
import 'bootstrap/js/dist/modal';

// Buka kembali modal yang gagal validasi agar pesan error terlihat.
document.querySelectorAll('.modal[data-auto-open]').forEach((modal) => {
    document
        .querySelector(`[data-open-if-error][data-bs-target="#${modal.id}"]`)
        ?.click();
});
