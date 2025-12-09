// resources/js/receipts.js
// Requires Bootstrap JS for modal (already in app.js by Vite entry)
(() => {
  const MAX_FILES = 8;
  const MAX_TOTAL_BYTES = 20 * 1024 * 1024; // 20 MB total limit
  const MAX_FILE_BYTES = 6 * 1024 * 1024; // 6 MB per file

  // helper to format bytes
  const fmt = (n) => {
    if (n >= 1024*1024) return (n/(1024*1024)).toFixed(2)+' MB';
    if (n >= 1024) return (n/1024).toFixed(1)+' KB';
    return n+' B';
  };

  function createModal() {
    const html = `
<div class="modal fade" id="receiptsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="receiptsForm">
        <div class="modal-header">
          <h5 class="modal-title">Upload Receipts</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div id="dropArea" class="border rounded p-4 text-center" style="min-height:140px;">
            <div class="mb-2">Drag & drop files here, or <button class="btn btn-sm btn-link" id="pickFiles">browse</button></div>
            <div class="text-muted small">Max files: ${MAX_FILES}, max per file: ${fmt(MAX_FILE_BYTES)}, total: ${fmt(MAX_TOTAL_BYTES)}</div>
            <input id="fileInput" name="files[]" type="file" multiple class="d-none" />
          </div>

          <div id="previewList" class="mt-3"></div>

          <div class="alert alert-danger d-none mt-2" id="uploadError"></div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>`;
    document.getElementById('modal-root').innerHTML = html;
    return new bootstrap.Modal(document.getElementById('receiptsModal'));
  }

  function installReceipts(travelRequestId) {
    let modal = createModal();
    const dropArea = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    const previewList = document.getElementById('previewList');
    const pickFiles = document.getElementById('pickFiles');
    const uploadError = document.getElementById('uploadError');

    let files = [];

    const renderPreviews = () => {
      previewList.innerHTML = '';
      let total = 0;
      files.forEach((f, i) => {
        total += f.size;
        const row = document.createElement('div');
        row.className = 'd-flex align-items-center justify-content-between border rounded p-2 mb-2';
        row.innerHTML = `<div class="d-flex align-items-center gap-3">
            <div style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;border-radius:6px;background:#f6f7fb">
              ${f.type.startsWith('image/') ? `<img src="${URL.createObjectURL(f)}" style="max-width:100%;max-height:48px;border-radius:4px" />` : '<svg width="22" height="22" viewBox="0 0 24 24"><path fill="#9aa3b2" d="M6 2h7l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/></svg>'}
            </div>
            <div>
              <div class="fw-semibold">${f.name}</div>
              <div class="small text-muted">${fmt(f.size)} • ${f.type || 'file'}</div>
            </div>
          </div>
          <div>
            <button data-index="${i}" class="btn btn-sm btn-outline-danger removeFile">Remove</button>
          </div>`;
        previewList.appendChild(row);
      });

      const summary = document.createElement('div');
      summary.className = 'small text-muted mt-2';
      summary.textContent = `Files: ${files.length} / ${MAX_FILES}, total: ${fmt(total)}`;
      previewList.appendChild(summary);
    };

    const showError = (msg) => {
      uploadError.classList.remove('d-none');
      uploadError.textContent = msg;
    };

    const hideError = () => {
      uploadError.classList.add('d-none');
      uploadError.textContent = '';
    };

    const validateAndAdd = (selected) => {
      hideError();
      for (const f of selected) {
        if (files.length >= MAX_FILES) { showError(`Maximum ${MAX_FILES} files allowed.`); return; }
        if (f.size > MAX_FILE_BYTES) { showError(`File ${f.name} exceeds per-file limit (${fmt(MAX_FILE_BYTES)}).`); return; }
        let total = files.reduce((s, x) => s + x.size, 0) + f.size;
        if (total > MAX_TOTAL_BYTES) { showError(`Total files exceed limit (${fmt(MAX_TOTAL_BYTES)}).`); return; }
        files.push(f);
      }
      renderPreviews();
    };

    dropArea.addEventListener('dragover', (e) => { e.preventDefault(); dropArea.classList.add('border-primary'); });
    dropArea.addEventListener('dragleave', (e) => { dropArea.classList.remove('border-primary'); });
    dropArea.addEventListener('drop', (e) => {
      e.preventDefault();
      dropArea.classList.remove('border-primary');
      const dt = e.dataTransfer;
      if (dt && dt.files && dt.files.length) validateAndAdd([...dt.files]);
    });

    pickFiles.addEventListener('click', (e) => { e.preventDefault(); fileInput.click(); });
    fileInput.addEventListener('change', (e) => { if (e.target.files && e.target.files.length) validateAndAdd([...e.target.files]); });

    previewList.addEventListener('click', (e) => {
      if (e.target.matches('.removeFile')) {
        const idx = Number(e.target.getAttribute('data-index'));
        files.splice(idx,1);
        renderPreviews();
      }
    });

    // submit
    document.getElementById('receiptsForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      hideError();
      if (!files.length) { showError('No files selected'); return; }
      const form = new FormData();
      files.forEach(f => form.append('files[]', f));
      form.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

      const url = `/travel-requests/${travelRequestId}/expenses`; // expecting POST endpoint
      try {
        const res = await fetch(url, { method: 'POST', body: form, headers: {} });
        const json = await res.json();
        if (!res.ok) {
          showError(json?.message || 'Upload failed');
          return;
        }
        // success
        modal.hide();
        // refresh expenses list (simple reload)
        if (document.getElementById('expensesList')) {
          // pull updated snippet
          const snippet = await fetch(`/travel-requests/${travelRequestId}/expenses/preview`).then(r => r.text());
          document.getElementById('expensesList').innerHTML = snippet;
        }
      } catch(err) {
        showError(err.message || 'Network error');
      }
    });

    return {
      open: (id) => {
        // attach travelRequestId dynamically if required (already passed)
        modal.show();
      }
    };
  }

  // attach event to open button (global)
  document.addEventListener('click', function(e) {
    if (e.target && e.target.id === 'openUpload') {
      const wrapper = e.target.closest('[data-travel-id]') || document;
      const rid = wrapper.getAttribute('data-travel-id') || window.location.pathname.split('/').pop();
      // instantiate
      const inst = installReceipts(rid);
      inst.open();
    }
  });

})();
