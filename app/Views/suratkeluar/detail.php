<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- rely on layout/main.php for global stylesheet -->

<div class="content-wrapper">
  <div class="row-balanced">

    <?= view('partials/preview_card', ['surat' => $surat, 'folder' => 'suratkeluar', 'use_preview' => true]) ?>

    <div class="card shadow card-custom">
      <div class="card-header bg-dark text-white">
        <i class="bi bi-info-circle-fill text-info"></i> Informasi Surat Keluar
      </div>
      <div class="info-zone">
        <dl class="row mb-4">
          <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-hash me-2"></i> Nomor Surat :</dt>
          <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['nomor_surat'] ?? '-') ?></dd>

          <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-person-fill me-2"></i> Pembuat Surat :</dt>
          <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['pengirim'] ?? $surat['pembuat'] ?? '-') ?></dd>

          <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-geo-alt-fill me-2"></i> Tujuan Surat :</dt>
          <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['tujuan_surat'] ?? '-') ?></dd>

          <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-calendar-event-fill me-2"></i> Tanggal Surat :</dt>
          <dd class="col-sm-8 label-value d-flex align-items-center"><?= !empty($surat['tanggal_kirim']) ? tanggal_indo($surat['tanggal_kirim']) : '-' ?></dd>

          <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-file-earmark-text-fill me-2"></i> Perihal :</dt>
          <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['perihal'] ?? '-') ?></dd>
        </dl>

        <div class="d-flex justify-content-between border-top pt-3 mt-auto">
          <a href="<?= base_url('suratkeluar') ?>" class="btn btn-secondary btn-sm">← Kembali</a>
          <?php if (!empty($surat['file_surat'])): ?>
            <a href="<?= base_url('uploads/suratkeluar/' . $surat['file_surat']) ?>" class="btn btn-outline-light btn-sm">📥 Download</a>
          <?php endif ?>
        </div>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>