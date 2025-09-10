<!-- 📝 Modal Create Surat Tugas -->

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
              <label for="create_tujuan_tugas" class="form-label">Pelaksana</label>
              <input type="text" name="tujuan" id="create_tujuan_tugas" class="form-control text-uppercase" required value="<?= old('tujuan') ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="create_tanggal_tugas" class="form-label">Tanggal Surat</label>
              <input type="text" name="tanggal_tugas" id="create_tanggal_tugas" class="form-control" required value="<?= old('tanggal_tugas') ?>">
            </div>
            <div class="col-md-6">
              <label for="create_perihal_tugas" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="create_perihal_tugas" class="form-control text-uppercase" required value="<?= old('perihal') ?>">
            </div>
          </div>
          <div class="mb-4">
            <div class="row align-items-end">
              <div class="col-md-6">
                <label for="create_tujuan_surat_tugas" class="form-label">Kegiatan</label>
                <select name="tujuan_surat" id="create_tujuan_surat_tugas" class="form-select text-uppercase" required>
                  <option value="">- Pilih Siapa yg Berkegiatan -</option>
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
              <div class="col-md-6">
                <label for="create_tgl_pelaksanaan" class="form-label">Tanggal Pelaksanaan</label>
                <input type="text" name="tgl_pelaksanaan" id="create_tgl_pelaksanaan" class="form-control" placeholder="YYYY-MM-DD" value="<?= old('tgl_pelaksanaan') ?>">
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12">
                <label for="create_file_surat_tugas" class="form-label">File Surat (Opsional)</label>
                <input type="file" name="file_surat" id="create_file_surat_tugas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="create_filePreview_tugas" class="mt-2 text-info small"></div>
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

<!-- Module: surattugas behavior loaded from centralized module -->
<script src="<?= base_url('js/modules/surattugas.js') ?>" defer></script>
<script>
  // Ensure flatpickr is attached when the create modal is opened (hosting edge cases)
  document.addEventListener('DOMContentLoaded', function(){
    try {
      var modal = document.getElementById('modalCreateSuratTugas');
      if (modal && typeof bootstrap !== 'undefined') {
        modal.addEventListener('shown.bs.modal', function () {
          try { if (window.attachFlatpickr) window.attachFlatpickr('#create_tgl_pelaksanaan'); } catch(e){}
        });
      }
    } catch(e){}
  });
</script>
