<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="mt-4">Tables</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">Tables</li>
</ol>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fas fa-table me-1"></i> Sales Data</span>
        <span class="badge bg-secondary" id="recordBadge">Loading...</span>
    </div>
    <div class="card-body">

        <!-- Controls: per-page + search -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <label class="mb-0 text-muted small">Show</label>
                <select id="perPageSelect" class="form-select form-select-sm d-inline-block w-auto">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <label class="mb-0 text-muted small">entries</label>
            </div>
            <!-- Search — tidak reload, kirim AJAX -->
            <div class="d-flex align-items-center gap-2">
                <label class="mb-0 text-muted small">Search:</label>
                <div class="input-group input-group-sm" style="width: 220px;">
                    <input type="text" id="searchInput" class="form-control"
                           placeholder="Cari di semua kolom..." autocomplete="off" />
                    <button class="btn btn-outline-secondary" id="clearSearch" type="button"
                            style="display:none" title="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="salesTable">
                <thead class="table-light" id="tableHead"></thead>
                <tbody id="tableBody">
                    <tr>
                        <td colspan="13" class="text-center py-5 text-muted">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Loading data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Info + pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <div class="text-muted small" id="tableInfo"></div>
            <nav aria-label="Table pagination">
                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
            </nav>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(async function () {
    // ── State ─────────────────────────────────────────────────
    let currentPage = 1;
    let perPage     = 10;
    let searchQuery = '';
    let headBuilt   = false;
    let searchTimer = null;         // debounce timer untuk search
    const API_URL   = '<?= base_url('api/table-data') ?>';

    // ── Fetch satu halaman ────────────────────────────────────
    async function fetchPage(page) {
        currentPage = page;
        setBodyLoading();

        const params = new URLSearchParams({
            page:     page,
            per_page: perPage,
            search:   searchQuery,
        });

        try {
            const res  = await fetch(API_URL + '?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const json = await res.json();

            if (!headBuilt) {
                buildHead(json.fields);
                headBuilt = true;
            }

            buildBody(json.data, json.fields);
            updateInfo(json);
            buildPagination(json.current_page, json.last_page);

        } catch (err) {
            document.getElementById('tableBody').innerHTML =
                '<tr><td colspan="99" class="text-center text-danger py-4">' +
                '<i class="fas fa-circle-exclamation me-2"></i>Gagal memuat data: ' +
                err.message + '</td></tr>';
            console.error('fetchPage error:', err);
        }
    }

    // ── Builder: thead ────────────────────────────────────────
    function buildHead(fields) {
        const cells = fields.map(f =>
            '<th class="text-nowrap">' + f.replace(/_/g, ' ') + '</th>'
        ).join('');
        document.getElementById('tableHead').innerHTML = '<tr>' + cells + '</tr>';
    }

    // ── Builder: tbody ────────────────────────────────────────
    function buildBody(rows, fields) {
        if (!rows || rows.length === 0) {
            const msg = searchQuery
                ? 'Tidak ada hasil untuk "<strong>' + escHtml(searchQuery) + '</strong>"'
                : 'No data found';
            document.getElementById('tableBody').innerHTML =
                '<tr><td colspan="' + fields.length + '" class="text-center text-muted py-4">' + msg + '</td></tr>';
            return;
        }

        const html = rows.map(row => {
            const cells = fields.map(f => {
                const val = row[f];
                return '<td>' + (val !== null && val !== undefined ? escHtml(String(val)) : '') + '</td>';
            }).join('');
            return '<tr>' + cells + '</tr>';
        }).join('');

        document.getElementById('tableBody').innerHTML = html;
    }

    // ── Builder: info text ────────────────────────────────────
    function updateInfo(json) {
        const total    = json.total.toLocaleString();
        const filtered = searchQuery ? ' (filtered)' : '';
        document.getElementById('recordBadge').textContent = json.total.toLocaleString() + ' records' + filtered;

        document.getElementById('tableInfo').textContent = json.total === 0
            ? 'No entries found'
            : 'Showing ' + json.from.toLocaleString() +
              ' to '     + json.to.toLocaleString() +
              ' of '     + total + ' entries' + filtered;
    }

    // ── Builder: pagination ───────────────────────────────────
    function buildPagination(current, last) {
        const items = [];
        items.push(makeItem('&lsaquo;', current - 1, current === 1, false, 'Previous'));

        const start = Math.max(1, current - 2);
        const end   = Math.min(last, current + 2);

        if (start > 1) {
            items.push(makeItem('1', 1));
            if (start > 2) items.push(makeEllipsis());
        }
        for (let i = start; i <= end; i++) {
            items.push(makeItem(i, i, false, i === current));
        }
        if (end < last) {
            if (end < last - 1) items.push(makeEllipsis());
            items.push(makeItem(last, last));
        }

        items.push(makeItem('&rsaquo;', current + 1, current === last, false, 'Next'));
        document.getElementById('pagination').innerHTML = items.join('');
    }

    function makeItem(label, page, disabled = false, active = false, ariaLabel = '') {
        const cls   = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
        const aria  = ariaLabel ? ' aria-label="' + ariaLabel + '"' : '';
        const click = (!disabled && !active)
            ? ' onclick="window._tableFetch(' + page + '); return false;"'
            : '';
        return '<li class="' + cls + '"><a class="page-link" href="#"' + aria + click + '>' + label + '</a></li>';
    }

    function makeEllipsis() {
        return '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }

    // ── Loading state ─────────────────────────────────────────
    function setBodyLoading() {
        const cols = headBuilt
            ? document.getElementById('tableHead').querySelectorAll('th').length
            : 13;
        document.getElementById('tableBody').innerHTML =
            '<tr><td colspan="' + cols + '" class="text-center py-5 text-muted">' +
            '<div class="spinner-border spinner-border-sm me-2" role="status"></div>' +
            'Loading...</td></tr>';
    }

    // ── Escape HTML ───────────────────────────────────────────
    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── Expose ke onclick pagination ──────────────────────────
    window._tableFetch = fetchPage;

    // ── Per-page dropdown ─────────────────────────────────────
    document.getElementById('perPageSelect').addEventListener('change', function () {
        perPage   = parseInt(this.value, 10);
        headBuilt = false;
        fetchPage(1);
    });

    // ── Search input — debounce 400ms, tidak reload ───────────
    const searchInput = document.getElementById('searchInput');
    const clearBtn    = document.getElementById('clearSearch');

    searchInput.addEventListener('input', function () {
        // Tampilkan/sembunyikan tombol X
        clearBtn.style.display = this.value ? 'block' : 'none';

        // Debounce: tunggu 400ms setelah user berhenti mengetik
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            searchQuery = this.value.trim();
            fetchPage(1);    // selalu mulai dari halaman 1 saat search
        }, 400);
    });

    // Tombol X — clear search
    clearBtn.addEventListener('click', function () {
        searchInput.value    = '';
        clearBtn.style.display = 'none';
        searchQuery          = '';
        fetchPage(1);
        searchInput.focus();
    });

    // ── Initial load ──────────────────────────────────────────
    await fetchPage(1);
})();
</script>
<?= $this->endSection() ?>
