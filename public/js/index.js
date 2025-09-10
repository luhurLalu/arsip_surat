// Pastikan baseUrl tersedia di JS
var baseUrl = window.baseUrl || '';

// Pagination, search, and tooltip initialization moved to `archive.shared.js`.
// Keeping index.js focused on per-page modal/edit handlers and file previews.

// Global file icon map and helper to attach file preview handlers.
window.fileIcons = window.fileIcons || {
  pdf: 'bi-file-earmark-pdf-fill text-danger',
  doc: 'bi-file-earmark-word-fill text-primary',
  docx: 'bi-file-earmark-word-fill text-primary',
  jpg: 'bi-file-earmark-image-fill text-warning',
  jpeg: 'bi-file-earmark-image-fill text-warning',
  png: 'bi-file-earmark-image-fill text-warning'
};

/**
 * Attach a change listener to an <input type="file"> element to render a simple preview line.
 * inputEl: HTMLInputElement
 * previewEl: HTMLElement
 */
// Use shared helper attachFilePreview from archive.shared.js

// --- Modal Edit Surat Keluar ---
const editButtons = document.querySelectorAll('.btn-edit-suratkeluar');
const formEdit = document.getElementById('formEditSuratKeluar');
if (formEdit && editButtons.length > 0) {
  editButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      document.getElementById('edit_id').value = this.dataset.id;
      document.getElementById('edit_nomor_surat').value = this.dataset.nomor;
      document.getElementById('edit_pengirim').value = this.dataset.pengirim;
      document.getElementById('edit_tujuan_surat').value = this.dataset.tujuan;
      // Handle tujuan_surat_lainnya
      var presetTujuan = [ 
        'KEPALA KANTOR',
        'KASUBBAG TU',
        'SEKRETARIAT',
        'BIMBINGAN MASYARAKAT',
        'PENDIDIKAN AGAMA ISLAM',
        'PENYELENGGARA HAJI',
      ];
      var tujuanLainnya = document.getElementById('edit_tujuan_surat_lainnya');
      if (presetTujuan.indexOf(this.dataset.tujuan) === -1 && this.dataset.tujuan) {
        document.getElementById('edit_tujuan_surat').value = 'Lainnya';
        tujuanLainnya.style.display = '';
        tujuanLainnya.required = true;
        tujuanLainnya.value = this.dataset.tujuan;
      } else {
        tujuanLainnya.style.display = 'none';
        tujuanLainnya.required = false;
        tujuanLainnya.value = '';
      }
      // Flatpickr for tanggal_surat
      if (window.flatpickr && document.getElementById('edit_tanggal_surat')) {
        flatpickr('#edit_tanggal_surat', {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'l, d F Y',
            allowInput: false
          }).setDate(this.dataset.tanggal, true);
        document.getElementById('edit_tanggal_surat').value = this.dataset.tanggal;
      } else {
        document.getElementById('edit_tanggal_surat').value = this.dataset.tanggal;
      }
      document.getElementById('edit_perihal').value = this.dataset.perihal;
      document.getElementById('edit_fileLama').innerHTML = this.dataset.file ? `File lama: <a href='${baseUrl}/uploads/suratkeluar/${this.dataset.file}' target='_blank' class='text-info'>Lihat File</a>` : '';
      formEdit.action = `${baseUrl}/suratkeluar/update/${this.dataset.id}`;
      document.getElementById('edit_file_surat').value = '';
      document.getElementById('edit_filePreview').innerHTML = '';
    });
  });
}

