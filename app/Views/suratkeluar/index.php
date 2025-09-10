<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-3 mt-3">
    <?= view('partials/toast') ?>

    <!-- 🧭 Header Surat Keluar -->
    <div class="mb-3">
        <h2 class="m-0 text-light fw-bold heading-poppins">📤 Arsip Surat Keluar</h2>
    </div>

    <!-- 🔍 Live Search & Pagination -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap" style="flex:1;">
            <div class="input-group search-group">
                <span class="input-group-text bg-dark text-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control text-uppercase" id="searchInput" placeholder="Cari berdasarkan nomor, tujuan, atau perihal..." autocomplete="off" spellcheck="false" autocorrect="off" autocapitalize="off">
            </div>
            <div style="min-width:38px;display:flex;align-items:center;">
                <button type="button" class="btn btn-danger btn-sm bulkdelete-anim d-none" id="btnBulkDeleteKeluar" data-bs-toggle="modal" data-bs-target="#modalBulkDeleteKeluar" style="margin-left:8px;">
                    <i class="bi bi-trash-fill"></i> Hapus Terpilih
                </button>
            </div>
        </div>
        
        <nav>
            <ul class="pagination mb-0" id="paginationControls"></ul>
        </nav>
    </div>

    <!-- 🔔 Pesan jika tidak ditemukan -->
    <div id="noResultMessage" class="text-center text-warning fw-bold my-3 d-none">
        🔍 Data tidak ditemukan.
    </div>

    <!-- 📝 Tabel Surat Keluar -->
    <div class="table-responsive">
        <form id="formBulkDeleteKeluar" method="post" action="<?= base_url('suratkeluar/bulkdelete') ?>">
            <!-- Tombol hapus terpilih hanya di header, tidak perlu di sini lagi -->
            <table class="table table-dark table-bordered table-hover align-middle" id="suratTable">
                <thead class="table-light text-center">
                    <tr>
                        <?php if (session()->get('role') !== 'viewer'): ?>
                        <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">
                            <input type="checkbox" id="selectAllKeluar" class="form-check-input m-0" style="width:18px;height:18px;background-color:#fff;border:2px solid #888;box-shadow:0 0 2px #000;">
                        </th>
                        <?php else: ?>
                        <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">&nbsp;</th>
                        <?php endif; ?>
                        <th class="col-no">No</th>
                        <th class="col-nomor">Nomor Surat</th>
                        <th class="col-pengirim">Pembuat Surat</th>
                        <th class="col-tujuan">Tujuan Surat</th>
                        <th class="col-tanggal">Tanggal Surat</th>
                        <th class="col-perihal">Perihal</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($suratkeluar) && is_array($suratkeluar)): ?>
                    <?php
                    usort($suratkeluar, fn($a, $b) => strtotime($b['tanggal_kirim']) <=> strtotime($a['tanggal_kirim']));
                    $no = 1;
                    foreach ($suratkeluar as $s): ?>
                        <tr class="paginated">
                            <td class="text-center" style="width:32px;padding:0;vertical-align:middle;">
                                <input type="checkbox" class="rowCheckboxKeluar form-check-input m-0" name="ids[]" value="<?= $s['id'] ?>" style="width:18px;height:18px;">
                            </td>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="col-nomor">
                                <span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['nomor_surat']) ?>"><?= esc($s['nomor_surat']) ?></span>
                            </td>
                            <td class="col-pengirim">
                                    <span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['pengirim'] ?? $s['tujuan_surat'] ?? '-') ?>">
                                        <?= esc($s['pengirim'] ?? $s['tujuan_surat'] ?? '-') ?>
                                    </span>
                                </td>
                            <td class="col-tujuan">
                                <span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['tujuan_surat']) ?>"><?= esc($s['tujuan_surat']) ?></span>
                            </td>
                            <td class="text-center">
                                <?= esc($s['tanggal_kirim'] ?? '-') ?>
                            </td>
                            <td class="col-perihal">
                                <span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['perihal']) ?>"><?= esc($s['perihal']) ?></span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-btn-group justify-content-center">
                                    <a href="<?= base_url('suratkeluar/detail/' . $s['id']) ?>" class="btn btn-info btn-sm text-white"><i class="bi bi-eye-fill"></i></a>
                                    <?php if (session()->get('role') !== 'viewer'): ?>
                                    <a href="#" class="btn btn-warning btn-sm text-dark btn-edit-suratkeluar"
                                        data-id="<?= $s['id'] ?>"
                                        data-nomor="<?= esc($s['nomor_surat']) ?>"
                                        data-pengirim="<?= esc($s['pengirim'] ?? $s['tujuan_surat'] ?? '-') ?>"
                                        data-tujuan="<?= esc($s['tujuan_surat'] ?? '') ?>"
                                        data-tanggal="<?= esc($s['tanggal_kirim']) ?>"
                                        data-perihal="<?= esc($s['perihal']) ?>"
                                        data-file="<?= esc($s['file_surat']) ?>"
                                        data-bs-toggle="modal" data-bs-target="#modalEditSuratKeluar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <a href="<?= base_url('uploads/suratkeluar/' . $s['file_surat']) ?>" class="btn btn-secondary btn-sm text-white" download><i class="bi bi-download"></i></a>
<button type="button" class="btn btn-danger btn-sm text-white btn-hapus-suratkeluar"
    data-id="<?= $s['id'] ?>"
    data-tujuan="<?= esc($s['tujuan']) ?>"
    data-nomor="<?= esc($s['nomor_surat']) ?>"
    data-action="<?= base_url('suratkeluar/delete/' . $s['id']) ?>">
    <i class="bi bi-trash-fill"></i>
</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="alert alert-warning mb-0">Data surat keluar kosong.</div>
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </form>
    </div>
</div>


<!-- 📝 Modal Edit Surat Keluar -->
<?= view('suratkeluar/modal_edit') ?>

<!-- Include global delete modal partial (rendered by layout/main.php) -->

<?php $this->section('scripts'); ?>
<?php $this->endSection(); ?>
<?= $this->endSection() ?>