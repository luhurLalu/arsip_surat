<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- rely on layout/main.php for global stylesheet -->

<div class="content-wrapper">
    <div class="row-balanced">

                <?= view('partials/preview_card', ['surat' => $surat, 'folder' => 'surattugas', 'use_preview' => false]) ?>

                <?= view('partials/info_card', ['surat' => array_merge($surat ?? [], ['folder' => 'surattugas']), 'backUrl' => base_url('surattugas'), 'show_disposisi' => false, 'show_pengirim' => false]) ?>

    </div>
</div>

<?= $this->endSection() ?>