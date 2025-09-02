// Module: suratkeluar modal and page behaviors (create + edit + standalone pages)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
  // Use shared attachFlatpickr helper
  try { window.attachFlatpickr('#create_tanggal_surat'); } catch(e){}
  try { window.attachFlatpickr('#edit_tanggal_surat'); } catch(e){}
  try { window.attachFlatpickr('#tanggal_surat'); } catch(e){}

    // File icons map (shared)
    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };

  // Use shared attachFilePreview helper
  try { window.attachFilePreview('#create_file_surat', '#create_filePreview'); } catch(e){}
  try { window.attachFilePreview('#edit_file_surat', '#edit_filePreview'); } catch(e){}
  try { window.attachFilePreview('#file_surat', '#filePreview'); } catch(e){}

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
