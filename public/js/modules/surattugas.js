// Module: surattugas modal and page behaviors (create + edit + standalone pages)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    function attachFlatpickr(selector){ try{ var el = document.querySelector(selector); if(el) flatpickr(selector, {dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true, defaultDate: el.value || null}); }catch(e){} }
    attachFlatpickr('#create_tanggal_tugas');
    attachFlatpickr('#edit_tanggal_surat');
    attachFlatpickr('#tanggal_tugas');

    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };

    function bindFile(inputId, previewId){ var inp = document.getElementById(inputId); if(!inp) return; var prev = document.getElementById(previewId); inp.addEventListener('change', function(){ var f = this.files && this.files[0]; if(!prev) return; if(!f){ prev.innerHTML=''; return; } var ext=(f.name.split('.').pop()||'').toLowerCase(); var icon=window.fileIcons[ext]||'bi-file-earmark-fill text-light'; var sizeMB=(f.size/1024/1024).toFixed(2); prev.innerHTML = `<i class="bi ${icon}"></i> ${f.name} (${sizeMB} MB)`; }); }

    bindFile('create_file_surat_tugas','create_filePreview_tugas');
    bindFile('edit_file_surat','edit_filePreview');
    bindFile('file_surat','filePreview');

    function bindToggle(selId, lainId){ var sel = document.getElementById(selId); var lain = document.getElementById(lainId); if(!sel || !lain) return; function toggle(){ var v=(sel.value||'').toString().trim().toLowerCase(); if(v==='lainnya'){ lain.style.display=''; lain.required=true; } else { lain.style.display='none'; lain.required=false; } } sel.addEventListener('change', toggle); toggle(); }

    bindToggle('create_tujuan_surat_tugas','create_tujuan_surat_lainnya_tugas');
    bindToggle('tujuan','tujuan_lainnya');
  });
})();
