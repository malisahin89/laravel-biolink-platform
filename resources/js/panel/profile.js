// Choosing a file uploads it right away.
const photoInput = document.getElementById('profile_photo');

photoInput.addEventListener('change', () => {
    if (photoInput.files.length) {
        photoInput.form.requestSubmit();
    }
});

const bio = document.getElementById('bio');
const counter = document.getElementById('bioCount');
const count = () => (counter.textContent = bio.value.length);

bio.addEventListener('input', count);
count();
