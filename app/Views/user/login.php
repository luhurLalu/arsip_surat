<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Include custom login background CSS (from public/loginstyle) -->
<link rel="stylesheet" href="<?= base_url('loginstyle/login.css') ?>">

<style>
  /* Override to prevent any page scrolling and ensure full-viewport background */
  html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
  /* Ensure the animated section always fills the viewport and cannot cause overflow */
  section { position: fixed !important; top: 0; left: 0; width: 100vw; height: 100vh; overflow: hidden; }
  /* Center the signin box reliably */
  .signin { position: fixed !important; top: 50% !important; left: 50% !important; transform: translate(-50%, -50%) !important; z-index: 1000 !important; }
  /* Make sure the decorative spans don't force extra width */
  section span { box-sizing: border-box; }
  /* Responsive: slightly reduce signin width on small screens */
  @media (max-width: 600px) {
    .signin { width: 92% !important; padding: 18px !important; }
  }
</style>

<section>
  <!-- decorative spans (background animation) -->
  <?php for ($i = 0; $i < 150; $i++): ?>
    <span></span>
  <?php endfor; ?>

  <div class="signin">
    <div class="content">
      <!-- keep existing login card/form intact to avoid changing input structure -->
      <div class="card shadow-lg p-4" style="background: transparent; min-width:340px; max-width:370px; border-radius:12px; border: none;">
        <div class="text-center mb-3">
          <img src="<?= base_url('images/Logo.png') ?>" alt="Logo" width="56" height="56" class=" shadow mb-2">
          <h3 class="login-title-dashboard mb-0">SI-MASE KEMENAG KLU</h3>
          <div class="text-secondary" style="font-size:0.95rem;">Login Sistem Arsip Surat</div>
        </div>

        <?php if (session()->getFlashdata('error') && session()->getFlashdata('error') !== 'Silakan login terlebih dahulu'): ?>
          <div class="alert alert-danger py-2 mb-2 animate__animated animate__shakeX animate__faster" id="loginErrorAlert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success py-2 mb-2">
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/processLogin') ?>" method="post" autocomplete="off">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control bg-dark text-light border-0" id="username" name="username" value="<?= old('username') ?>" required autofocus autocomplete="username" style="text-transform:none;">
          </div>
          <div class="mb-3 position-relative">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control bg-dark text-light border-0 pr-5" id="password" name="password" required autocomplete="current-password" style="text-transform:none;">
            <button type="button" tabindex="-1" class="btn btn-sm btn-link position-absolute end-0" id="togglePassword" style="color:#81d4fa;z-index:2;top:70%;transform:translateY(-50%);height:2.2rem;display:flex;align-items:center;" aria-label="Lihat Password">
              <i class="bi bi-eye-slash" id="iconPassword"></i>
            </button>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login <i class="bi bi-box-arrow-in-right"></i></button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Module: auth behavior loaded from centralized module -->
<script src="<?= base_url('js/modules/auth.js') ?>"></script>
<!-- Animasi Alert: animate.css CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<?= $this->endSection() ?>