// --- Modal Edit Surat Masuk ---
const editButtonsMasuk = document.querySelectorAll('.btn-edit-suratmasuk');
const formEditMasuk = document.getElementById('formEditSuratMasuk');
if (formEditMasuk && editButtonsMasuk.length > 0) {
  editButtonsMasuk.forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('edit_id_masuk').value = this.dataset.id;
      document.getElementById('edit_nomor_surat_masuk').value = this.dataset.nomor;
      document.getElementById('edit_pengirim').value = this.dataset.pengirim;
      // Populate tujuan_surat and tujuan_surat_lainnya
      const tujuanSelect = document.getElementById('edit_tujuan_surat');
      const tujuanLainnyaInput = document.getElementById('edit_tujuan_surat_lainnya');
      if (tujuanSelect) {
        // Normalize dataset value
        const rawTujuan = this.dataset.tujuan || '';
        // Try to match an option, case-insensitive
        let matched = false;
        for (const opt of tujuanSelect.options) {
          if (!opt.value) continue;
          if (opt.value.toString().toLowerCase() === rawTujuan.toString().toLowerCase()) {
            tujuanSelect.value = opt.value;
            matched = true;
            break;
          }
        }
        if (!matched) {
          // choose 'Lainnya' and set the free-text input
          tujuanSelect.value = 'Lainnya';
          if (tujuanLainnyaInput) {
            tujuanLainnyaInput.style.display = '';
            tujuanLainnyaInput.required = true;
            tujuanLainnyaInput.value = rawTujuan;
          }
        } else {
          if (tujuanLainnyaInput) {
            tujuanLainnyaInput.style.display = 'none';
            tujuanLainnyaInput.required = false;
            tujuanLainnyaInput.value = '';
          }
        }
      }
      if (window.flatpickr && document.getElementById('edit_tanggal_terima')) {
        flatpickr('#edit_tanggal_terima', {
          dateFormat: 'Y-m-d',
          altInput: true,
          altFormat: 'l, d F Y',
          allowInput: false
        }).setDate(this.dataset.tanggal, true);
        document.getElementById('edit_tanggal_terima').value = this.dataset.tanggal;
      }
      // Populate disposisi fields
      if (document.getElementById('edit_isi_disposisi')) {
        document.getElementById('edit_isi_disposisi').value = this.dataset.isi_disposisi || '';
      }
      if (document.getElementById('edit_tgl_disposisi')) {
        // Normalize possible placeholder values stored in DB (e.g. '0000-00-00' or '-')
        let tglVal = (this.dataset.tgl_disposisi || '').toString().trim();
        if (tglVal === '0000-00-00' || tglVal === '-' ) tglVal = '';

        if (window.flatpickr) {
          try {
            flatpickr('#edit_tgl_disposisi', {
              dateFormat: 'Y-m-d',
              altInput: true,
              altFormat: 'l, d F Y',
              allowInput: false
            }).setDate(tglVal || null, true);
            document.getElementById('edit_tgl_disposisi').value = tglVal;
          } catch (e) {
            document.getElementById('edit_tgl_disposisi').value = tglVal;
          }
        } else {
          document.getElementById('edit_tgl_disposisi').value = tglVal;
        }
      }
      document.getElementById('edit_perihal_masuk').value = this.dataset.perihal;
      document.getElementById('edit_fileLama_masuk').innerHTML = this.dataset.file ? `File lama: <a href='${baseUrl}/uploads/suratmasuk/${this.dataset.file}' target='_blank' class='text-info'>Lihat File</a>` : '';
      formEditMasuk.action = `${baseUrl}/suratmasuk/update/${this.dataset.id}`;
      document.getElementById('edit_file_surat_masuk').value = '';
      document.getElementById('edit_filePreview_masuk').innerHTML = '';
    });
  });
}

