<?= $this->extend('layouts/main') ?>

<?= $this->section('head_css') ?>
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<!-- StatCards -->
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

<!-- Charts -->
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

<!-- DataTable -->
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fas fa-table me-1"></i> Sales Data</span>
        <span class="badge bg-secondary"><?= number_format($summary->total_records ?? 0) ?> records</span>
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <?php foreach ($fields as $field): ?>
                        <th><?= esc(str_replace('_', ' ', $field)) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <?php foreach ($fields as $field): ?>
                        <th><?= esc(str_replace('_', ' ', $field)) ?></th>
                    <?php endforeach; ?>
                </tr>
            </tfoot>
            <tbody>
                <?php foreach ($salesData as $row): ?>
                    <tr>
                        <?php foreach ($fields as $field): ?>
                            <td><?= esc($row->$field) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script>
var COLORS = [
    'rgba(13,110,253,0.75)',  'rgba(25,135,84,0.75)',
    'rgba(255,193,7,0.75)',   'rgba(220,53,69,0.75)',
    'rgba(111,66,193,0.75)',  'rgba(13,202,240,0.75)',
    'rgba(253,126,20,0.75)',  'rgba(214,51,132,0.75)',
    'rgba(32,201,151,0.75)',  'rgba(108,117,125,0.75)',
];

// ── Area Chart: Revenue & Profit per Year ────────────────────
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
            yAxes: [{
                ticks: { callback: function(v) { return '$' + (v/1e6).toFixed(1) + 'M'; } }
            }]
        },
        tooltips: {
            mode: 'index',
            callbacks: {
                label: function(item, data) {
                    return data.datasets[item.datasetIndex].label +
                           ': $' + Number(item.yLabel).toLocaleString();
                }
            }
        },
        legend: { display: true, position: 'top' }
    }
});

// ── Bar Chart: Revenue per Product Line ──────────────────────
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
            yAxes: [{
                ticks: { callback: function(v) { return '$' + (v/1e6).toFixed(1) + 'M'; } }
            }]
        },
        tooltips: {
            callbacks: {
                label: function(item) {
                    return '$' + Number(item.yLabel).toLocaleString();
                }
            }
        },
        legend: { display: false }
    }
});
</script>

<!-- DataTables — library dulu, baru init -->
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url('assets/js/datatables-simple-demo.js') ?>"></script>
<?= $this->endSection() ?>
