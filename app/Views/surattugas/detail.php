<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- rely on layout/main.php for global stylesheet -->

<div class="content-wrapper">
    <div class="row-balanced">

                <?= view('partials/preview_card', ['surat' => $surat, 'folder' => 'surattugas', 'use_preview' => false]) ?>

                <div class="card shadow card-custom">
                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-info-circle-fill text-info"></i> Informasi Surat Tugas
                    </div>
                    <div class="info-zone">
                        <dl class="row mb-4">
                            <dt class="col-sm-4 label-fixed"><i class="bi bi-hash"></i> Nomor Surat :</dt>
                            <dd class="col-sm-8 label-value text-uppercase"><?= esc($surat['nomor_surat'] ?? '-') ?></dd>

                            <dt class="col-sm-4 label-fixed"><i class="bi bi-person-fill"></i> Asal Surat :</dt>
                            <dd class="col-sm-8 label-value text-uppercase"><?= esc($surat['tujuan'] ?? $surat['asal'] ?? '-') ?></dd>

                            <dt class="col-sm-4 label-fixed"><i class="bi bi-geo-alt-fill"></i> Tujuan Surat :</dt>
                            <dd class="col-sm-8 label-value text-uppercase"><?= esc($surat['tujuan_surat'] ?? '-') ?></dd>

                            <dt class="col-sm-4 label-fixed"><i class="bi bi-calendar-event-fill"></i> Tanggal Terima :</dt>
                            <dd class="col-sm-8 label-value"><?= !empty($surat['tanggal_tugas']) ? tanggal_indo($surat['tanggal_tugas']) : '-' ?></dd>

                            <dt class="col-sm-4 label-fixed"><i class="bi bi-file-earmark-text-fill"></i> Perihal :</dt>
                            <dd class="col-sm-8 label-value text-uppercase"><?= esc($surat['perihal'] ?? '-') ?></dd>
                        </dl>

                        <div class="d-flex justify-content-between border-top pt-3 mt-auto">
                            <a href="<?= base_url('surattugas') ?>" class="btn btn-secondary btn-sm">← Kembali</a>
                            <?php if (!empty($surat['file_surat'])): ?>
                                <a href="<?= base_url('uploads/surattugas/' . $surat['file_surat']) ?>" class="btn btn-outline-light btn-sm">📥 Download</a>
                            <?php endif ?>
                        </div>
                    </div>
                </div>

    </div>
</div>

<?= $this->endSection() ?>