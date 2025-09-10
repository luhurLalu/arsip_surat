<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid mt-3">
    <?= view('partials/toast') ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0 text-light">Daftar Pengguna</h3>
        <?php if (session()->get('role') === 'admin'): ?>
            <a href="<?= base_url('user/create') ?>" class="btn btn-primary">➕ Tambah Pengguna</a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-hover align-middle">
            <thead class="table-light text-center text-dark">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <th style="width:140px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['nama']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td><?= esc($user['username']) ?></td>
                    <td><?= esc($user['role']) ?></td>
                    <?php if (session()->get('role') === 'admin'): ?>
                    <td class="text-center text-nowrap">
                        <a href="<?= base_url('user/edit/' . $user['id']) ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                        <a href="<?= base_url('user/delete/' . $user['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pager)): ?>
        <div class="mt-3">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>