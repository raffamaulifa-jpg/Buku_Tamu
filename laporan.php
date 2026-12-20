<?php
require_once('function.php');
include_once('templates/header.php');

$p_awal  = $_POST['p_awal'] ?? '';
$p_akhir = $_POST['p_akhir'] ?? '';
$bulan   = $_POST['bulan'] ?? '';
$tahun   = $_POST['tahun'] ?? '';

$exportParams = [];
$buku_tamu = [];

if (isset($_POST['tampilkan_tanggal']) && $p_awal !== '' && $p_akhir !== '') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "ss", $p_awal, $p_akhir);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $buku_tamu[] = $row;
    }
    mysqli_stmt_close($stmt);
    $exportParams = ['mode' => 'tanggal', 'p_awal' => $p_awal, 'p_akhir' => $p_akhir];
} elseif (isset($_POST['tampilkan_bulan']) && $bulan !== '' && $tahun !== '') {
    $b = (int)$bulan;
    $t = (int)$tahun;
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "ii", $b, $t);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $buku_tamu[] = $row;
    }
    mysqli_stmt_close($stmt);
    $exportParams = ['mode' => 'bulan', 'bulan' => $b, 'tahun' => $t];
} elseif (isset($_POST['tampilkan_tahun']) && $tahun !== '') {
    $t = (int)$tahun;
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE YEAR(tanggal) = ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "i", $t);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $buku_tamu[] = $row;
    }
    mysqli_stmt_close($stmt);
    $exportParams = ['mode' => 'tahun', 'tahun' => $t];
} else {
    $buku_tamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC");
}

$exportLink = 'export-laporan.php' . (!empty($exportParams) ? '?' . http_build_query($exportParams) : '');
$jumlahKunjungan = count($buku_tamu);
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Tamu</h1>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-secondary btn-sm shadow-sm mr-1">
                <i class="fas fa-print fa-sm text-white-50 mr-1"></i> Cetak Laporan
            </button>
            <a href="<?= htmlspecialchars($exportLink); ?>" target="_blank" class="btn btn-success btn-sm shadow-sm">
                <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Filter Cards -->
    <div class="row no-print">
        <!-- Filter Periode Tanggal -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">Filter Berdasarkan Tanggal</div>
                    <form method="post" action="" class="form-inline">
                        <input type="date" class="form-control form-control-sm mr-2 mb-2" name="p_awal" value="<?= htmlspecialchars($p_awal); ?>" required>
                        <span class="mr-2 mb-2">s.d</span>
                        <input type="date" class="form-control form-control-sm mr-2 mb-2" name="p_akhir" value="<?= htmlspecialchars($p_akhir); ?>" required>
                        <button type="submit" name="tampilkan_tanggal" class="btn btn-primary btn-sm mb-2">Tampilkan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Filter Bulan & Tahun -->
        <div class="col-lg-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-2">Filter Berdasarkan Bulan / Tahun</div>
                    <form method="post" action="" class="form-inline">
                        <select name="bulan" class="form-control form-control-sm mr-2 mb-2">
                            <option value="">-- Pilih Bulan --</option>
                            <?php
                            $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            foreach ($namaBulan as $num => $nama) :
                            ?>
                                <option value="<?= $num; ?>" <?= ((int)$bulan === $num) ? 'selected' : ''; ?>><?= $nama; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="tahun" class="form-control form-control-sm mr-2 mb-2" style="width: 90px;" placeholder="Tahun" value="<?= htmlspecialchars($tahun ?: date('Y')); ?>" min="2000" max="2099" required>
                        <button type="submit" name="tampilkan_bulan" class="btn btn-info btn-sm mr-1 mb-2">Per Bulan</button>
                        <button type="submit" name="tampilkan_tahun" class="btn btn-outline-info btn-sm mr-1 mb-2">Per Tahun</button>
                        <a href="laporan.php" class="btn btn-outline-secondary btn-sm mb-2">Reset</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Histori Tamu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Histori Tamu</h6>
            <span class="badge badge-primary px-3 py-2">Jumlah Kunjungan: <?= $jumlahKunjungan; ?></span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. Telp/HP</th>
                            <th>Bertemu Dengan</th>
                            <th>Kepentingan</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($buku_tamu as $tamu) :
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($tamu['tanggal']); ?></td>
                                <td><?= htmlspecialchars($tamu['nama_tamu']); ?></td>
                                <td><?= htmlspecialchars($tamu['alamat']); ?></td>
                                <td><?= htmlspecialchars($tamu['no_hp']); ?></td>
                                <td><?= htmlspecialchars($tamu['bertemu']); ?></td>
                                <td><?= htmlspecialchars($tamu['kepentingan']); ?></td>
                                <td class="text-nowrap no-print">
                                    <a class="btn btn-success btn-sm" href="edit-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Ubah</a>
                                    <a onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm" href="hapus-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php include_once('templates/footer.php'); ?>
