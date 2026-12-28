import { createIcons } from 'lucide';
import Sortable from 'sortablejs';
import { icons } from './panel';

const form = document.getElementById('linkForm');
const list = document.getElementById('linkList');
const template = document.getElementById('linkRowTemplate');
const addButton = document.getElementById('addLink');
const emptyState = document.getElementById('emptyState');
const status = document.getElementById('unsaved');
const max = Number(list.dataset.max);
let nextIndex = Number(list.dataset.nextIndex);
let dirty = false;

function refresh() {
    emptyState.hidden = list.children.length > 0;
    addButton.disabled = list.children.length >= max;
}

function changed() {
    dirty = true;
    status.hidden = false;
    refresh();
}

new Sortable(list, { animation: 150, handle: '[data-handle]', ghostClass: 'opacity-40', onEnd: changed });

addButton.addEventListener('click', () => {
    list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
    createIcons({ icons });
    list.lastElementChild.querySelector('input').focus();
    changed();
});

// The arrow buttons make reordering possible without a pointer.
list.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    const row = button?.closest('li');

    if (!row) {
        return;
    }

    if ('remove' in button.dataset) {
        row.remove();
        changed();
        return;
    }

    const up = button.dataset.move === 'up';
    const sibling = up ? row.previousElementSibling : row.nextElementSibling;

    if (sibling) {
        sibling[up ? 'before' : 'after'](row);
        button.focus();
        changed();
    }
});

form.addEventListener('input', changed);
form.addEventListener('submit', () => (dirty = false));
window.addEventListener('beforeunload', (event) => {
    if (dirty) {
        event.preventDefault();
    }
});

refresh();
