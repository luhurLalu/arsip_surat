<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

<div class="content-wrapper">
  <div class="row-balanced">

    <?= view('partials/preview_card', ['surat' => $surat, 'folder' => 'suratkeluar', 'use_preview' => true]) ?>

    <?= view('partials/info_card', ['surat' => $surat, 'backUrl' => base_url('suratkeluar')]) ?>

  </div>
</div>

<?= $this->endSection() ?>