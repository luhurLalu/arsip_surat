/* Shared client logic for search, pagination, bulk delete, and modal handling.
   Centralized for suratmasuk, suratkeluar, surattugas.
*/

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('searchInput');
  const table = document.getElementById('suratTable');
  const paginationControls = document.getElementById('paginationControls');
  const noResultMessage = document.getElementById('noResultMessage');
  const rowsPerPage = 8;

  // Cache global modal/form elements to avoid repeated lookups
  const modalEl = document.getElementById('modalHapusGlobal');
  const modalBody = document.getElementById('hapusGlobalModalBody');
  const formHapusGlobal = document.getElementById('formHapusGlobal');

  // small helper to avoid injecting unescaped HTML into the modal
  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function isBootstrapAvailable() { return typeof bootstrap !== 'undefined' && bootstrap.Modal; }
  function showModal(el) { if (isBootstrapAvailable()) { try { bootstrap.Modal.getOrCreateInstance(el).show(); } catch (e) { return false; } return true; } return false; }
  function hideModal(el) { if (isBootstrapAvailable()) { try { bootstrap.Modal.getOrCreateInstance(el).hide(); } catch (e) {} } }

  function getRows() {
    if (!table) return [];
    return Array.from(table.querySelectorAll('tbody tr.paginated'));
  }

  function renderPagination(filteredRows) {
    if (!paginationControls) return;
    paginationControls.innerHTML = '';
    const pageCount = Math.max(1, Math.ceil(filteredRows.length / rowsPerPage));
    for (let i = 1; i <= pageCount; i++) {
      const li = document.createElement('li');
      li.className = 'page-item' + (i === 1 ? ' active' : '');
      li.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
      paginationControls.appendChild(li);
    }
    paginationControls.querySelectorAll('a.page-link').forEach(a => {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        const page = parseInt(this.getAttribute('data-page')) || 1;
        showPage(filteredRows, page);
        paginationControls.querySelectorAll('li').forEach(li => li.classList.remove('active'));
        this.parentElement.classList.add('active');
      });
    });
  }

  function showPage(rows, page = 1) {
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const visible = rows.slice(start, end);
    getRows().forEach(r => r.style.display = 'none');
    visible.forEach(r => r.style.display = 'table-row');
  }

  function filterRows() {
    const q = (searchInput && searchInput.value || '').trim().toUpperCase();
    const rows = getRows();
    const filtered = rows.filter(r => {
      if (!q) return true;
      return r.textContent.toUpperCase().includes(q);
    });
    if (noResultMessage) noResultMessage.classList.toggle('d-none', filtered.length > 0);
    renderPagination(filtered);
    showPage(filtered, 1);
  }

  if (searchInput) searchInput.addEventListener('input', debounce(filterRows, 150));
  filterRows();

  function setupBulkDelete({ selectAllId, rowCheckboxSelector, btnBulkDeleteId, formBulkDeleteId, confirmBulkDeleteId }) {
    const selectAll = document.getElementById(selectAllId);
    const pageBtn = document.getElementById(btnBulkDeleteId);
    const pageConfirm = document.getElementById(confirmBulkDeleteId);
    const headerBtn = document.getElementById('btnBulkDelete');
    const headerConfirm = document.getElementById('confirmBulkDelete');
    const actualBtn = pageBtn || headerBtn;
    const actualConfirm = pageConfirm || headerConfirm;

    function getRowCheckboxes() { return document.querySelectorAll(rowCheckboxSelector); }

    function updateBulkDeleteVisibility() {
      const rowCheckboxes = getRowCheckboxes();
      const checked = Array.from(rowCheckboxes).some(cb => cb.checked);
      if (!actualBtn) return;
      if (checked) {
        actualBtn.classList.remove('d-none');
        actualBtn.classList.add('show');
      } else {
        actualBtn.classList.remove('show');
        setTimeout(() => { if (!actualBtn.classList.contains('show')) actualBtn.classList.add('d-none'); }, 300);
      }
    }

    if (selectAll) selectAll.addEventListener('change', function () { getRowCheckboxes().forEach(cb => cb.checked = selectAll.checked); updateBulkDeleteVisibility(); });
    function attachListeners() { getRowCheckboxes().forEach(cb => cb.addEventListener('change', function () { if (selectAll) selectAll.checked = Array.from(getRowCheckboxes()).every(cb => cb.checked); updateBulkDeleteVisibility(); })); }
    attachListeners();

    if (actualConfirm) actualConfirm.addEventListener('click', function () { const form = document.getElementById(formBulkDeleteId); if (form) form.submit(); });
  }

  // Initialize bulk-delete setups (only once per page type)
  if (document.getElementById('selectAllKeluar')) {
    setupBulkDelete({ selectAllId: 'selectAllKeluar', rowCheckboxSelector: '.rowCheckboxKeluar', btnBulkDeleteId: 'btnBulkDeleteKeluar', formBulkDeleteId: 'formBulkDeleteKeluar', confirmBulkDeleteId: 'confirmBulkDeleteKeluar' });
  } else if (document.getElementById('selectAllTugas')) {
    setupBulkDelete({ selectAllId: 'selectAllTugas', rowCheckboxSelector: '.rowCheckboxTugas', btnBulkDeleteId: 'btnBulkDeleteTugas', formBulkDeleteId: 'formBulkDeleteTugas', confirmBulkDeleteId: 'confirmBulkDeleteTugas' });
  } else if (document.getElementById('selectAll')) {
    setupBulkDelete({ selectAllId: 'selectAll', rowCheckboxSelector: '.rowCheckbox', btnBulkDeleteId: 'btnBulkDelete', formBulkDeleteId: 'formBulkDelete', confirmBulkDeleteId: 'confirmBulkDelete' });
  }

  // Header bulk-delete click: show same global modal used by per-row deletes
  // Header bulk-delete click: show same global modal used by per-row deletes
  document.addEventListener('click', function (e) {
    const btn = e.target.closest && e.target.closest('#btnBulkDelete, #btnBulkDeleteKeluar, #btnBulkDeleteTugas, .bulkdelete-anim');
    if (!btn) return;
    try { e.preventDefault(); } catch (err) {}
    if (e.stopImmediatePropagation) e.stopImmediatePropagation();
    if (e.stopPropagation) e.stopPropagation();

    let formId = 'formBulkDelete';
    if (btn.id === 'btnBulkDeleteKeluar') formId = 'formBulkDeleteKeluar';
    else if (btn.id === 'btnBulkDeleteTugas') formId = 'formBulkDeleteTugas';

    const form = document.getElementById(formId);
    const checkedCount = form ? form.querySelectorAll('input[type="checkbox"][name="ids[]"]:checked').length : document.querySelectorAll('input[type="checkbox"][name="ids[]"]:checked').length;
    if (!checkedCount) { return; }

    if (modalEl && modalBody && formHapusGlobal) {
      modalBody.innerHTML = `🗑️ Hapus <strong>${checkedCount}</strong> surat terpilih?`;
      formHapusGlobal.dataset.bulkTarget = formId;
      if (!showModal(modalEl)) { if (form) form.submit(); }
    } else {
      // fallback: try confirm button or native confirm
      const confirmId = (btn.id === 'btnBulkDeleteKeluar') ? 'confirmBulkDeleteKeluar' : (btn.id === 'btnBulkDeleteTugas' ? 'confirmBulkDeleteTugas' : 'confirmBulkDelete');
      const confirmBtn = document.getElementById(confirmId);
      if (confirmBtn) { try { confirmBtn.click(); } catch (err) { if (form) form.submit(); } return; }
      if (confirm('Hapus ' + checkedCount + ' item terpilih?')) { if (form) form.submit(); }
    }
  }, true);

  // Forward global modal submit to bulk form when bulkTarget is set
  (function () {
    if (!formHapusGlobal) return;
    formHapusGlobal.addEventListener('submit', function (e) {
      const bulkTarget = this.dataset.bulkTarget;
      if (bulkTarget) {
        e.preventDefault();
        delete this.dataset.bulkTarget;
        const bf = document.getElementById(bulkTarget);
        if (bf) bf.submit(); else { const f = document.querySelector('form'); if (f) f.submit(); }
        hideModal(modalEl);
      }
    });
  })();

  // Per-row delete: reuse same modal, set action and message
  if (modalEl) {
    const deleteSelector = '.btn-hapus-surattugas, .btn-hapus-suratmasuk, .btn-hapus-suratkeluar';
    document.addEventListener('click', function (e) {
      const btn = e.target.closest && e.target.closest(deleteSelector);
      if (!btn) return;
      try { e.preventDefault(); } catch (err) {}
      if (e.stopImmediatePropagation) e.stopImmediatePropagation();
      if (e.stopPropagation) e.stopPropagation();

      const actionUrl = btn.getAttribute('data-action');
      const title = btn.getAttribute('data-tujuan') || btn.getAttribute('data-pengirim') || '';
      const nomor = btn.getAttribute('data-nomor') || '';
      if (modalBody) {
        // display uppercase and escape any HTML characters
        const safeTitle = escapeHtml((title || '').toUpperCase());
        const safeNomor = escapeHtml((nomor || '').toUpperCase());
        modalBody.innerHTML = `🗑️ Hapus surat <strong>${safeTitle}</strong>?<br>Nomor: <strong>${safeNomor}</strong>`;
      }
      if (formHapusGlobal) formHapusGlobal.setAttribute('action', actionUrl || '#');

      // Clean any stray backdrop and body state
      document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
      document.body.classList.remove('modal-open');

      if (!showModal(modalEl)) {
        const f = document.getElementById('formHapusGlobal'); if (f) f.submit();
      }
    }, true);
  }

});

