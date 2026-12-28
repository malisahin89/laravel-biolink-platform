import { ArrowRight, ArrowUpRight, Check, Copy, createIcons, Eye, EyeOff, Mail, Phone } from 'lucide';
import * as brandIcons from './brand-icons';

createIcons({
    icons: { ArrowRight, ArrowUpRight, Check, Copy, Eye, EyeOff, Mail, Phone, ...brandIcons },
});

// Home page: preview the address a new account gets (mirrors Str::slug(name + surname)).
const slugInput = document.querySelector('[data-slug-input]');

if (slugInput) {
    const output = document.querySelector('[data-slug-output]');
    const fallback = output.textContent;

    slugInput.addEventListener('input', () => {
        const slug = slugInput.value
            .toLocaleLowerCase('tr')
            .replaceAll('ı', 'i')
            .normalize('NFD')
            .replace(/[^a-z0-9]/g, '');

        output.textContent = slug || fallback;
    });
}

for (const toggle of document.querySelectorAll('[data-password-toggle]')) {
    toggle.addEventListener('click', () => {
        const input = document.getElementById(toggle.dataset.passwordToggle);
        const reveal = input.type === 'password';

        input.type = reveal ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(reveal));
        toggle.querySelectorAll('svg').forEach((icon) => icon.classList.toggle('hidden'));
    });
}

const dialog = document.querySelector('dialog');

if (dialog) {
    document.querySelector('[data-dialog-open]')?.addEventListener('click', () => dialog.showModal());
    dialog.addEventListener('click', () => dialog.close());
}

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

const copyButton = document.querySelector('[data-copy]');

if (copyButton) {
    const label = copyButton.querySelector('[data-copy-label]');
    const original = label.textContent;

    copyButton.addEventListener('click', async () => {
        try {
            await copyText(copyButton.dataset.copy);
            label.textContent = 'Kopyalandı';
        } catch {
            label.textContent = 'Kopyalanamadı';
        }

        setTimeout(() => (label.textContent = original), 2000);
    });
}
