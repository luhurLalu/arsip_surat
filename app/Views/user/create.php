<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $validation = \Config\Services::validation(); ?>

<div class="card bg-dark text-light p-3">
    <h4 class="mb-3">Tambah Pengguna Baru</h4>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->get('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->get('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('user/store') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>
                <div class="col-12">
                        <label class="form-label">Nama</label>
                        <input class="form-control" type="text" name="nama" value="<?= old('nama') ?>">
                        <?php if ($validation->getError('nama')): ?>
                            <div class="text-danger small mt-1"><?= $validation->getError('nama') ?></div>
                        <?php endif; ?>
                </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="<?= old('email') ?>">
                        <?php if ($validation->getError('email')): ?>
                            <div class="text-danger small mt-1"><?= $validation->getError('email') ?></div>
                        <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Username</label>
                        <input class="form-control" type="text" name="username" value="<?= old('username') ?>">
                        <?php if ($validation->getError('username')): ?>
                            <div class="text-danger small mt-1"><?= $validation->getError('username') ?></div>
                        <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password">
                        <?php if ($validation->getError('password')): ?>
                            <div class="text-danger small mt-1"><?= $validation->getError('password') ?></div>
                        <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Role</label>
                        <select class="form-select" name="role">
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="staff" <?= old('role') === 'staff' ? 'selected' : '' ?>>Staff</option>
                <option value="viewer" <?= old('role') === 'viewer' ? 'selected' : '' ?>>Viewer</option>
            </select>
                        <?php if ($validation->getError('role')): ?>
                            <div class="text-danger small mt-1"><?= $validation->getError('role') ?></div>
                        <?php endif; ?>
        </div>

        <div class="col-12 text-end mt-2">
            <a href="<?= base_url('user') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>