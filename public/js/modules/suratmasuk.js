// Module: suratmasuk modal behaviors (create + edit)
(function(){
  function initCreateModal() {
    document.getElementById('modalCreateSuratMasuk')?.addEventListener('shown.bs.modal', function(){
      var modal = this;
      var dateEl = modal.querySelector('#create_tanggal_terima'); if(dateEl) flatpickr(dateEl,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
      var tglDisp = modal.querySelector('#create_tgl_disposisi'); if(tglDisp) flatpickr(tglDisp,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
      var inpf = modal.querySelector('#create_file_surat_masuk'); if(inpf) inpf.addEventListener('change', function(){ var f=this.files[0]; var preview = modal.querySelector('#create_filePreview_masuk'); if(preview) preview.innerHTML = f ? f.name : ''; });
    });

    // Toggle 'Lainnya' behavior
    var tujuanSelect = document.getElementById('create_tujuan_surat');
    var tujuanLainnya = document.getElementById('create_tujuan_surat_lainnya');
    function toggleLainnyaCreate() {
      if(!tujuanSelect || !tujuanLainnya) return;
      var v = (tujuanSelect.value||'').toString().trim().toLowerCase();
      if (v === 'lainnya') { tujuanLainnya.style.display = ''; tujuanLainnya.required = true; } else { tujuanLainnya.style.display = 'none'; tujuanLainnya.required = false; tujuanLainnya.value = ''; }
    }
    if(tujuanSelect) { tujuanSelect.addEventListener('change', toggleLainnyaCreate); toggleLainnyaCreate(); }

    // Navbar interception fallback (kept as no-op because routes removed)
    var navCreate = document.querySelector('a[href="'+ (window.BASE_URL||'') + '/suratmasuk/create"]');
    if(navCreate){ navCreate.addEventListener('click', function(e){ e.preventDefault(); var m = document.getElementById('modalCreateSuratMasuk'); if(m) bootstrap.Modal.getOrCreateInstance(m).show(); }); }
  }

  function initEditModal() {
    // Toggle Lainnya for edit
    var tujuanSelect = document.getElementById('edit_tujuan_surat');
    var tujuanLainnya = document.getElementById('edit_tujuan_surat_lainnya');
    function toggleLainnyaEdit() {
      if(!tujuanSelect || !tujuanLainnya) return;
      if (tujuanSelect.value === 'Lainnya') { tujuanLainnya.style.display = ''; tujuanLainnya.required = true; } else { tujuanLainnya.style.display = 'none'; tujuanLainnya.required = false; tujuanLainnya.value = ''; }
    }
    if(tujuanSelect){ tujuanSelect.addEventListener('change', toggleLainnyaEdit); toggleLainnyaEdit(); }

    // Initialize file preview for edit modal
    var inpf = document.getElementById('edit_file_surat_masuk');
    if(inpf){ inpf.addEventListener('change', function(){ var f=this.files[0]; var preview = document.getElementById('edit_filePreview_masuk'); if(preview) preview.innerHTML = f ? f.name : ''; }); }

    // flatpickr for edit fields will be initialized by modal instance show handler elsewhere if needed
  }

  document.addEventListener('DOMContentLoaded', function(){ initCreateModal(); initEditModal(); });
})();
