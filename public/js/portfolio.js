const buttons = document.querySelectorAll('[data-lens]');
const items = document.querySelectorAll('[data-bidang]');

buttons.forEach((button) => button.addEventListener('click', () => {
    const lens = button.dataset.lens;
    let count = 0;

    buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
    items.forEach((item) => {
        const match = lens === 'semua' || item.dataset.bidang.split(' ').includes(lens);
        item.classList.toggle('dim', !match);
        item.classList.toggle('hit', match && lens !== 'semua');
        if (match) count++;
    });
    document.getElementById('lens-status').textContent = `${count} bagian relevan disorot`;
}));

document.querySelector('[data-copy]')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;
    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = 'Email tersalin';
    } catch {
        button.textContent = 'Gagal menyalin, pilih email di atas';
    }
});
