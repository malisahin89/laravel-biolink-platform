import Sortable from 'sortablejs';

const list = document.getElementById('linkList');
const template = document.getElementById('linkRowTemplate');
let nextIndex = Number(list.dataset.nextIndex);

new Sortable(list, { animation: 150, ghostClass: 'bg-gray-200' });

document.getElementById('addLink').addEventListener('click', () => {
    list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
});

list.addEventListener('click', (event) => {
    event.target.closest('[data-remove-link]')?.closest('li').remove();
});

const toast = document.getElementById('success-toast');

if (toast) {
    setTimeout(() => toast.remove(), 3000);
}
