import Inputmask from 'inputmask';

new Inputmask({
    // "9" is a digit placeholder, so the one in the country code has to be escaped.
    mask: '+\\90 (999) 999 99 99',
    showMaskOnHover: false,
    showMaskOnFocus: false,
    placeholder: ' ',
    rightAlign: false,
}).mask(document.getElementById('phone'));

const fileInput = document.getElementById('profilePhotoInput');
const triggerButton = document.getElementById('photoTriggerButton');
const submitButton = document.getElementById('submitPhotoBtn');
const previewImage = document.getElementById('profilePreview');

triggerButton.addEventListener('click', () => fileInput.click());

fileInput.addEventListener('change', () => {
    const [file] = fileInput.files;

    if (!file) {
        return;
    }

    previewImage.src = URL.createObjectURL(file);
    triggerButton.classList.add('hidden');
    submitButton.classList.remove('hidden');
});
