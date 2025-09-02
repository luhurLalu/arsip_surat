<!-- 📝 Modal Create Surat Keluar -->
<!-- modal create for suratkeluar -->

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

<!-- Module: suratkeluar behavior loaded from centralized module -->
<script src="<?= base_url('js/modules/suratkeluar.js') ?>"></script>
