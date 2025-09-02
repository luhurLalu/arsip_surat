<!-- 📝 Modal Create Surat Keluar -->
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="modal fade" id="modalCreateSuratKeluar" tabindex="-1" aria-labelledby="modalCreateSuratKeluarLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-info">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCreateSuratKeluarLabel">
          <i class="bi bi-plus-circle-fill text-info me-2"></i> Tambah Surat Keluar
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formCreateSuratKeluar" method="post" enctype="multipart/form-data" class="form-dark" action="<?= base_url('suratkeluar/store') ?>">
        <div class="modal-body">
          <?= csrf_field() ?>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_nomor_surat" class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" id="create_nomor_surat" class="form-control" required value="<?= old('nomor_surat') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_pengirim" class="form-label">Pembuat Surat</label>
              <input type="text" name="pengirim" id="create_pengirim" class="form-control text-uppercase" required value="<?= old('pengirim') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
                <label for="create_tanggal_surat" class="form-label">Tanggal Surat</label>
                <input type="text" name="tanggal_surat" id="create_tanggal_surat" class="form-control" required value="<?= old('tanggal_surat') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_perihal" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="create_perihal" class="form-control text-uppercase" required value="<?= old('perihal') ?>">
            </div>
          </div>
          <div class="mb-4">
            <div class="row">
              <div class="col-md-6">
                <label for="create_file_surat" class="form-label">File Surat (PDF/Gambar/Doc)</label>
                <input type="file" name="file_surat" id="create_file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="create_filePreview" class="mt-2 text-info small"></div>
              </div>
              <div class="col-md-6">
                <label for="create_tujuan_surat_keluar" class="form-label">Tujuan Surat</label>
                <select name="tujuan_surat" id="create_tujuan_surat_keluar" class="form-select text-uppercase" required>
                  <option value="">- Pilih Tujuan Surat -</option>
                  <option value="KEPALA KANTOR">KEPALA KANTOR</option>
                  <option value="KASUBBAG TU">KASUBBAG TU</option>
                  <option value="SEKRETARIAT">SEKRETARIAT</option>
                  <option value="BIMBINGAN MASYARAKAT">BIMBINGAN MASYARAKAT</option>
                  <option value="PENDIDIKAN AGAMA ISLAM">PENDIDIKAN AGAMA ISLAM</option>
                  <option value="PENYELENGGARA HAJI">PENYELENGGARA HAJI</option>
                  <option value="LAINNYA">LAINNYA</option>
                </select>
                <input type="text" name="tujuan_surat_lainnya" id="create_tujuan_surat_lainnya_keluar" class="form-control text-uppercase mt-2" placeholder="Isi tujuan surat lainnya..." style="display:none;" value="<?= old('tujuan_surat_lainnya') ?>">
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
document.addEventListener('DOMContentLoaded', function() {
  // Flatpickr for modal create
  var fpCreate = flatpickr('#create_tanggal_surat', {
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'l, d F Y',
    allowInput: true
  });

  // File preview
  const inputCreateFile = document.getElementById('create_file_surat');
  const previewCreateFile = document.getElementById('create_filePreview');
  window.fileIcons = window.fileIcons || {
    pdf: 'bi-file-earmark-pdf-fill text-danger',
    doc: 'bi-file-earmark-word-fill text-primary',
    docx: 'bi-file-earmark-word-fill text-primary',
    jpg: 'bi-file-earmark-image-fill text-warning',
    jpeg: 'bi-file-earmark-image-fill text-warning',
    png: 'bi-file-earmark-image-fill text-warning'
  };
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

  // Toggle Lainnya (case-insensitive)
  var tujuanSel = document.getElementById('create_tujuan_surat_keluar');
  var tujuanLain = document.getElementById('create_tujuan_surat_lainnya_keluar');
  function toggleCreateLainnya() {
    if (!tujuanSel || !tujuanLain) return;
    var v = (tujuanSel.value || '').toString().trim().toLowerCase();
    if (v === 'lainnya') {
      tujuanLain.style.display = '';
      tujuanLain.required = true;
  try { tujuanLain.focus(); } catch(e) { /* ignore */ }
    } else {
      tujuanLain.style.display = 'none';
      tujuanLain.required = false;
  tujuanLain.value = '';
    }
  }
  if (tujuanSel) {
    tujuanSel.addEventListener('change', toggleCreateLainnya);
    toggleCreateLainnya();
  }

  // Note: previous code intercepted links to /suratkeluar/create to open this modal.
  // That route/view was removed; modal is included directly in the index page.
});
<!-- Module: suratkeluar behavior loaded from centralized module -->
<script src="<?= base_url('js/modules/suratkeluar.js') ?>"></script>
