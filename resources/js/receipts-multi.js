document.addEventListener('DOMContentLoaded', function(){
    const dropZone = document.getElementById('receipt-dropzone-multi');
    if(!dropZone) return;
    const input = document.getElementById('receipt-input-multi');
    const preview = document.getElementById('receipt-preview-multi');
    const MAX_TOTAL = 10 * 1024 * 1024; // 10 MB total
    const MAX_FILE = 5 * 1024 * 1024; // 5 MB per file
    let totalSize = 0;

    dropZone.addEventListener('click', ()=> input.click());
    dropZone.addEventListener('dragover', (e)=>{ e.preventDefault(); dropZone.classList.add('border-blue-400'); });
    dropZone.addEventListener('dragleave', ()=> dropZone.classList.remove('border-blue-400'));
    dropZone.addEventListener('drop', (e)=>{
        e.preventDefault(); dropZone.classList.remove('border-blue-400');
        handleFiles(e.dataTransfer.files);
    });
    input.addEventListener('change', (e)=> handleFiles(e.target.files));

    function humanSize(bytes){
        if(bytes === 0) return '0 B';
        const i = Math.floor(Math.log(bytes) / Math.log(1024));
        return (bytes / Math.pow(1024, i)).toFixed(2) + ' ' + ['B','KB','MB','GB'][i];
    }

    function handleFiles(files){
        for(let i=0;i<files.length;i++){
            const f = files[i];
            if(f.size > MAX_FILE){ alert(f.name + ' exceeds per-file limit (5 MB).'); continue; }
            if(totalSize + f.size > MAX_TOTAL){ alert('Total attachments exceed 10 MB.'); break; }
            totalSize += f.size;
            const row = document.createElement('div');
            row.className = 'p-2 border rounded mb-2 flex items-center justify-between';
            row.innerHTML = `<div><strong>${f.name}</strong><div class="text-sm">${humanSize(f.size)}</div></div><button type="button" class="remove-btn">Remove</button>`;
            preview.appendChild(row);
            // add file to FormData on submit by storing in an array
            if(!window._selectedFiles) window._selectedFiles = [];
            window._selectedFiles.push(f);
        }
    }

    preview.addEventListener('click', function(e){
        if(e.target.classList.contains('remove-btn')){
            const row = e.target.closest('div');
            row.remove();
        }
    });

    // intercept form submit to send FormData with selected files
    const form = document.getElementById('expense-form');
    if(form){
        form.addEventListener('submit', function(e){
            if(window._selectedFiles && window._selectedFiles.length){
                e.preventDefault();
                const fd = new FormData(form);
                window._selectedFiles.forEach((f,i)=> fd.append('receipts[]', f));
                fetch(form.action, { method: 'POST', body: fd, headers: {'X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN': document.querySelector('input[name=_token]').value} })
                .then(r=> r.json().catch(()=>r.text()))
                .then(resp=> location.reload())
                .catch(err=> alert('Upload failed'))
            }
        });
    }
});
