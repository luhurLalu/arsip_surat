<!-- Table header & pagination partial -->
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
