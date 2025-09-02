// Module: suratkeluar modal and page behaviors (create + edit + standalone pages)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    // helper: safe flatpickr attach
    function attachFlatpickr(selector){ try{ var el = document.querySelector(selector); if(el) flatpickr(selector, {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true, defaultDate: el.value || null}); }catch(e){} }

    // Attach to modal-specific and page-specific fields
    attachFlatpickr('#create_tanggal_surat');
    attachFlatpickr('#edit_tanggal_surat');
    attachFlatpickr('#tanggal_surat');

    // File icons map (shared)
    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };

    // Generic file preview binder for various ids
    function bindFilePreview(inputId, previewId){
      var inp = document.getElementById(inputId); if(!inp) return;
      var prev = document.getElementById(previewId);
      inp.addEventListener('change', function(){
        var file = this.files && this.files[0];
        if(!prev) return;
        if(!file){ prev.innerHTML = ''; return; }
        var ext = (file.name.split('.').pop()||'').toLowerCase();
        var icon = window.fileIcons[ext] || 'bi-file-earmark-fill text-light';
        var sizeMB = (file.size / 1024 / 1024).toFixed(2);
        prev.innerHTML = `<i class="bi ${icon}"></i> ${file.name} (${sizeMB} MB)`;
      });
    }

    // Bind common ids used in modal and standalone edit pages
    bindFilePreview('create_file_surat', 'create_filePreview');
    bindFilePreview('edit_file_surat', 'edit_filePreview');
    bindFilePreview('file_surat', 'filePreview');

    // Toggle 'Lainnya' behaviors (create/edit/page)
    function bindToggle(selId, lainId){
      var sel = document.getElementById(selId); var lain = document.getElementById(lainId);
      if(!sel || !lain) return;
      function toggle(){ var v=(sel.value||'').toString().trim().toLowerCase(); if(v==='lainnya'){ lain.style.display=''; lain.required=true; try{ lain.focus(); }catch(e){} }else{ lain.style.display='none'; lain.required=false; /* keep value in case server expects it? clear to be safe */ lain.value=''; } }
      sel.addEventListener('change', toggle); toggle();
    }

    bindToggle('create_tujuan_surat_keluar','create_tujuan_surat_lainnya_keluar');
    bindToggle('edit_tujuan_surat','edit_tujuan_surat_lainnya');
    bindToggle('tujuan_surat','tujuan_surat_lainnya');
  });
})();
