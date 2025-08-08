<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Grafik KPI'; ?></title>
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
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
    <div class="jumbotron">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-4"><i class="fa-solid fa-chart-column"></i> Grafik KPI</h2>
            <div>
                <a href="<?= base_url('kpi'); ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="alert alert-info shadow-sm">
        <i class="fa-solid fa-circle-info"></i> 
            Berikut adalah tampilan grafik dari data KPI. Grafik ini memberikan visualisasi yang jelas mengenai kinerja tim dalam mencapai target KPI.
        </div>
        
        <canvas id="kpiChart" height="120"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('kpiChart').getContext('2d');
    const chartData = <?= json_encode($chart); ?>;

    const labels = chartData.map(row => row.karyawan);
    const ontime = chartData.map(row => row.ontime);
    const late = chartData.map(row => row.late);

    const gradientOntime = ctx.createLinearGradient(0, 0, 0, 400);
    gradientOntime.addColorStop(0, 'rgba(54, 162, 235, 0.8)');
    gradientOntime.addColorStop(1, 'rgba(54, 162, 235, 0.2)');

    const gradientLate = ctx.createLinearGradient(0, 0, 0, 400);
    gradientLate.addColorStop(0, 'rgba(255, 99, 132, 0.8)');
    gradientLate.addColorStop(1, 'rgba(255, 99, 132, 0.2)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Ontime',
                    data: ontime,
                    backgroundColor: gradientOntime,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'Late',
                    data: late,
                    backgroundColor: gradientLate,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'Persentase Ontime (%)',
                    data: ontime.map((val, i) => (val / (val + late[i]) * 100).toFixed(1)),
                    type: 'line',
                    yAxisID: 'percentage',
                    borderColor: '#4CAF50',
                    backgroundColor: '#4CAF50',
                    tension: 0.3,
                    fill: false,
                    pointStyle: 'circle',
                    pointRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.type === 'line') {
                                return `Persentase Ontime: ${context.formattedValue}%`;
                            }
                            return `${context.dataset.label}: ${context.formattedValue}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah KPI' }
                },
                percentage: {
                    position: 'right',
                    beginAtZero: true,
                    max: 100,
                    ticks: { callback: value => value + '%' },
                    title: { display: true, text: 'Persentase' }
                }
            },
            animation: {
                duration: 1500,
                easing: 'easeOutBounce'
            }
        }
    });
    </script>

</body>
</html>