function debounce(fn, wait) {
  let t;
  return function () { clearTimeout(t); t = setTimeout(() => fn.apply(this, arguments), wait); };
}

  /* ----- Shared helpers: file preview and flatpickr wrapper ----- */
  window.attachFilePreview = function(inputSelectorOrEl, previewSelectorOrEl) {
    try {
      var inputEl = (typeof inputSelectorOrEl === 'string') ? document.querySelector(inputSelectorOrEl) : inputSelectorOrEl;
      var previewEl = (typeof previewSelectorOrEl === 'string') ? document.querySelector(previewSelectorOrEl) : previewSelectorOrEl;
      if (!inputEl || !previewEl) return false;
      inputEl.addEventListener('change', function(){
        var f = this.files && this.files[0];
        if (!f) return previewEl.innerHTML = '';
        var ext = (f.name||'').split('.').pop().toLowerCase();
        var icon = (window.fileIcons && window.fileIcons[ext]) || 'bi-file-earmark-fill text-light';
        var sizeMB = (f.size/1024/1024).toFixed(2);
        previewEl.innerHTML = '<i class="bi '+icon+'"></i> '+f.name+' ('+sizeMB+' MB)';
      });
      return true;
    } catch(e){ return false; }
  };

  window.attachFlatpickr = function(selector) {
    try {
      if (!window.flatpickr) return false;
      var el = (typeof selector === 'string') ? document.querySelector(selector) : selector;
      if (!el) return false;
      // Disallow manual text input to enforce using the datepicker UI
      flatpickr(el, { dateFormat: 'Y-m-d', altInput: true, altFormat: 'l, d F Y', allowInput: false });
      return true;
    } catch(e) { return false; }
  };
