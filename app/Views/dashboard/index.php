<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<!-- ── Stat Cards ─────────────────────────────────────────── -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="small text-white-50">Total Revenue</div>
                <div class="fs-5 fw-bold">$<?= number_format($summary->total_revenue ?? 0, 0) ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= base_url('charts') ?>">View Charts</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="small text-white-50">Total Profit</div>
                <div class="fs-5 fw-bold">$<?= number_format($summary->total_profit ?? 0, 0) ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= base_url('charts') ?>">View Charts</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <div class="small text-white-50">Units Sold</div>
                <div class="fs-5 fw-bold"><?= number_format($summary->total_units ?? 0) ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= base_url('tables') ?>">View Tables</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <div class="small text-white-50">Total Records</div>
                <div class="fs-5 fw-bold"><?= number_format($summary->total_records ?? 0) ?></div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= base_url('tables') ?>">View Tables</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- ── Charts ─────────────────────────────────────────────── -->
<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-area me-1"></i>
                Revenue &amp; Profit per Year
            </div>
            <div class="card-body">
                <canvas id="myAreaChart" width="100%" height="40"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Revenue per Product Line
            </div>
            <div class="card-body">
                <canvas id="myBarChart" width="100%" height="40"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ── Sales Data Table — identik dengan /tables ─────────── -->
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script>
// ── Charts ────────────────────────────────────────────────────
const COLORS = [
    'rgba(13,110,253,0.75)',  'rgba(25,135,84,0.75)',
    'rgba(255,193,7,0.75)',   'rgba(220,53,69,0.75)',
    'rgba(111,66,193,0.75)',  'rgba(13,202,240,0.75)',
    'rgba(253,126,20,0.75)',  'rgba(214,51,132,0.75)',
    'rgba(32,201,151,0.75)',  'rgba(108,117,125,0.75)',
];

new Chart(document.getElementById('myAreaChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: <?= $areaLabels ?>,
        datasets: [
            {
                label: 'Total Revenue',
                data: <?= $areaRevenue ?>,
                backgroundColor: 'rgba(13,110,253,0.10)',
                borderColor: 'rgba(13,110,253,1)',
                pointBackgroundColor: 'rgba(13,110,253,1)',
                pointBorderColor: '#fff',
                pointRadius: 5,
                fill: true,
            },
            {
                label: 'Total Profit',
                data: <?= $areaProfit ?>,
                backgroundColor: 'rgba(25,135,84,0.10)',
                borderColor: 'rgba(25,135,84,1)',
                pointBackgroundColor: 'rgba(25,135,84,1)',
                pointBorderColor: '#fff',
                pointRadius: 5,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            xAxes: [{ gridLines: { display: false } }],
            yAxes: [{ ticks: { callback: v => '$' + (v / 1e6).toFixed(1) + 'M' } }]
        },
        tooltips: {
            mode: 'index',
            callbacks: {
                label: (item, data) =>
                    data.datasets[item.datasetIndex].label + ': $' + Number(item.yLabel).toLocaleString()
            }
        },
        legend: { display: true, position: 'top' }
    }
});

new Chart(document.getElementById('myBarChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?= $barLabels ?>,
        datasets: [{
            label: 'Total Revenue',
            data: <?= $barRevenue ?>,
            backgroundColor: COLORS,
            borderColor: 'rgba(255,255,255,0.3)',
            borderWidth: 1,
        }]
    },
    options: {
        responsive: true,
        scales: {
            xAxes: [{ gridLines: { display: false }, ticks: { maxRotation: 25 } }],
            yAxes: [{ ticks: { callback: v => '$' + (v / 1e6).toFixed(1) + 'M' } }]
        },
        tooltips: { callbacks: { label: item => '$' + Number(item.yLabel).toLocaleString() } },
        legend: { display: false }
    }
});

// ── Table — identik dengan tables.php ─────────────────────────
(async function () {
    let currentPage = 1;
    let perPage     = 10;
    let searchQuery = '';
    let headBuilt   = false;
    let searchTimer = null;
    const API_URL   = '<?= base_url('api/table-data') ?>';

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
            console.error(err);
        }
    }

    function buildHead(fields) {
        const cells = fields.map(f =>
            '<th class="text-nowrap">' + f.replace(/_/g, ' ') + '</th>'
        ).join('');
        document.getElementById('tableHead').innerHTML = '<tr>' + cells + '</tr>';
    }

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

    function updateInfo(json) {
        const total    = json.total.toLocaleString();
        const filtered = searchQuery ? ' (filtered)' : '';
        document.getElementById('recordBadge').textContent = json.total.toLocaleString() + ' records' + filtered;
        document.getElementById('tableInfo').textContent = json.total === 0
            ? 'No entries found'
            : 'Showing ' + json.from.toLocaleString() + ' to ' + json.to.toLocaleString() +
              ' of ' + total + ' entries' + filtered;
    }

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

    function setBodyLoading() {
        const cols = headBuilt
            ? document.getElementById('tableHead').querySelectorAll('th').length
            : 13;
        document.getElementById('tableBody').innerHTML =
            '<tr><td colspan="' + cols + '" class="text-center py-5 text-muted">' +
            '<div class="spinner-border spinner-border-sm me-2" role="status"></div>' +
            'Loading...</td></tr>';
    }

    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    window._tableFetch = fetchPage;

    document.getElementById('perPageSelect').addEventListener('change', function () {
        perPage   = parseInt(this.value, 10);
        headBuilt = false;
        fetchPage(1);
    });

    const searchInput = document.getElementById('searchInput');
    const clearBtn    = document.getElementById('clearSearch');

    searchInput.addEventListener('input', function () {
        clearBtn.style.display = this.value ? 'block' : 'none';
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            searchQuery = this.value.trim();
            fetchPage(1);
        }, 400);
    });

    clearBtn.addEventListener('click', function () {
        searchInput.value      = '';
        clearBtn.style.display = 'none';
        searchQuery            = '';
        fetchPage(1);
        searchInput.focus();
    });

    await fetchPage(1);
})();
</script>
<?= $this->endSection() ?>
