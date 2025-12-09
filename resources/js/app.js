// resources/js/app.js
import 'bootstrap'
import '../sass/app.scss'

// Simple drag/drop for receipts previews (vanilla)
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.receipt-dropzone').forEach(zone => {
    const input = zone.querySelector('input[type=file]');
    const preview = zone.querySelector('.receipt-preview');

    zone.addEventListener('click', () => input.click());

    ;['dragenter','dragover'].forEach(evt => zone.addEventListener(evt, e => {
      e.preventDefault(); e.stopPropagation();
      zone.classList.add('bg-light');
    }));

    ;['dragleave','drop'].forEach(evt => zone.addEventListener(evt, e => {
      e.preventDefault(); e.stopPropagation();
      zone.classList.remove('bg-light');
    }));

    zone.addEventListener('drop', e => {
      const files = e.dataTransfer.files;
      input.files = files;
      showPreview(files, preview);
    });

    input.addEventListener('change', () => showPreview(input.files, preview));

    function showPreview(files, previewEl) {
      previewEl.innerHTML = '';
      if (!files) return;
      Array.from(files).slice(0,6).forEach(file => {
        const fr = new FileReader();
        fr.onload = (ev) => {
          const img = document.createElement('img');
          img.src = ev.target.result;
          img.style.maxHeight = '80px';
          img.className = 'me-2 mb-2 border';
          previewEl.appendChild(img);
        };
        if (file.type.startsWith('image/')) fr.readAsDataURL(file);
        else {
          const span = document.createElement('span');
          span.className = 'badge bg-secondary me-2 mb-2';
          span.textContent = file.name;
          previewEl.appendChild(span);
        }
      });
    }
  });
});
