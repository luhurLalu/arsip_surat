<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container py-4">
  <h4 class="text-white mb-4">
    <i class="bi bi-pencil-square text-warning"></i> Edit Surat Keluar
  </h4>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif ?>

  <form action="<?= base_url('suratkeluar/update/' . $surat['id']) ?>" method="post" enctype="multipart/form-data" class="form-dark">
    <?= csrf_field() ?>
    <input type="hidden" name="old_file" id="old_file" value="<?= old('old_file', esc($surat['file_surat'])) ?>">

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="nomor_surat" class="form-label">Nomor Surat</label>
  <input type="text" name="nomor_surat" id="nomor_surat" class="form-control" value="<?= old('nomor_surat', esc($surat['nomor_surat'])) ?>" <?= session()->get('role') !== 'admin' ? 'readonly' : '' ?> required>
      </div>
      <div class="col-md-6">
        <label for="pengirim" class="form-label">Pembuat Surat</label>
        <input type="text" name="pengirim" id="pengirim" class="form-control text-uppercase" value="<?= old('pengirim', esc($surat['pengirim'] ?? '')) ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="tujuan_surat" class="form-label">Tujuan Surat</label>
        <select name="tujuan_surat" id="tujuan_surat" class="form-select" required onchange="toggleTujuanLainnya(this)">
          <option value="">- PILIH TUJUAN SURAT -</option>
          <?php
            $opts = ['KEPALA KANTOR','KASUBBAG TU','SEKRETARIAT','BIMBINGAN MASYARAKAT','PENDIDIKAN AGAMA ISLAM','PENYELENGGARA HAJI','LAINNYA'];
            $current = old('tujuan_surat', $surat['tujuan_surat'] ?? $surat['tujuan'] ?? '');
          ?>
          <?php foreach ($opts as $opt): ?>
            <option value="<?= $opt ?>" <?= $current == $opt ? 'selected' : '' ?>><?= $opt ?></option>
          <?php endforeach; ?>
        </select>
        <input type="text" name="tujuan_surat_lainnya" id="tujuan_surat_lainnya" class="form-control mt-2" style="display:<?= in_array($current, $opts) ? 'none' : '' ?>;" placeholder="Isi tujuan surat lainnya..." value="<?= in_array($current, $opts) ? '' : esc($current) ?>">
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
        <input type="text" name="tanggal_surat" id="tanggal_surat" class="form-control" value="<?= old('tanggal_surat', esc($surat['tanggal_kirim'])) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="perihal" class="form-label">Perihal</label>
        <input type="text" name="perihal" id="perihal" class="form-control" value="<?= old('perihal', esc($surat['perihal'])) ?>" required>
      </div>
    </div>

    <div class="mb-4">
      <label for="file_surat" class="form-label">Ganti File (Opsional)</label>
  <input type="file" name="file_surat" id="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
      <?php if ($surat['file_surat']): ?>
        <div class="form-text text-light mt-1">
          File lama: <a href="<?= base_url('uploads/suratkeluar/' . $surat['file_surat']) ?>" target="_blank" class="text-info">Lihat File</a>
        </div>
      <?php endif ?>
      <div id="filePreview"></div>
    </div>

    <div class="d-flex justify-content-between mt-5 mb-2 border-top pt-3">
      <a href="<?= base_url('suratkeluar') ?>" class="btn btn-secondary btn-sm">← Batal</a>
      <button type="submit" class="btn btn-info btn-sm text-dark">
        <i class="bi bi-save-fill"></i> Update
      </button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>

<!-- Module script for suratkeluar behaviors (flatpickr, file preview, toggle 'Lainnya') -->
<script src="<?= base_url('js/modules/suratkeluar.js') ?>"></script>