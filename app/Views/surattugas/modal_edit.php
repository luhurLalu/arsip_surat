<!-- 📝 Modal Edit Surat Tugas -->
<!-- modal edit for surattugas -->

<div class="modal fade" id="modalEditSuratTugas" tabindex="-1" aria-labelledby="modalEditSuratTugasLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-warning">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditSuratTugasLabel">
          <i class="bi bi-pencil-square text-warning me-2"></i> Edit Surat Tugas
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditSuratTugas" method="post" enctype="multipart/form-data" class="form-dark" action="#">
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id_tugas">
          <?= csrf_field() ?>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="edit_nomor_surat_tugas" class="form-label">Nomor Surat</label>
              <input type="text" name="nomor_surat" id="edit_nomor_surat_tugas" class="form-control" <?= session()->get('role') !== 'admin' ? 'readonly' : '' ?> required>
            </div>
            <div class="col-md-6">
              <label for="edit_tujuan_tugas" class="form-label">Pembuat Surat</label>
              <input type="text" name="tujuan" id="edit_tujuan_tugas" class="form-control text-uppercase" required value="<?= isset($surat['tujuan']) ? esc($surat['tujuan']) : '' ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="edit_tanggal_tugas" class="form-label">Tanggal Surat</label>
              <input type="text" name="tanggal_tugas" id="edit_tanggal_tugas" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="edit_perihal_tugas" class="form-label">Perihal</label>
              <input type="text" name="perihal" id="edit_perihal_tugas" class="form-control text-uppercase" required>
            </div>
          </div>
          <div class="mb-4">
            <div class="row align-items-end">
              <div class="col-md-6">
                <label for="edit_tujuan_surat" class="form-label">Tujuan Surat</label>
                <?php
                $presetTujuan = [
                  'KEPALA KANTOR',
                  'KASUBBAG TU',
                  'SEKRETARIAT',
                  'BIMBINGAN MASYARAKAT',
                  'PENDIDIKAN AGAMA ISLAM',
                  'PENYELENGGARA HAJI',
                ];
                $isLainnya = isset($surat['tujuan_surat']) && !in_array($surat['tujuan_surat'], $presetTujuan);
                ?>
                <select name="tujuan_surat" id="edit_tujuan_surat" class="form-select text-uppercase" required>
                  <option value="">- Pilih Tujuan Surat -</option>
                  <?php foreach ($presetTujuan as $opt): ?>
                    <option value="<?= $opt ?>" <?= (isset($surat['tujuan_surat']) && $surat['tujuan_surat'] == $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                  <?php endforeach; ?>
                  <option value="Lainnya" <?= $isLainnya ? 'selected' : '' ?>>Lainnya</option>
                </select>
                <input type="text" name="tujuan_surat_lainnya" id="edit_tujuan_surat_lainnya" class="form-control text-uppercase mt-2" placeholder="Isi tujuan surat lainnya..." style="display:none;" value="<?= $isLainnya ? $surat['tujuan_surat'] : '' ?>">
              </div>
              <div class="col-md-6">
                <label for="edit_tgl_pelaksanaan" class="form-label">Tgl Pelaksanaan</label>
                <input type="text" name="tgl_pelaksanaan" id="edit_tgl_pelaksanaan" class="form-control" placeholder="YYYY-MM-DD">
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12">
                <label for="edit_file_surat_tugas" class="form-label">Ganti File (Opsional)</label>
                <input type="file" name="file_surat" id="edit_file_surat_tugas" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div id="edit_filePreview_tugas" class="mt-2 text-info small"></div>
                <div id="edit_fileLama_tugas" class="form-text text-light mt-1"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top pt-3">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning btn-sm text-dark">
            <i class="bi bi-save-fill"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- initialization moved to public/js/modules/surattugas.js -->
<script src="<?= base_url('js/modules/surattugas.js') ?>" defer></script>
<script>
  // Ensure flatpickr is attached when the edit modal is opened (hosting edge cases)
  document.addEventListener('DOMContentLoaded', function(){
    try {
      var modal = document.getElementById('modalEditSuratTugas');
      if (modal && typeof bootstrap !== 'undefined') {
        modal.addEventListener('shown.bs.modal', function () {
          try { if (window.attachFlatpickr) window.attachFlatpickr('#edit_tgl_pelaksanaan'); } catch(e){}
        });
      }
    } catch(e){}
  });
</script>
