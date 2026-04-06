<?= $this->extend('layouts/main') ?>

<?= $this->section('head_css') ?>
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1 class="mt-4">Tables</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">Tables</li>
</ol>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fas fa-table me-1"></i> Sales Data</span>
        <span class="badge bg-secondary"><?= number_format(count($salesData)) ?> records</span>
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
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url('assets/js/datatables-simple-demo.js') ?>"></script>
<?= $this->endSection() ?>
