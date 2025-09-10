<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid mt-3">
    <?= view('partials/toast') ?>

    <!-- 🧭 Header Surat Masuk -->
    <div class="mb-3">
        <h2 class="m-0 text-light fw-bold heading-poppins">📥 Arsip Surat Masuk</h2>
    </div>

    <!-- 🔍 Live Search & Pagination -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap" style="flex:1;">
            <div class="input-group search-group">
                <span class="input-group-text bg-dark text-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control text-uppercase" id="searchInput" placeholder="Cari berdasarkan nomor, pengirim, atau perihal..." autocomplete="off" spellcheck="false" autocorrect="off" autocapitalize="off">
            </div>
            <div style="min-width:38px;display:flex;align-items:center;">
                <button type="button" class="btn btn-danger btn-sm bulkdelete-anim d-none" id="btnBulkDelete" data-bs-toggle="modal" data-bs-target="#modalBulkDelete" style="margin-left:8px;">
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

    <!-- 📝 Tabel Surat Masuk -->
    <div class="table-responsive">
        <form id="formBulkDelete" method="post" action="<?= base_url('suratmasuk/bulkdelete') ?>">
        <!-- Tombol hapus terpilih hanya di header, tidak perlu di sini lagi -->
        
        <table class="table table-dark table-bordered table-hover align-middle" id="suratTable">
            <thead class="table-light text-center">
                <tr>
                    <?php if (session()->get('role') !== 'viewer'): ?>
                    <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">
                        <input type="checkbox" id="selectAll" class="form-check-input m-0" style="width:18px;height:18px;background-color:#fff;border:2px solid #888;box-shadow:0 0 2px #000;">
                    </th>
                    <?php else: ?>
                    <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">&nbsp;</th>
                    <?php endif; ?>
                    <th class="col-no">No</th>
                    <th class="col-nomor">Nomor Surat</th>
                    <th class="col-tanggal">Tgl Terima</th>
                    <th class="col-pengirim">Asal Surat</th>
                    <th class="col-perihal">Perihal</th>
                    <th class="col-tgl-disposisi">Tgl Disposisi</th>
                    <th class="col-pengirim">Isi Disposisi</th>
                    <th class="col-tujuan">Diteruskan</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($suratmasuk) && is_array($suratmasuk)): ?>
                <?php $no = 1; foreach ($suratmasuk as $s): ?>
                <tr class="paginated">
                    <td class="text-center" style="width:32px;padding:0;vertical-align:middle;">
                        <input type="checkbox" class="rowCheckbox form-check-input m-0" name="ids[]" value="<?= $s['id'] ?>" style="width:18px;height:18px;">
                    </td>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="col-nomor"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['nomor_surat']) ?>"><?= esc($s['nomor_surat']) ?></span></td>
                    <td class="text-center"><?= esc($s['tanggal_terima']) ?></td>
                    <td class="col-pengirim"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['pengirim']) ?>"><?= esc($s['pengirim']) ?></span></td>
                    <td class="col-perihal"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['perihal']) ?>"><?= esc($s['perihal']) ?></span></td>
                    <td class="text-center col-tgl-disposisi"><?= esc((isset($s['tgl_disposisi']) && $s['tgl_disposisi'] !== '0000-00-00' && $s['tgl_disposisi'] !== '') ? $s['tgl_disposisi'] : '-') ?></td>
                    <td class="col-pengirim"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['isi_disposisi'] ?: $s['perihal']) ?>"><?= esc($s['isi_disposisi'] ?: $s['perihal']) ?></span></td>
                    <td class="col-tujuan"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($s['tujuan_surat']) ?>"><?= esc($s['tujuan_surat']) ?></span></td>
                    <td class="text-center text-nowrap">
                        <div class="action-btn-group justify-content-center">
                            <a href="<?= base_url('suratmasuk/detail/' . $s['id']) ?>" class="btn btn-info btn-sm text-white"><i class="bi bi-eye-fill"></i></a>
                            <?php if (session()->get('role') !== 'viewer'): ?>
                                     <a href="#" class="btn btn-warning btn-sm text-dark btn-edit-suratmasuk"
                                         data-id="<?= $s['id'] ?>"
                                         data-nomor="<?= esc($s['nomor_surat']) ?>"
                                         data-pengirim="<?= esc($s['pengirim']) ?>"
                                         data-tujuan="<?= esc($s['tujuan_surat']) ?>"
                                         data-tanggal="<?= esc($s['tanggal_terima']) ?>"
                                         data-perihal="<?= esc($s['perihal']) ?>"
                                         data-isi_disposisi="<?= esc($s['isi_disposisi']) ?>"
                                         data-tgl_disposisi="<?= esc((isset($s['tgl_disposisi']) && $s['tgl_disposisi'] !== '0000-00-00') ? $s['tgl_disposisi'] : '') ?>"
                                         data-file="<?= esc($s['file_surat']) ?>"
                                         data-bs-toggle="modal" data-bs-target="#modalEditSuratMasuk">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <a href="<?= base_url('uploads/suratmasuk/' . $s['file_surat']) ?>" class="btn btn-secondary btn-sm text-white" download><i class="bi bi-download"></i></a>
<button type="button" class="btn btn-danger btn-sm text-white btn-hapus-suratmasuk"
    data-id="<?= $s['id'] ?>"
    data-pengirim="<?= esc($s['pengirim']) ?>"
    data-nomor="<?= esc($s['nomor_surat']) ?>"
    data-action="<?= base_url('suratmasuk/delete/' . $s['id']) ?>">
    <i class="bi bi-trash-fill"></i>
</button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center">
                        <div class="alert alert-warning mb-0">Data surat masuk kosong.</div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </form>
    </div>
</div>



<!-- 📝 Modal Edit Surat Masuk -->
<?= view('suratmasuk/modal_edit') ?>
<!-- Include global delete modal partial (rendered from layout/main.php) -->
<?php $this->section('scripts'); ?>
<?php $this->endSection(); ?>
<?= $this->endSection() ?>