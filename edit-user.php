<?php
require_once('function.php');
include_once('templates/header.php');

// Proteksi role: hanya admin yang boleh mengakses Manajemen User
if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location.href='index.php';</script>";
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID User tidak ditemukan!'); window.location.href='users.php';</script>";
    exit;
}

$id_user = $_GET['id'];

$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "s", $id_user);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Data user tidak ditemukan!'); window.location.href='users.php';</script>";
    exit;
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data User</h1>

    <?php
    if (isset($_POST['simpan'])) {
        $hasil = ubah_user($_POST);
        if ($hasil > 0) {
            echo '<div class="alert alert-success alert-auto-close" role="alert"><i class="fas fa-check-circle mr-2"></i>Data user berhasil diubah!</div>';
            $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "s", $id_user);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $data = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);
        } elseif ($hasil === 0) {
            echo '<div class="alert alert-info alert-auto-close" role="alert">Tidak ada perubahan data.</div>';
        } else {
            echo '<div class="alert alert-danger alert-auto-close" role="alert"><i class="fas fa-exclamation-triangle mr-2"></i>Data user gagal diubah!</div>';
        }
    }
    ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Data User</h6>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="id_user" id="id_user" value="<?= htmlspecialchars($id_user); ?>">
                <div class="form-group row">
                    <label for="username" class="col-sm-3 col-form-label">Username</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($data['username']); ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="user_role" name="user_role" required>
                            <option value="admin" <?= ($data['user_role'] === 'admin') ? 'selected' : ''; ?>>Administrator</option>
                            <option value="operator" <?= ($data['user_role'] === 'operator') ? 'selected' : ''; ?>>Operator</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-8 d-flex justify-content-end">
                        <a class="btn btn-danger btn-icon-split mr-2" href="users.php">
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
