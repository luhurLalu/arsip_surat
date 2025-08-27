<!-- 📝 Modal Create Surat Tugas -->
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="modal fade" id="modalCreateSuratTugas" tabindex="-1" aria-labelledby="modalCreateSuratTugasLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-success">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCreateSuratTugasLabel">
          <i class="bi bi-plus-circle-fill text-success me-2"></i> Tambah Surat Tugas
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formCreateSuratTugas" method="post" enctype="multipart/form-data" class="form-dark" action="<?= base_url('surattugas/store') ?>">
        <div class="modal-body">
          <?= csrf_field() ?>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_nomor_surat_tugas" class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" id="create_nomor_surat_tugas" class="form-control" required value="<?= old('nomor_surat') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_tujuan_tugas" class="form-label">Pembuat Surat</label>
              <input type="text" name="tujuan" id="create_tujuan_tugas" class="form-control text-uppercase" required value="<?= old('tujuan') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_tanggal_tugas" class="form-label">Tanggal Tugas</label>
              <input type="text" name="tanggal_tugas" id="create_tanggal_tugas" class="form-control" required value="<?= old('tanggal_tugas') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_perihal_tugas" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="create_perihal_tugas" class="form-control text-uppercase" required value="<?= old('perihal') ?>">
            </div>
          </div>
          <div class="mb-4">
            <div class="row">
              <div class="col-md-6">
                <label for="create_file_surat_tugas" class="form-label">File Surat (Opsional)</label>
                <input type="file" name="file_surat" id="create_file_surat_tugas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="create_filePreview_tugas" class="mt-2 text-info small"></div>
              </div>
              <div class="col-md-6">
                <label for="create_tujuan_surat_tugas" class="form-label">Tujuan Surat</label>
                <select name="tujuan_surat" id="create_tujuan_surat_tugas" class="form-select text-uppercase" required>
                  <option value="">- Pilih Tujuan Surat -</option>
                  <option value="KEPALA KANTOR">KEPALA KANTOR</option>
                  <option value="KASUBBAG TU">KASUBBAG TU</option>
                  <option value="SEKRETARIAT">SEKRETARIAT</option>
                  <option value="BIMBINGAN MASYARAKAT">BIMBINGAN MASYARAKAT</option>
                  <option value="PENDIDIKAN AGAMA ISLAM">PENDIDIKAN AGAMA ISLAM</option>
                  <option value="PENYELENGGARA HAJI">PENYELENGGARA HAJI</option>
                  <option value="LAINNYA">LAINNYA</option>
                </select>
                <input type="text" name="tujuan_surat_lainnya" id="create_tujuan_surat_lainnya_tugas" class="form-control text-uppercase mt-2" placeholder="Isi tujuan surat lainnya..." style="display:none;" value="<?= old('tujuan_surat_lainnya') ?>">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top pt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm text-dark">
            <i class="bi bi-save-fill"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var fp = flatpickr('#create_tanggal_tugas', {
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'l, d F Y',
    allowInput: true
  });

  const inputFile = document.getElementById('create_file_surat_tugas');
  const preview = document.getElementById('create_filePreview_tugas');
  window.fileIcons = window.fileIcons || {
    pdf: 'bi-file-earmark-pdf-fill text-danger',
    doc: 'bi-file-earmark-word-fill text-primary',
    docx: 'bi-file-earmark-word-fill text-primary',
    jpg: 'bi-file-earmark-image-fill text-warning',
    jpeg: 'bi-file-earmark-image-fill text-warning',
    png: 'bi-file-earmark-image-fill text-warning'
  };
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
  function toggleLainnya() {
    if (!sel || !lain) return;
    var v = (sel.value || '').toString().trim().toLowerCase();
    if (v === 'lainnya') { lain.style.display = ''; lain.required = true; } else { lain.style.display = 'none'; lain.required = false; }
  }
  if (sel) { sel.addEventListener('change', toggleLainnya); toggleLainnya(); }

  document.querySelectorAll('a[href$="/surattugas/create"]').forEach(function(a){
    a.addEventListener('click', function(e){ e.preventDefault(); var m = new bootstrap.Modal(document.getElementById('modalCreateSuratTugas')); m.show(); });
  });
});
</script>
