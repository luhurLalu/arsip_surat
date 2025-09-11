<?php
// expects: $surat (array), optional $backUrl (string)
$backUrl = $backUrl ?? base_url();
// allow caller to disable showing isi_disposisi when not relevant
$show_disposisi = $show_disposisi ?? true;
// allow caller to hide pengirim when not relevant (e.g., surat tugas)
$show_pengirim = $show_pengirim ?? true;
?>

<div class="card shadow card-custom">
  <div class="card-header bg-dark text-white">
    <i class="bi bi-info-circle-fill text-info"></i> Informasi Surat
  </div>
  <div class="info-zone">
    <dl class="row mb-4">
  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-hash me-2"></i> Nomor Surat :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center"><?= esc($surat['nomor_surat'] ?? '-') ?></dd>

  <?php if ($show_pengirim): ?>
  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-person-fill me-2"></i> Pengirim :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['pengirim'] ?? $surat['asal'] ?? '-') ?></dd>
  <?php endif ?>

  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-geo-alt-fill me-2"></i> Tujuan Surat :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['tujuan_surat'] ?? '-') ?></dd>

  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-calendar-event-fill me-2"></i> Tanggal :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center"><?= $surat['tanggal_kirim'] ?? ($surat['tanggal_tugas'] ?? ($surat['tanggal_terima'] ?? '-')) ? tanggal_indo($surat['tanggal_kirim'] ?? ($surat['tanggal_tugas'] ?? ($surat['tanggal_terima'] ?? ''))) : '-' ?></dd>

  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-file-earmark-text-fill me-2"></i> Perihal :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['perihal'] ?? '-') ?></dd>

  <?php if ($show_disposisi): ?>
  <dt class="col-sm-4 label-fixed d-flex align-items-start"><i class="bi bi-chat-left-text-fill me-2"></i> Isi Disposisi :</dt>
  <dd class="col-sm-8 label-value"><?= !empty($surat['isi_disposisi']) ? esc($surat['isi_disposisi']) : '-' ?></dd>
  <?php endif ?>

      <?php if (!empty($surat['tujuan_surat'])): ?>
  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-arrow-right-circle-fill me-2"></i> Diteruskan :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center text-uppercase"><?= esc($surat['tujuan_surat']) ?></dd>
      <?php endif ?>

      <?php if (!empty($surat['created_at'])): ?>
  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-clock-fill me-2"></i> Waktu Input :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center"><?= tanggal_indo($surat['created_at']) ?></dd>
      <?php endif ?>

      <?php if (!empty($surat['updated_at'])): ?>
  <dt class="col-sm-4 label-fixed d-flex align-items-center"><i class="bi bi-arrow-clockwise me-2"></i> Update Terakhir :</dt>
  <dd class="col-sm-8 label-value d-flex align-items-center"><?= tanggal_indo($surat['updated_at']) ?></dd>
      <?php endif ?>
    </dl>

    <div class="d-flex justify-content-between border-top pt-3 mt-auto">
      <a href="<?= $backUrl ?>" class="btn btn-secondary btn-sm">← Kembali</a>
      <?php if (!empty($surat['file_surat'])): ?>
        <a href="<?= base_url('uploads/' . ($surat['folder'] ?? 'suratmasuk') . '/' . $surat['file_surat']) ?>" class="btn btn-outline-light btn-sm">📥 Download</a>
      <?php endif ?>
    </div>
  </div>
</div>
