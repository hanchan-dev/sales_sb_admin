<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="mt-4">Charts</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">Charts</li>
</ol>

<div class="card mb-4">
    <div class="card-body text-muted small">
        Semua chart menggunakan data langsung dari tabel <code>sales_data</code>.
        Library: <a href="https://www.chartjs.org/docs/latest/" target="_blank">Chart.js 2.8</a>.
    </div>
</div>

<!-- ── Area Chart: Trend Revenue & Profit per Tahun ─────── -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-chart-area me-1"></i>
        Revenue &amp; Profit Trend per Year
    </div>
    <div class="card-body">
        <canvas id="myAreaChart" width="100%" height="30"></canvas>
    </div>
    <div class="card-footer small text-muted">
        Query: <code>SELECT Year, SUM(Total_Revenue), SUM(Total_Profit) FROM sales_data GROUP BY Year</code>
    </div>
</div>

<!-- ── Bar + Pie ──────────────────────────────────────────── -->
<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Revenue &amp; Units Sold per Order Method
            </div>
            <div class="card-body">
                <canvas id="myBarChart" width="100%" height="50"></canvas>
            </div>
            <div class="card-footer small text-muted">
                Query: <code>GROUP BY Order_method_type</code>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Revenue Share per Product Line
            </div>
            <div class="card-body">
                <canvas id="myPieChart" width="100%" height="50"></canvas>
            </div>
            <div class="card-footer small text-muted">
                Query: <code>GROUP BY Product_line</code>
            </div>
        </div>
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

// ── Data dari controller ─────────────────────────────────────
var areaLabels  = <?= $areaLabels ?>;
var areaRevenue = <?= $areaRevenue ?>;
var areaProfit  = <?= $areaProfit ?>;
var barLabels   = <?= $barLabels ?>;
var barRevenue  = <?= $barRevenue ?>;
var barUnits    = <?= $barUnits ?>;
var pieLabels   = <?= $pieLabels ?>;
var pieRevenue  = <?= $pieRevenue ?>;

// ── Area Chart ───────────────────────────────────────────────
new Chart(document.getElementById('myAreaChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: areaLabels,
        datasets: [
            {
                label: 'Total Revenue',
                data: areaRevenue,
                backgroundColor: 'rgba(13,110,253,0.10)',
                borderColor: 'rgba(13,110,253,1)',
                pointBackgroundColor: 'rgba(13,110,253,1)',
                pointBorderColor: '#fff',
                pointRadius: 5,
                fill: true,
            },
            {
                label: 'Total Profit',
                data: areaProfit,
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
                ticks: {
                    callback: function(v) { return '$' + (v / 1e6).toFixed(1) + 'M'; }
                }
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

// ── Bar Chart: Revenue per Order Method ──────────────────────
new Chart(document.getElementById('myBarChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: barLabels,
        datasets: [
            {
                label: 'Revenue',
                data: barRevenue,
                backgroundColor: COLORS.slice(0, barLabels.length),
                borderColor: 'rgba(255,255,255,0.3)',
                borderWidth: 1,
                yAxisID: 'y-revenue',
            },
            {
                label: 'Units Sold',
                data: barUnits,
                type: 'line',
                backgroundColor: 'transparent',
                borderColor: 'rgba(220,53,69,0.9)',
                pointBackgroundColor: 'rgba(220,53,69,1)',
                pointBorderColor: '#fff',
                pointRadius: 5,
                fill: false,
                yAxisID: 'y-units',
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            xAxes: [{ gridLines: { display: false }, ticks: { maxRotation: 20 } }],
            yAxes: [
                {
                    id: 'y-revenue',
                    position: 'left',
                    ticks: { callback: function(v) { return '$' + (v/1e6).toFixed(0) + 'M'; } }
                },
                {
                    id: 'y-units',
                    position: 'right',
                    gridLines: { drawOnChartArea: false },
                    ticks: { callback: function(v) { return Number(v).toLocaleString(); } }
                }
            ]
        },
        tooltips: {
            mode: 'index',
            callbacks: {
                label: function(item, data) {
                    var ds = data.datasets[item.datasetIndex];
                    if (ds.label === 'Revenue') {
                        return 'Revenue: $' + Number(item.yLabel).toLocaleString();
                    }
                    return 'Units: ' + Number(item.yLabel).toLocaleString();
                }
            }
        },
        legend: { display: true, position: 'top' }
    }
});

// ── Pie Chart: Revenue per Product Line ──────────────────────
new Chart(document.getElementById('myPieChart').getContext('2d'), {
    type: 'pie',
    data: {
        labels: pieLabels,
        datasets: [{
            data: pieRevenue,
            backgroundColor: COLORS.slice(0, pieLabels.length),
            borderColor: '#fff',
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        tooltips: {
            callbacks: {
                label: function(item, data) {
                    var label  = data.labels[item.index];
                    var value  = data.datasets[0].data[item.index];
                    var total  = data.datasets[0].data.reduce(function(a, b) { return a + b; }, 0);
                    var pct    = ((value / total) * 100).toFixed(1);
                    return label + ': $' + Number(value).toLocaleString() + ' (' + pct + '%)';
                }
            }
        },
        legend: { display: true, position: 'right' }
    }
});
</script>
<?= $this->endSection() ?>
