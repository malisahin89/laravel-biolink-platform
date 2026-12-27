import persist from '@alpinejs/persist';
import Alpine from 'alpinejs';

Alpine.plugin(persist);
window.Alpine = Alpine;
Alpine.start();

// Header search: the button and Ctrl/Cmd+K focus the input. Auth pages have no search field.
const searchInput = document.getElementById('search-input');

if (searchInput) {
    document.getElementById('search-button')?.addEventListener('click', () => searchInput.focus());

    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key === 'k') {
            event.preventDefault();
            searchInput.focus();
        }
    });
}
