document.querySelector('[data-copy]')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;
    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = 'Email tersalin';
    } catch {
        button.textContent = button.dataset.copy; // gagal menyalin: tampilkan alamatnya
    }
});

// Tandai menu sesuai bagian yang sedang dibaca.
const links = document.querySelectorAll('nav a[href^="#"]');
const spy = new IntersectionObserver((entries) => entries.forEach((entry) => {
    const link = document.querySelector(`nav a[href="#${entry.target.id}"]`);
    if (entry.isIntersecting) {
        links.forEach((l) => l.removeAttribute('aria-current'));
        link.setAttribute('aria-current', 'true');
    } else {
        link.removeAttribute('aria-current');
    }
}), { rootMargin: '-40% 0px -59% 0px' });
links.forEach((link) => spy.observe(document.querySelector(link.hash)));

// Galeri: panah, titik penanda, dan geser jari selalu selaras.
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const slides = gallery.querySelector('.slides');
    const dots = gallery.querySelectorAll('.dots button');
    const steps = gallery.querySelectorAll('[data-step]');
    const last = slides.children.length - 1;
    const width = () => slides.children[1].offsetLeft - slides.children[0].offsetLeft;
    const current = () => Math.round(slides.scrollLeft / width());
    const behavior = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    const go = (index) => slides.scrollTo({ left: Math.min(last, Math.max(0, index)) * width(), behavior });
    const sync = () => {
        const index = current();
        dots.forEach((dot, i) => (i === index ? dot.setAttribute('aria-current', 'true') : dot.removeAttribute('aria-current')));
        steps[0].disabled = index === 0;
        steps[1].disabled = index === last;
    };

    slides.addEventListener('scroll', sync, { passive: true });
    dots.forEach((dot, i) => dot.addEventListener('click', () => go(i)));
    steps.forEach((button) => button.addEventListener('click', () => go(current() + Number(button.dataset.step))));
    gallery.querySelector('.slider').hidden = false;
    sync();
});

// Menu garis tiga di HP. Tanpa JavaScript, menu tetap tampil biasa.
const toggle = document.querySelector('.menu');
const nav = document.getElementById('menu');
const setMenu = (open) => {
    nav.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', String(open));
};
document.documentElement.classList.add('js');
toggle.hidden = false;
toggle.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
nav.addEventListener('click', () => setMenu(false));
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !nav.classList.contains('open')) return;
    setMenu(false);
    toggle.focus();
});
document.addEventListener('click', (event) => {
    if (!event.target.closest('.top')) setMenu(false);
});

// Hapus tautan demo yang websitenya sudah mati. Bila pengecekannya sendiri gagal, tautan dibiarkan.
document.querySelectorAll('a[data-cek]').forEach(async (link) => {
    try {
        const response = await fetch(link.dataset.cek);
        if (!response.ok || (await response.json()).hidup !== false) return;
        const actions = link.parentElement;
        link.remove();
        if (!actions.children.length) actions.remove();
    } catch {}
});
