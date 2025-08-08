<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'Hitung KPI'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <?php include(APPPATH . 'Views/layouts/header.php'); ?>
    <style>
        body {
            background-color: #f4f4f4;
            margin-left: 250px;
            margin-top: 50px;
            padding: 20px;
            position: relative;
        }
        .jumbotron {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .table thead th {
            text-align: center;
            vertical-align: middle;
            font-weight: 600;
        }
        .bg-sales { background-color: #b3d7ff !important; }
        .bg-report { background-color: #f9c0c0 !important; }
        .bg-kpi { background-color: #ffe699 !important; }
        tbody td {
            text-align: center;
            vertical-align: middle;
        }
        tbody tr:hover {
            background-color: #f1f7ff;
            transition: 0.2s;
        }
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
    </style>
</head>
<body>
<div class="jumbotron bg-white text-black">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-4"><i class="fa-solid fa-chart-line"></i> Rekap Data KPI</h2>
        <div>
            <a href="<?= base_url('kpi'); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    
    <div class="alert alert-info shadow-sm">
        <i class="fa-solid fa-circle-info"></i> 
        Berikut adalah rekapitulasi KPI Marketing. Data ini digunakan untuk memantau pencapaian dan kinerja tim.
    </div>

    <table class="table table-bordered table-striped align-middle shadow-sm">
        <thead>
            <tr>
                <th rowspan="2">Nama</th>
                <th colspan="6" class="bg-sales">Sales</th>
                <th colspan="6" class="bg-report">Report</th>
                <th rowspan="2" class="bg-kpi">Skor KPI</th>
            </tr>
            <tr>
                <th class="bg-sales">Target</th>
                <th class="bg-sales">Actual</th>
                <th class="bg-sales">Pencapaian</th>
                <th class="bg-sales">Bobot Sales</th>
                <th class="bg-sales">Late Sales</th>
                <th class="bg-sales">Total Bobot</th>

                <th class="bg-report">Target</th>
                <th class="bg-report">Actual</th>
                <th class="bg-report">Pencapaian</th>
                <th class="bg-report">Actual Bobot</th>
                <th class="bg-report">Late Report</th>
                <th class="bg-report">Total Bobot</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($kpi)): ?>
                <?php foreach ($kpi as $row): ?>
                    <tr>
                        <td><?= esc($row['nama'] ?? '-') ?></td>
                        <td><?= esc($row['sales_target'] ?? 0) ?></td>
                        <td><?= esc($row['sales_actual'] ?? 0) ?></td>
                        <td><?= esc($row['sales_pencapaian'] ?? 0) ?>%</td>
                        <td><?= esc($row['bobot_sales'] ?? 0) ?>%</td>
                        <td><?= esc($row['late_sales'] ?? 0) ?></td>
                        <td><?= esc($row['total_bobot_sales'] ?? 0) ?></td>

                        <td><?= esc($row['report_target'] ?? 0) ?></td>
                        <td><?= esc($row['report_actual'] ?? 0) ?></td>
                        <td><?= esc($row['report_pencapaian'] ?? 0) ?>%</td>
                        <td><?= esc($row['bobot_report'] ?? 0) ?>%</td>
                        <td><?= esc($row['late_report'] ?? 0) ?></td>
                        <td><?= esc($row['total_bobot_report'] ?? 0) ?></td>

                        <td><strong><?= esc($row['kpi_total'] ?? 0) ?>%</strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="15" class="text-center text-muted">Tidak ada data KPI</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
