<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
 
<div class="container-fluid px-3 py-4">
  <?= view('partials/toast') ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-white mb-0">
      <i class="bi bi-list-task text-success"></i> Daftar Surat Tugas
    </h4>
  </div>

  <?= view('partials/table_header') ?>

  <!-- 🔔 Pesan jika tidak ditemukan -->
  <div id="noResultMessage" class="text-center text-warning fw-bold my-3 d-none">
    🔍 Data tidak ditemukan.
  </div>

  <div class="table-responsive">
    <form id="formBulkDeleteTugas" method="post" action="<?= base_url('surattugas/bulkdelete') ?>">
      <table class="table table-dark table-bordered table-hover align-middle" id="suratTable">
        <thead class="table-light text-center">
          <tr>
            <?php if (session()->get('role') !== 'viewer'): ?>
            <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">
              <input type="checkbox" id="selectAllTugas" class="form-check-input m-0" style="width:18px;height:18px;background-color:#fff;border:2px solid #888;box-shadow:0 0 2px #000;">
            </th>
            <?php else: ?>
            <th class="col-check" style="width:32px;padding:0;vertical-align:middle;">&nbsp;</th>
            <?php endif; ?>
            <th class="col-no">No</th>
            <th class="col-nomor">Nomor Surat</th>
            <th class="col-pengirim" style="width:120px;">Pelaksana</th>
            <th class="col-tujuan">Kegiatan</th>
             <th class="col-tgl-pelaksanaan" style="width:160px;">Tgl Pelaksanaan</th>
            <th class="col-tanggal" style="width:160px;">Tgl Pembuatan</th>
            <th class="col-perihal">Perihal</th>
            <th class="col-aksi">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($surattugas)): $no = 1;
            foreach ($surattugas as $surat): ?>
              <tr class="paginated">
                <td class="text-center" style="width:32px;padding:0;vertical-align:middle;">
                  <input type="checkbox" class="rowCheckboxTugas form-check-input m-0" name="ids[]" value="<?= $surat['id'] ?>" style="width:18px;height:18px;">
                </td>
                <td class="text-center"><?= $no++ ?></td>
                <td class="col-nomor">
                  <span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($surat['nomor_surat']) ?>"><?= esc($surat['nomor_surat']) ?></span>
                </td>
                <td class="col-pengirim"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($surat['tujuan'] ?? '-') ?>"><?= esc($surat['tujuan'] ?? '-') ?></span></td>
                <td class="col-tujuan"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($surat['tujuan_surat'] ?? '-') ?>"><?= esc($surat['tujuan_surat'] ?? '-') ?></span></td>
                <td class="text-center col-tanggal"><?= esc($surat['tanggal_tugas'] ?? '-') ?></td>
                <td class="text-center col-tgl-pelaksanaan"><?= esc((isset($surat['tgl_pelaksanaan']) && $surat['tgl_pelaksanaan'] !== '0000-00-00' && $surat['tgl_pelaksanaan'] !== '') ? $surat['tgl_pelaksanaan'] : '-') ?></td>
                <td class="col-perihal"><span class="truncate-text" data-bs-toggle="tooltip" title="<?= esc($surat['perihal']) ?>"><?= esc($surat['perihal']) ?></span></td>
                <td class="text-center text-nowrap">
                  <div class="action-btn-group justify-content-center">
                    <a href="/surattugas/detail/<?= $surat['id'] ?>" class="btn btn-info btn-sm text-white"><i class="bi bi-eye-fill"></i></a>
                    <?php if (session()->get('role') !== 'viewer'): ?>
                    <button type="button" class="btn btn-warning btn-sm text-dark btn-edit-surattugas"
                      data-id="<?= $surat['id'] ?>"
                      data-nomor="<?= esc($surat['nomor_surat']) ?>"
                      data-asal="<?= esc($surat['tujuan'] ?? '-') ?>"
                      data-tujuan="<?= esc($surat['tujuan_surat'] ?? '-') ?>"
                      data-tanggal="<?= esc($surat['tanggal_tugas']) ?>"
                      data-tgl_pelaksanaan="<?= esc((isset($surat['tgl_pelaksanaan']) && $surat['tgl_pelaksanaan'] !== '0000-00-00') ? $surat['tgl_pelaksanaan'] : '') ?>"
                      data-perihal="<?= esc($surat['perihal']) ?>"
                      data-file="<?= esc($surat['file_surat']) ?>"
                      data-bs-toggle="modal" data-bs-target="#modalEditSuratTugas">
                      <i class="bi bi-pencil-fill"></i>
                    </button>
                    <?php if (!empty($surat['file_surat'])): ?>
                      <a href="/uploads/surattugas/<?= esc($surat['file_surat']) ?>" target="_blank" class="btn btn-secondary btn-sm text-white" download><i class="bi bi-download"></i></a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-danger btn-sm text-white btn-hapus-surattugas"
                      data-id="<?= $surat['id'] ?>"
                      data-tujuan="<?= esc($surat['tujuan_surat'] ?? '-') ?>"
                      data-nomor="<?= esc($surat['nomor_surat']) ?>"
                      data-action="<?= base_url('surattugas/delete/' . $surat['id']) ?>">
                      <i class="bi bi-trash-fill"></i>
                    </button>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach;
          else: ?>
            <tr>
              <td colspan="9" class="text-center">
                <div class="alert alert-warning mb-0">Data surat tugas kosong.</div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </form>
  </div>
</div>

<?= view('surattugas/modal_edit') ?>

<!-- modal partial rendered from layout/main.php -->

<?php $this->section('scripts'); ?>
<?php $this->endSection(); ?>
<?= $this->endSection() ?>