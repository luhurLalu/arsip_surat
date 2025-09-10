// Module: surattugas modal and page behaviors (create + edit + standalone pages)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
  try { window.attachFlatpickr('#create_tanggal_tugas'); } catch(e){}
  try { window.attachFlatpickr('#edit_tanggal_tugas'); } catch(e){}
  try { window.attachFlatpickr('#create_tgl_pelaksanaan'); } catch(e){}
  try { window.attachFlatpickr('#edit_tgl_pelaksanaan'); } catch(e){}

    window.fileIcons = window.fileIcons || { pdf: 'bi-file-earmark-pdf-fill text-danger', doc: 'bi-file-earmark-word-fill text-primary', docx: 'bi-file-earmark-word-fill text-primary', jpg: 'bi-file-earmark-image-fill text-warning', jpeg: 'bi-file-earmark-image-fill text-warning', png: 'bi-file-earmark-image-fill text-warning' };

  try { window.attachFilePreview('#create_file_surat_tugas', '#create_filePreview_tugas'); } catch(e){}
  try { window.attachFilePreview('#edit_file_surat_tugas', '#edit_filePreview_tugas'); } catch(e){}
  try { window.attachFilePreview('#file_surat', '#filePreview'); } catch(e){}

    function bindToggle(selId, lainId){ var sel = document.getElementById(selId); var lain = document.getElementById(lainId); if(!sel || !lain) return; function toggle(){ var v=(sel.value||'').toString().trim().toLowerCase(); if(v==='lainnya'){ lain.style.display=''; lain.required=true; } else { lain.style.display='none'; lain.required=false; } } sel.addEventListener('change', toggle); toggle(); }

  bindToggle('create_tujuan_surat_tugas','create_tujuan_surat_lainnya_tugas');
  bindToggle('edit_tujuan_surat','edit_tujuan_surat_lainnya');
  bindToggle('tujuan','tujuan_lainnya');
  });
})();
