<?php
require_once('function.php');
include_once('templates/header.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Tamu tidak ditemukan!'); window.location.href='buku-tamu.php';</script>";
    exit;
}

$id_tamu = $_GET['id'];

// Ambil data tamu menggunakan prepared statement
$stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE id_tamu = ?");
mysqli_stmt_bind_param($stmt, "s", $id_tamu);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Data tamu tidak ditemukan!'); window.location.href='buku-tamu.php';</script>";
    exit;
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <?php
    if (isset($_POST['simpan'])) {
        $hasil = ubah_tamu($_POST);
        if ($hasil > 0) {
            echo '<div class="alert alert-success alert-auto-close" role="alert"><i class="fas fa-check-circle mr-2"></i>Data berhasil diubah!</div>';
            // Refresh data setelah update
            $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku_tamu WHERE id_tamu = ?");
            mysqli_stmt_bind_param($stmt, "s", $id_tamu);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $data = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);
        } elseif ($hasil === 0) {
            echo '<div class="alert alert-info alert-auto-close" role="alert">Tidak ada perubahan data.</div>';
        } else {
            echo '<div class="alert alert-danger alert-auto-close" role="alert"><i class="fas fa-exclamation-triangle mr-2"></i>Data gagal diubah!</div>';
        }
    }
    ?>

    <!-- Konten Edit Data Tamu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Data Tamu</h6>
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="id_tamu" id="id_tamu" value="<?= htmlspecialchars($id_tamu); ?>">
                <input type="hidden" name="gambarLama" id="gambarLama" value="<?= htmlspecialchars($data['gambar'] ?? ''); ?>">

                <div class="form-group row">
                    <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" value="<?= htmlspecialchars($data['nama_tamu']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                    <div class="col-sm-8">
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="13" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="bertemu" name="bertemu" value="<?= htmlspecialchars($data['bertemu']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="kepentingan" name="kepentingan" value="<?= htmlspecialchars($data['kepentingan']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="gambar" class="col-sm-3 col-form-label">Gambar Foto</label>
                    <div class="col-sm-8">
                        <?php if (!empty($data['gambar']) && file_exists(__DIR__ . '/assets/upload_gambar/' . $data['gambar'])) : ?>
                            <div class="mb-2">
                                <img src="assets/upload_gambar/<?= htmlspecialchars($data['gambar']); ?>" alt="Foto Tamu" class="img-thumbnail" width="150">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control-file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-8 d-flex justify-content-end">
                        <a class="btn btn-danger btn-icon-split mr-2" href="buku-tamu.php">
                            <span class="icon text-white-50">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                            <span class="text">Kembali</span>
                        </a>
                        <button type="submit" name="simpan" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php include_once('templates/footer.php'); ?>