// --- Modal Edit Surat Tugas ---
const editButtonsTugas = document.querySelectorAll('.btn-edit-surattugas');
const formEditTugas = document.getElementById('formEditSuratTugas');
if (formEditTugas && editButtonsTugas.length > 0) {
  editButtonsTugas.forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id || '';
      const nomor = this.dataset.nomor || '';
      const rawTujuan = (this.dataset.tujuan || '').toString();
      const tanggal = this.dataset.tanggal || '';
      const perihal = this.dataset.perihal || '';
      const file = this.dataset.file || '';

      const idInput = document.getElementById('edit_id_tugas');
      if (idInput) idInput.value = id;
      const nomorInput = document.getElementById('edit_nomor_surat_tugas');
      if (nomorInput) nomorInput.value = nomor;
  // populate Asal Surat (asal/tujuan field)
  const asal = this.dataset.asal || '';
  const asalInput = document.getElementById('edit_tujuan_tugas');
  if (asalInput) asalInput.value = asal;

      // Populate tujuan select and 'lainnya' input
      const tujuanSelect = document.getElementById('edit_tujuan_surat');
      const tujuanLainnya = document.getElementById('edit_tujuan_surat_lainnya');
      if (tujuanSelect) {
        const cleaned = (rawTujuan === '-' ? '' : rawTujuan).toString();
        let matched = false;
        for (const opt of tujuanSelect.options) {
          if (!opt.value) continue;
          if (opt.value.toString().toLowerCase() === cleaned.toLowerCase()) {
            tujuanSelect.value = opt.value;
            matched = true;
            break;
          }
        }
        if (!matched && cleaned) {
          tujuanSelect.value = 'Lainnya';
          if (tujuanLainnya) {
            tujuanLainnya.style.display = '';
            tujuanLainnya.required = true;
            tujuanLainnya.value = cleaned;
          }
        } else {
          if (tujuanLainnya) {
            tujuanLainnya.style.display = 'none';
            tujuanLainnya.required = false;
            tujuanLainnya.value = '';
          }
        }
        try { tujuanSelect.dispatchEvent(new Event('change')); } catch (e) {}
      }

      // tanggal
      const tanggalInput = document.getElementById('edit_tanggal_tugas');
      if (window.flatpickr && tanggalInput) {
        try {
          flatpickr('#edit_tanggal_tugas', {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'l, d F Y',
            allowInput: false
          }).setDate(tanggal, true);
          tanggalInput.value = tanggal;
        } catch (e) { tanggalInput.value = tanggal; }
      } else if (tanggalInput) {
        tanggalInput.value = tanggal;
      }

      // tgl pelaksanaan (normalize sentinel values)
      const tglPelInput = document.getElementById('edit_tgl_pelaksanaan');
      if (tglPelInput) {
        let pel = (this.dataset.tgl_pelaksanaan || '').toString().trim();
        if (pel === '0000-00-00' || pel === '-') pel = '';
        if (window.flatpickr) {
            try {
            flatpickr('#edit_tgl_pelaksanaan', {
              dateFormat: 'Y-m-d',
              altInput: true,
              altFormat: 'l, d F Y',
              allowInput: false
            }).setDate(pel || null, true);
            tglPelInput.value = pel;
          } catch (e) { tglPelInput.value = pel; }
        } else { tglPelInput.value = pel; }
      }

      const perihalInput = document.getElementById('edit_perihal_tugas');
      if (perihalInput) perihalInput.value = perihal;

      const fileLama = document.getElementById('edit_fileLama_tugas');
      if (fileLama) fileLama.innerHTML = file ? `File lama: <a href='${baseUrl}/uploads/surattugas/${file}' target='_blank' class='text-info'>Lihat File</a>` : '';

      formEditTugas.action = `${baseUrl}/surattugas/update/${id}`;

      const fileInput = document.getElementById('edit_file_surat_tugas');
      const preview = document.getElementById('edit_filePreview_tugas');
      if (fileInput) fileInput.value = '';
      if (preview) preview.innerHTML = '';
    });
  });
}

// --- Handler hapus surat keluar ---
// document.addEventListener('DOMContentLoaded', function () {
//   // Handler hapus surat keluar (modular, mirip surat tugas)
//   const hapusModal = document.getElementById('modalHapusSuratKeluar');
//   if (hapusModal) {
//     hapusModal.addEventListener('show.bs.modal', function (event) {
//       const button = event.relatedTarget;
//       if (!button) return;
//       const id = button.getAttribute('data-id');
//       const tujuan = button.getAttribute('data-tujuan');
//       const nomor = button.getAttribute('data-nomor');
//       const actionUrl = button.getAttribute('data-action');
//       const modalBody = document.getElementById('hapusModalBody');
//       modalBody.innerHTML = `🗑️ Hapus surat ke <strong>${tujuan}</strong>?<br>Nomor: <strong>${nomor}</strong>`;
//       document.getElementById('formHapusSuratKeluar').setAttribute('action', actionUrl);
//     });
//   }
// });

