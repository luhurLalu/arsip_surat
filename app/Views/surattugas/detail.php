<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="content-wrapper">
    <div class="row-balanced">

        <?= view('partials/preview_card', ['surat' => $surat, 'folder' => 'surattugas', 'use_preview' => false]) ?>

        <?= view('partials/info_card', ['surat' => $surat, 'backUrl' => base_url('surattugas')]) ?>

    </div>
</div>

<?= $this->endSection() ?>