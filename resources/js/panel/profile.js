import Inputmask from 'inputmask';

new Inputmask({
    // "9" is a digit placeholder, so the one in the country code has to be escaped.
    mask: '+\\90 (999) 999 99 99',
    showMaskOnHover: false,
    showMaskOnFocus: false,
    placeholder: ' ',
    rightAlign: false,
}).mask(document.getElementById('phone'));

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
