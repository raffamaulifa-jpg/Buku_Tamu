<?php
require_once('function.php');
include_once('templates/header.php');

$today       = date('Y-m-d');
$currentMonth = date('m');
$currentYear  = date('Y');

// Total seluruh tamu
$resTotalTamu = query("SELECT COUNT(*) AS total FROM buku_tamu");
$totalTamu    = $resTotalTamu[0]['total'] ?? 0;

// Total kunjungan hari ini
$resHariIni = query("SELECT COUNT(*) AS total FROM buku_tamu WHERE tanggal = '$today'");
$totalHariIni = $resHariIni[0]['total'] ?? 0;

// Total user
$resUser   = query("SELECT COUNT(*) AS total FROM users");
$totalUser = $resUser[0]['total'] ?? 0;

// Total kunjungan bulan ini
$resBulanIni   = query("SELECT COUNT(*) AS total FROM buku_tamu WHERE MONTH(tanggal) = '$currentMonth' AND YEAR(tanggal) = '$currentYear'");
$totalBulanIni = $resBulanIni[0]['total'] ?? 0;

// Data grafik statistik kunjungan per bulan di tahun ini
$monthlyCounts = array_fill(1, 12, 0);
$resChart = query("SELECT MONTH(tanggal) AS bulan, COUNT(*) AS jumlah FROM buku_tamu WHERE YEAR(tanggal) = '$currentYear' GROUP BY MONTH(tanggal)");
foreach ($resChart as $row) {
    $monthlyCounts[(int)$row['bulan']] = (int)$row['jumlah'];
}

// Tabel kunjungan terbaru (5 data terakhir)
$kunjunganTerbaru = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC LIMIT 5");
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <a href="buku-tamu.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-book-open fa-sm text-white-50 mr-1"></i> Kelola Buku Tamu
        </a>
    </div>

    <!-- Content Row: 4 Stat Cards -->
    <div class="row">

        <!-- Total Seluruh Tamu -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Seluruh Tamu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalTamu); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kunjungan Hari Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kunjungan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalHariIni); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kunjungan Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kunjungan Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalBulanIni); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total User -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total User</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalUser); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Content Row: Chart & Recent Visits -->
    <div class="row">

        <!-- Grafik Statistik Kunjungan -->
        <div class="col-xl-7 col-lg-7 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Kunjungan Tahun <?= htmlspecialchars($currentYear); ?></h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="kunjunganChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Kunjungan Terbaru -->
        <div class="col-xl-5 col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Kunjungan Terbaru</h6>
                    <a href="buku-tamu.php" class="small font-weight-bold">Lihat Semua &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Tamu</th>
                                    <th>Bertemu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($kunjunganTerbaru)) : ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada data kunjungan.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($kunjunganTerbaru as $tamu) : ?>
                                        <tr>
                                            <td><small><?= htmlspecialchars($tamu['tanggal']); ?></small></td>
                                            <td>
                                                <strong><?= htmlspecialchars($tamu['nama_tamu']); ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($tamu['kepentingan']); ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($tamu['bertemu']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
<!-- /.container-fluid -->

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
    var ctx = document.getElementById("kunjunganChart");
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
            datasets: [{
                label: "Jumlah Tamu",
                backgroundColor: "#4e73df",
                hoverBackgroundColor: "#2e59d9",
                borderColor: "#4e73df",
                data: <?= json_encode(array_values($monthlyCounts)); ?>
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        precision: 0
                    }
                }]
            },
            legend: {
                display: false
            }
        }
    });
</script>

<?php include_once('templates/footer.php'); ?>
