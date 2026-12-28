async function copyText(text) {
    // The clipboard API only exists on HTTPS and localhost.
    if (navigator.clipboard) {
        return navigator.clipboard.writeText(text);
    }

    const area = Object.assign(document.createElement('textarea'), { value: text });
    document.body.append(area);
    area.select();
    const copied = document.execCommand('copy');
    area.remove();

    if (!copied) {
        throw new Error('Copy failed');
    }
}

export function bindCopyButtons() {
    for (const button of document.querySelectorAll('[data-copy]')) {
        const label = button.querySelector('[data-copy-label]');
        const original = label.textContent;

        button.addEventListener('click', async () => {
            try {
                await copyText(button.dataset.copy);
                label.textContent = 'Kopyalandı';
            } catch {
                label.textContent = 'Kopyalanamadı';
            }

            setTimeout(() => (label.textContent = original), 2000);
        });
    }
}
