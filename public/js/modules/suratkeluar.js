// Module: suratkeluar modal behaviors (create + edit)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    // Flatpickr for create/edit date fields
    try { flatpickr('#create_tanggal_surat', {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true}); } catch(e){}
    try { flatpickr('#edit_tanggal_surat', {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true}); } catch(e){}

    // File preview for create
    const inputCreateFile = document.getElementById('create_file_surat');
    const previewCreateFile = document.getElementById('create_filePreview');
    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };
    if (inputCreateFile) {
      inputCreateFile.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return previewCreateFile.innerHTML = '';
        const ext = file.name.split('.').pop().toLowerCase();
        const icon = window.fileIcons[ext] || 'bi-file-earmark-fill text-light';
        const sizeMB = (file.size / 1024 / 1024).toFixed(2);
        previewCreateFile.innerHTML = `<i class="bi ${icon}"></i> ${file.name} (${sizeMB} MB)`;
      });
    }

    // File preview for edit
    var inpfEdit = document.getElementById('edit_file_surat');
    if(inpfEdit){ inpfEdit.addEventListener('change', function(){ var f = this.files[0]; var preview = document.getElementById('edit_filePreview'); if(preview) preview.innerHTML = f ? f.name : ''; }); }

    // Toggle 'Lainnya' behaviors (create/edit)
    function bindToggle(selId, lainId){
      var sel = document.getElementById(selId); var lain = document.getElementById(lainId);
      if(!sel || !lain) return;
      function toggle(){ var v=(sel.value||'').toString().trim().toLowerCase(); if(v==='lainnya'){ lain.style.display=''; lain.required=true; try{ lain.focus(); }catch(e){} }else{ lain.style.display='none'; lain.required=false; lain.value=''; } }
      sel.addEventListener('change', toggle); toggle();
    }
    bindToggle('create_tujuan_surat_keluar','create_tujuan_surat_lainnya_keluar');
    bindToggle('edit_tujuan_surat','edit_tujuan_surat_lainnya');
  });
})();
