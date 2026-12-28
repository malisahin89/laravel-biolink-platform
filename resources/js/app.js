import { ArrowRight, ArrowUpRight, Check, Copy, createIcons, Eye, EyeOff, Mail, Phone } from 'lucide';
import * as brandIcons from './brand-icons';
import { bindCopyButtons } from './clipboard';

createIcons({
    icons: { ArrowRight, ArrowUpRight, Check, Copy, Eye, EyeOff, Mail, Phone, ...brandIcons },
});

// Mirrors Str::slug(name + surname), which names an account that chose no username.
const slugify = (value) => value
    .toLocaleLowerCase('tr')
    .replaceAll('ı', 'i')
    .normalize('NFD')
    .replace(/[^a-z0-9]/g, '');

// Registration: suggest a username until the visitor types their own.
const username = document.querySelector('[data-username]');

if (username) {
    const { name, surname } = username.form.elements;
    const warning = document.querySelector('[data-username-error]');
    let suggest = username.value === '';
    let timer;

    // Asks the server once typing pauses. An answer about an older value is dropped.
    const check = () => {
        clearTimeout(timer);
        warning.hidden = true;
        username.setAttribute('aria-invalid', 'false');

        const value = username.value;

        if (value === '') {
            return;
        }

        timer = setTimeout(async () => {
            const response = await fetch(`${username.dataset.username}?${new URLSearchParams({ username: value })}`, {
                headers: { Accept: 'application/json' },
            }).catch(() => null);

            // Without an answer the form still checks on submit.
            if (!response?.ok || username.value !== value) {
                return;
            }

            const { error } = await response.json();

            if (error) {
                warning.textContent = error;
                warning.hidden = false;
                username.setAttribute('aria-invalid', 'true');
            }
        }, 400);
    };

    const fill = () => {
        if (suggest) {
            username.value = slugify(name.value + surname.value).slice(0, 50);
            check();
        }
    };

    name.addEventListener('input', fill);
    surname.addEventListener('input', fill);
    username.addEventListener('input', () => {
        suggest = username.value === '';
        check();
    });
}

// Home page: preview the suggested address.
const slugInput = document.querySelector('[data-slug-input]');

if (slugInput) {
    const output = document.querySelector('[data-slug-output]');
    const fallback = output.textContent;

    slugInput.addEventListener('input', () => {
        const slug = slugify(slugInput.value);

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

bindCopyButtons();
