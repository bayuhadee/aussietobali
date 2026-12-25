const menu = document.getElementById('mobileMenu');
const menuButton = document.getElementById('mobileMenuBtn');

function setMenu(open) {
    menu.classList.toggle('hidden', !open);
    menuButton.setAttribute('aria-expanded', open);
}

menuButton.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
menu.addEventListener('click', (event) => {
    if (event.target.closest('a, button')) setMenu(false);
});

const modal = document.getElementById('bookingModal');

function openBooking(button) {
    document.getElementById('bookingPackage').value = button.dataset.book;
    document.getElementById('modalTitle').textContent = button.dataset.title;
    document.getElementById('modalPrice').textContent = button.dataset.price;
    modal.showModal();
}

document.querySelectorAll('[data-book]').forEach((button) => {
    button.addEventListener('click', () => openBooking(button));
});

modal.querySelector('[data-close]').addEventListener('click', () => modal.close());
modal.addEventListener('click', (event) => {
    if (event.target === modal) modal.close();
});

// Validation failed on the server: show the form again with its errors.
if ('reopen' in modal.dataset) {
    const button = [...document.querySelectorAll('[data-book]')].find((item) => item.dataset.book === modal.dataset.reopen);
    openBooking(button ?? document.querySelector('[data-book="custom"]'));
}

// After the tour form is sent, go straight to its result or its first error.
window.addEventListener('load', () => {
    document.querySelector('#tourResult, #custom-tour [data-error]')?.scrollIntoView({ behavior: 'instant', block: 'center' });
});
