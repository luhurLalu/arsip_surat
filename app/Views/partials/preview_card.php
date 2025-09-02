<?php
// expects: $surat (array), $folder (string), $use_preview (bool)
$file = $surat['file_surat'] ?? '';
$ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
if (!isset($folder) || empty($folder)) {
    $folder = 'uploads';
}
$use_preview = $use_preview ?? false;

if ($use_preview && $ext === 'pdf') {
    $fileUrl = base_url('preview/' . $file);
} else {
    $fileUrl = base_url('uploads/' . ($folder ?? '') . '/' . $file);
}
?>

<div class="card shadow card-custom">
  <div class="card-header bg-dark text-white">
    <i class="bi bi-file-earmark-text-fill text-info"></i> Preview Dokumen
  </div>
  <div class="preview-zone">
    <?php if (!$file): ?>
      <p class="text-muted text-center py-5">📭 File belum tersedia</p>
    <?php elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
      <img src="<?= $fileUrl ?>" alt="Preview Gambar">
    <?php elseif ($ext === 'pdf'): ?>
      <iframe src="<?= $fileUrl ?>" title="Preview PDF"></iframe>
    <?php else: ?>
      <div class="text-center py-4 text-warning">
        <p><strong><?= strtoupper($ext) ?></strong> tidak bisa dipreview langsung</p>
        <a href="<?= base_url('uploads/' . ($folder ?? '') . '/' . $file) ?>" class="btn btn-outline-light btn-sm">📥 Download File</a>
      </div>
    <?php endif ?>
  </div>
  <?php if ($file): ?>
    <div class="card-footer text-end bg-dark">
      <a href="<?= $fileUrl ?>" target="_blank" class="btn btn-outline-light btn-sm">
        🔗 Buka di Tab Baru
      </a>
    </div>
  <?php endif ?>
</div>
