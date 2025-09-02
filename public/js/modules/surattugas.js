// Module: surattugas modal behaviors (create + edit)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    try { flatpickr('#create_tanggal_tugas', {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true}); } catch(e){}
    try { flatpickr('#edit_tanggal_surat', {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true}); } catch(e){}

    const inputFile = document.getElementById('create_file_surat_tugas');
    const preview = document.getElementById('create_filePreview_tugas');
    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };
    if (inputFile) {
      inputFile.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return preview.innerHTML = '';
        const ext = file.name.split('.').pop().toLowerCase();
        const icon = window.fileIcons[ext] || 'bi-file-earmark-fill text-light';
        const sizeMB = (file.size / 1024 / 1024).toFixed(2);
        preview.innerHTML = `<i class="bi ${icon}"></i> ${file.name} (${sizeMB} MB)`;
      });
    }

    var sel = document.getElementById('create_tujuan_surat_tugas');
    var lain = document.getElementById('create_tujuan_surat_lainnya_tugas');
    function toggleLainnya() { if(!sel || !lain) return; var v=(sel.value||'').toString().trim().toLowerCase(); if(v==='lainnya'){ lain.style.display=''; lain.required=true; } else { lain.style.display='none'; lain.required=false; } }
    if(sel){ sel.addEventListener('change', toggleLainnya); toggleLainnya(); }
  });
})();