// --- Handler hapus surat masuk ---
// Handled centrally in public/js/archive.shared.js to avoid duplicate/conflicting modal handlers.
// Removed local handler to prevent Bootstrap delegated modal conflicts.

// --- Fungsi tanggal edit surat keluar ---
function setTanggalEditSuratKeluar(tanggal) {
  if (window.flatpickrEdit && document.getElementById('edit_tanggal_surat')) {
    window.flatpickrEdit.setDate(tanggal, true);
    document.getElementById('edit_tanggal_surat').value = tanggal;
  } else if (document.getElementById('edit_tanggal_surat')) {
    document.getElementById('edit_tanggal_surat').value = tanggal;
  }
}

// --- Preview file upload Modal Tambah Surat Masuk ---
document.addEventListener("DOMContentLoaded", () => {
  const inputFile = document.getElementById("modalFileSurat");
  const previewFile = document.getElementById("modalFilePreview");
  if (inputFile && previewFile) {
    try { window.attachFilePreview('#modalFileSurat', '#modalFilePreview'); } catch(e) {}
  }

  // --- Preview file upload Modal Edit Surat Masuk ---
  const inputFileEditMasuk = document.getElementById("edit_file_surat_masuk");
  const previewFileEditMasuk = document.getElementById("edit_filePreview_masuk");
  if (inputFileEditMasuk && previewFileEditMasuk) {
    try { window.attachFilePreview('#edit_file_surat_masuk', '#edit_filePreview_masuk'); } catch(e) {}
  }

  // --- Flatpickr untuk modal tambah & edit surat masuk ---
  if (window.flatpickr) {
    try { window.attachFlatpickr('#modalTanggalTerima'); } catch(e){}
    try { window.attachFlatpickr('#edit_tanggal_terima'); } catch(e){}
  }
});


// --- Preview file upload Modal Tambah Surat Keluar ---
document.addEventListener("DOMContentLoaded", () => {
  // Dashboard Chart.js init
  if (document.body.classList.contains('dashboard-page')) {
    const chartDataScript = document.getElementById('chart-surat-data');
    if (chartDataScript && window.Chart) {
      try {
        const chartData = JSON.parse(chartDataScript.textContent);
        const ctx = document.getElementById('chartSurat').getContext('2d');
        new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: chartData.labels,
            datasets: [{
              label: 'Distribusi Surat',
              data: chartData.data,
              // Warna: Merah, Kuning, Biru
              backgroundColor: ['#dc3545', '#ffc107', '#0d6efd'],
              borderColor: '#1e212d',
              borderWidth: 4
            }]
          },
          options: {
            responsive: true,
            cutout: '60%',
            plugins: {
              legend: {
                position: 'bottom',
                labels: {
                  color: '#ccc',
                  font: { size: 13 }
                }
              },
              tooltip: {
                backgroundColor: '#222',
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 }
              }
            }
          }
        });
      } catch (e) { console.error('Chart data error:', e); }
    }
  }

  const inputFileKeluar = document.getElementById("modalFileSuratKeluar");
  const previewFileKeluar = document.getElementById("modalFilePreviewKeluar");
  if (inputFileKeluar && previewFileKeluar) {
    try { window.attachFilePreview('#modalFileSuratKeluar', '#modalFilePreviewKeluar'); } catch(e){}
  }

  // --- Flatpickr untuk modal tambah surat keluar ---
  try { if (window.flatpickr) window.attachFlatpickr('#modalTanggalKirim'); } catch(e){}
});
