<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

//include 'koneksi.php';
$tahun=date('Y');
$query = "SELECT status, COUNT(*) AS jml FROM `tbl_pengajuan` GROUP BY status";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$labels = [];
$jumlah = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Jika ada status kosong/NULL, beri label default
    $labels[] = !empty($row['status']) ? $row['status'] : 'Tidak Diketahui';
    $jumlah[] = (int) $row['jml'];
}
?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        .chart-container {
            width: 100%;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

<div class="chart-container">
    <canvas id="grafikStatus"></canvas>
</div>

<script>
    const labels = <?php echo json_encode($labels); ?>;
    const dataJumlah = <?php echo json_encode($jumlah); ?>;

    const ctx = document.getElementById('grafikStatus').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Pengajuan',
                data: dataJumlah,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(153, 102, 255, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'x', // Memastikan orientasi vertical bar (kategori di sumbu X, nilai di sumbu Y)
            plugins: {
                title: {
                    display: true,
                    text: [
                        'Rekapitulasi Pengajuan Bantuan',
                        'Berdasarkan Status Tahun '+<?=date('Y');?>
                    ],
                    font: {
                        size: 16
                    }
                },
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0 // Menampilkan bilangan bulat saja untuk jumlah data
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Pengajuan'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Status'
                    }
                }
            }
        }
    });
</script>