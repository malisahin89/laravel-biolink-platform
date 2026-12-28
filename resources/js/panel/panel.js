import {
    ArrowDown, ArrowRight, ArrowUp, Camera, ChartColumn, Check, Copy, Download, ExternalLink, FileText, Globe, GripVertical, History,
    LayoutGrid, Link, LogOut, Moon, Plus, Shield, Sun, Trash2, UserRound, Users, createIcons,
} from 'lucide';
import * as brandIcons from '../brand-icons';
import { bindCopyButtons } from '../clipboard';

export const icons = {
    ArrowDown, ArrowRight, ArrowUp, Camera, ChartColumn, Check, Copy, Download, ExternalLink, FileText, Globe, GripVertical, History,
    LayoutGrid, Link, LogOut, Moon, Plus, Shield, Sun, Trash2, UserRound, Users, ...brandIcons,
};

createIcons({ icons });
bindCopyButtons();

for (const form of document.querySelectorAll('form[data-confirm]')) {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
}

for (const button of document.querySelectorAll('[data-theme-toggle]')) {
    button.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', dark ? 'dark' : 'light');
    });
}
