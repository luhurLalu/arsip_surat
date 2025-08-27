<!-- 📝 Modal Create Surat Masuk (mirror of edit form) -->
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="modal fade" id="modalCreateSuratMasuk" tabindex="-1" aria-labelledby="modalCreateSuratMasukLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-info">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCreateSuratMasukLabel">
          <i class="bi bi-plus-circle-fill text-info me-2"></i> Tambah Surat Masuk
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formCreateSuratMasuk" method="post" enctype="multipart/form-data" class="form-dark" action="<?= base_url('suratmasuk/store') ?>">
        <div class="modal-body">
          <?= csrf_field() ?>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_nomor_surat_masuk" class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" id="create_nomor_surat_masuk" class="form-control" required value="<?= old('nomor_surat') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_pengirim" class="form-label">Asal Surat</label>
              <input type="text" name="pengirim" id="create_pengirim" class="form-control text-uppercase" required value="<?= old('pengirim') ?>">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_tanggal_terima" class="form-label">Tanggal Terima</label>
              <input type="text" name="tanggal_terima" id="create_tanggal_terima" class="form-control" required value="<?= old('tanggal_terima') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_perihal_masuk" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="create_perihal_masuk" class="form-control text-uppercase" required value="<?= old('perihal') ?>">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_isi_disposisi" class="form-label">Isi Disposisi</label>
              <input type="text" name="isi_disposisi" id="create_isi_disposisi" class="form-control" placeholder="Ringkasan disposisi (opsional)" value="<?= old('isi_disposisi') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_tgl_disposisi" class="form-label">Tgl Disposisi</label>
              <input type="text" name="tgl_disposisi" id="create_tgl_disposisi" class="form-control" placeholder="YYYY-MM-DD" value="<?= old('tgl_disposisi') ?>">
            </div>
          </div>

          <div class="mb-4">
            <div class="row">
              <div class="col-md-6">
                <label for="create_file_surat_masuk" class="form-label">Ganti File (Opsional)</label>
                <input type="file" name="file_surat" id="create_file_surat_masuk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="create_filePreview_masuk" class="mt-2 text-info small"></div>
              </div>
              <div class="col-md-6">
                <label for="create_tujuan_surat" class="form-label">Tujuan Surat</label>
                <?php $presetTujuan = [ 'KEPALA KANTOR','KASUBBAG TU','SEKRETARIAT','BIMBINGAN MASYARAKAT ISLAM','PENDIDIKAN AGAMA ISLAM','PENYELENGGARA HAJI' ]; ?>
                <select name="tujuan_surat" id="create_tujuan_surat" class="form-select text-uppercase" required>
                  <option value="">- Pilih Tujuan Surat -</option>
                  <?php foreach ($presetTujuan as $opt): ?>
                    <option value="<?= $opt ?>" <?= old('tujuan_surat')==$opt?'selected':'' ?>><?= $opt ?></option>
                  <?php endforeach; ?>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <input type="text" name="tujuan_surat_lainnya" id="create_tujuan_surat_lainnya" class="form-control text-uppercase mt-2" placeholder="Isi tujuan surat lainnya..." style="display:none;" value="<?= old('tujuan_surat_lainnya') ?>">
                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    var tujuanSelect = document.getElementById('create_tujuan_surat');
                    var tujuanLainnya = document.getElementById('create_tujuan_surat_lainnya');
                    function toggleLainnya() {
                      var v = (tujuanSelect.value||'').toString().trim().toLowerCase();
                      if (v === 'lainnya') {
                        tujuanLainnya.style.display = '';
                        tujuanLainnya.required = true;
                      } else {
                        tujuanLainnya.style.display = 'none';
                        tujuanLainnya.required = false;
                        tujuanLainnya.value = '';
                      }
                    }
                    tujuanSelect.addEventListener('change', toggleLainnya);
                    toggleLainnya();
                  });
                </script>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top pt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info btn-sm text-dark">
            <i class="bi bi-save-fill"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('modalCreateSuratMasuk')?.addEventListener('shown.bs.modal', function(){
  var modal = this;
  var dateEl = modal.querySelector('#create_tanggal_terima'); if(dateEl) flatpickr(dateEl,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
  var tglDisp = modal.querySelector('#create_tgl_disposisi'); if(tglDisp) flatpickr(tglDisp,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
  var inpf = modal.querySelector('#create_file_surat_masuk'); if(inpf) inpf.addEventListener('change', function(){ var f=this.files[0]; var preview = modal.querySelector('#create_filePreview_masuk'); if(preview) preview.innerHTML = f ? f.name : ''; });
});

document.addEventListener('DOMContentLoaded', function(){
  var navCreate = document.querySelector('a[href="<?= base_url('suratmasuk/create') ?>"]');
  if(navCreate){ navCreate.addEventListener('click', function(e){ e.preventDefault(); var m = document.getElementById('modalCreateSuratMasuk'); if(m) bootstrap.Modal.getOrCreateInstance(m).show(); }); }
});
</script>
<!-- 📝 Modal Create Surat Masuk (visual copy of edit modal) -->
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="modal fade" id="modalCreateSuratMasuk" tabindex="-1" aria-labelledby="modalCreateSuratMasukLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-info">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCreateSuratMasukLabel">
          <i class="bi bi-plus-circle-fill text-info me-2"></i> Tambah Surat Masuk
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formCreateSuratMasuk" method="post" enctype="multipart/form-data" class="form-dark" action="<?= base_url('suratmasuk/store') ?>">
        <div class="modal-body">
          <?= csrf_field() ?>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_nomor_surat_masuk" class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" id="create_nomor_surat_masuk" class="form-control" required value="<?= old('nomor_surat') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_pengirim" class="form-label">Asal Surat</label>
              <input type="text" name="pengirim" id="create_pengirim" class="form-control text-uppercase" required value="<?= old('pengirim') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_tanggal_terima" class="form-label">Tanggal Terima</label>
              <input type="text" name="tanggal_terima" id="create_tanggal_terima" class="form-control" required value="<?= old('tanggal_terima') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_perihal_masuk" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="create_perihal_masuk" class="form-control text-uppercase" required value="<?= old('perihal') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_isi_disposisi" class="form-label">Isi Disposisi</label>
              <input type="text" name="isi_disposisi" id="create_isi_disposisi" class="form-control" placeholder="Ringkasan disposisi (opsional)" value="<?= old('isi_disposisi') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_tgl_disposisi" class="form-label">Tgl Disposisi</label>
              <input type="text" name="tgl_disposisi" id="create_tgl_disposisi" class="form-control" placeholder="YYYY-MM-DD" value="<?= old('tgl_disposisi') ?>">
            </div>
          </div>
          <div class="mb-4">
            <div class="row">
              <div class="col-md-6">
                <label for="create_file_surat_masuk" class="form-label">File (opsional)</label>
                <input type="file" name="file_surat" id="create_file_surat_masuk" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="create_filePreview_masuk" class="mt-2 text-info small"></div>
              </div>
              <div class="col-md-6">
                <label for="create_tujuan_surat" class="form-label">Tujuan Surat</label>
                <?php $presetTujuan = [ 'KEPALA KANTOR','KASUBBAG TU','SEKRETARIAT','BIMBINGAN MASYARAKAT ISLAM','PENDIDIKAN AGAMA ISLAM','PENYELENGGARA HAJI' ]; ?>
                <select name="tujuan_surat" id="create_tujuan_surat" class="form-select text-uppercase" required>
                  <option value="">- Pilih Tujuan Surat -</option>
                  <?php foreach ($presetTujuan as $opt): ?>
                    <option value="<?= $opt ?>" <?= old('tujuan_surat')==$opt?'selected':'' ?>><?= $opt ?></option>
                  <?php endforeach; ?>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <input type="text" name="tujuan_surat_lainnya" id="create_tujuan_surat_lainnya" class="form-control text-uppercase mt-2" placeholder="Isi tujuan surat lainnya..." style="display:none;" value="<?= old('tujuan_surat_lainnya') ?>">
                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    var tujuanSelect = document.getElementById('create_tujuan_surat');
                    var tujuanLainnya = document.getElementById('create_tujuan_surat_lainnya');
                    function toggleLainnya() {
                      if ((tujuanSelect.value || '').toString().trim().toLowerCase() === 'lainnya') {
                        tujuanLainnya.style.display = '';
                        tujuanLainnya.required = true;
                      } else {
                        tujuanLainnya.style.display = 'none';
                        tujuanLainnya.required = false;
                        tujuanLainnya.value = '';
                      }
                    }
                    tujuanSelect.addEventListener('change', toggleLainnya);
                    toggleLainnya();
                  });
                </script>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top pt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info btn-sm text-dark">
            <i class="bi bi-save-fill"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Initialize modal-scoped flatpickr and file preview when modal shown
document.getElementById('modalCreateSuratMasuk')?.addEventListener('shown.bs.modal', function(){
  var modal = this;
  var dateEl = modal.querySelector('#create_tanggal_terima'); if(dateEl) flatpickr(dateEl,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
  var tglDisp = modal.querySelector('#create_tgl_disposisi'); if(tglDisp) flatpickr(tglDisp,{dateFormat:'Y-m-d',altInput:true,altFormat:'l, d F Y',allowInput:true});
  var inpf = modal.querySelector('#create_file_surat_masuk'); if(inpf) inpf.addEventListener('change', function(){ var f=this.files[0]; var preview = modal.querySelector('#create_filePreview_masuk'); if(preview) preview.innerHTML = f ? f.name : ''; });
});

// If navbar link to create page exists, intercept and open modal instead
document.addEventListener('DOMContentLoaded', function(){
  var navCreate = document.querySelector('a[href="<?= base_url('suratmasuk/create') ?>"]');
  if(navCreate){ navCreate.addEventListener('click', function(e){ e.preventDefault(); var m = document.getElementById('modalCreateSuratMasuk'); if(m) bootstrap.Modal.getOrCreateInstance(m).show(); }); }
});
</script>
