<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

require_once('koneksi.php');

$mode = $_GET['mode'] ?? '';
$rows = [];

if ($mode === 'tanggal' && !empty($_GET['p_awal']) && !empty($_GET['p_akhir'])) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "ss", $_GET['p_awal'], $_GET['p_akhir']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    mysqli_stmt_close($stmt);
} elseif ($mode === 'bulan' && !empty($_GET['bulan']) && !empty($_GET['tahun'])) {
    $b = (int)$_GET['bulan'];
    $t = (int)$_GET['tahun'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "ii", $b, $t);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    mysqli_stmt_close($stmt);
} elseif ($mode === 'tahun' && !empty($_GET['tahun'])) {
    $t = (int)$_GET['tahun'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE YEAR(tanggal) = ? ORDER BY tanggal DESC, id_tamu DESC");
    mysqli_stmt_bind_param($stmt, "i", $t);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    mysqli_stmt_close($stmt);
} else {
    $res = mysqli_query($koneksi, "SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC");
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
}

// Jika PhpSpreadsheet tersedia via Composer, gunakan format .xlsx
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'TANGGAL');
    $sheet->setCellValue('C1', 'NAMA TAMU');
    $sheet->setCellValue('D1', 'ALAMAT');
    $sheet->setCellValue('E1', 'NO TELEPON/HP');
    $sheet->setCellValue('F1', 'BERTEMU DENGAN');
    $sheet->setCellValue('G1', 'KEPENTINGAN');

    $i = 2;
    $no = 1;
    foreach ($rows as $d) {
        $sheet->setCellValue('A' . $i, $no++);
        $sheet->setCellValue('B' . $i, $d['tanggal']);
        $sheet->setCellValue('C' . $i, $d['nama_tamu']);
        $sheet->setCellValue('D' . $i, $d['alamat']);
        $sheet->setCellValue('E' . $i, $d['no_hp']);
        $sheet->setCellValue('F' . $i, $d['bertemu']);
        $sheet->setCellValue('G' . $i, $d['kepentingan']);
        $i++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Laporan_Buku_Tamu.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// Fallback tanpa Composer: export langsung sebagai file Excel (.xls)
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="Laporan_Buku_Tamu.xls"');
header('Pragma: no-cache');
header('Expires: 0');
?>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>TANGGAL</th>
            <th>NAMA TAMU</th>
            <th>ALAMAT</th>
            <th>NO TELEPON/HP</th>
            <th>BERTEMU DENGAN</th>
            <th>KEPENTINGAN</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($rows as $d) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($d['tanggal']); ?></td>
            <td><?= htmlspecialchars($d['nama_tamu']); ?></td>
            <td><?= htmlspecialchars($d['alamat']); ?></td>
            <td><?= htmlspecialchars($d['no_hp']); ?></td>
            <td><?= htmlspecialchars($d['bertemu']); ?></td>
            <td><?= htmlspecialchars($d['kepentingan']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
