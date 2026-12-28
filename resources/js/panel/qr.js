import QRCode from 'qrcode';

const canvas = document.getElementById('qrCode');
const download = document.getElementById('qrDownload');

// Always dark on white, whatever the theme, so that scanners can read it.
await QRCode.toCanvas(canvas, canvas.dataset.url, { width: 640, margin: 2 });
canvas.style.width = canvas.style.height = '10rem';

download.href = canvas.toDataURL('image/png');
download.hidden = false;
