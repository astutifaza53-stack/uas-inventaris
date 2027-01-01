// Menu navigasi di layar kecil
const navToggle = document.getElementById('nav-toggle');
const navMenu = document.getElementById('nav-menu');

navToggle.addEventListener('click', () => {
    const isOpen = navMenu.classList.toggle('flex');
    navMenu.classList.toggle('hidden', !isOpen);
    navToggle.setAttribute('aria-expanded', String(isOpen));
});

// Modal konfirmasi hapus. Tanpa JavaScript, link membuka halaman konfirmasi biasa.
const dialog = document.getElementById('delete-dialog');

if (dialog) {
    document.querySelectorAll('[data-delete]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            dialog.querySelector('[data-delete-name]').textContent = link.dataset.delete;
            dialog.querySelector('form').action = link.href;
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-delete-cancel]').addEventListener('click', () => dialog.close());
}
