<?php
require_once('function.php');
include_once('templates/header.php');

// Proteksi role: hanya admin yang boleh mengakses Manajemen User
if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location.href='index.php';</script>";
    exit;
}

// Generate kode user otomatis (usr01, usr02, ...)
$resKode = mysqli_query($koneksi, "SELECT MAX(id_user) AS kodeTerbesar FROM users");
$dataKode = mysqli_fetch_assoc($resKode);
$kodeTerbesar = $dataKode['kodeTerbesar'] ?? 'usr00';
$urutan = (int) substr($kodeTerbesar, 3, 2);
$urutan++;
$kodeUser = "usr" . sprintf("%02s", $urutan);
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Data User</h1>

    <?php
    if (isset($_POST['simpan'])) {
        if (tambah_user($_POST) > 0) {
            echo '<div class="alert alert-success alert-auto-close" role="alert"><i class="fas fa-check-circle mr-2"></i>Data user berhasil disimpan!</div>';
            $urutan++;
            $kodeUser = "usr" . sprintf("%02s", $urutan);
        } else {
            echo '<div class="alert alert-danger alert-auto-close" role="alert"><i class="fas fa-exclamation-triangle mr-2"></i>Data user gagal disimpan!</div>';
        }
    } elseif (isset($_POST['ganti_password'])) {
        if (ganti_password($_POST) > 0) {
            echo '<div class="alert alert-success alert-auto-close" role="alert"><i class="fas fa-check-circle mr-2"></i>Password berhasil diubah!</div>';
        } else {
            echo '<div class="alert alert-danger alert-auto-close" role="alert"><i class="fas fa-exclamation-triangle mr-2"></i>Password gagal diubah!</div>';
        }
    }
    ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna</h6>
            <button type="button" class="btn btn-primary btn-icon-split btn-sm" data-toggle="modal" data-target="#tambahModal">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah User</span>
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>User Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $users = query("SELECT * FROM users ORDER BY id_user ASC");
                        foreach ($users as $user) :
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($user['username']); ?></td>
                                <td>
                                    <span class="badge badge-<?= ($user['user_role'] === 'admin') ? 'primary' : 'secondary'; ?>">
                                        <?= htmlspecialchars(ucfirst($user['user_role'])); ?>
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#gantiPassword" data-id="<?= htmlspecialchars($user['id_user']); ?>">
                                        <i class="fas fa-key"></i> Ganti Password
                                    </button>
                                    <a class="btn btn-success btn-sm" href="edit-user.php?id=<?= urlencode($user['id_user']); ?>">
                                        <i class="fas fa-edit"></i> Ubah
                                    </a>
                                    <a onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="btn btn-danger btn-sm" href="hapus-user.php?id=<?= urlencode($user['id_user']); ?>">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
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

<!-- Modal Tambah User -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-primary" id="tambahModalLabel">Tambah Data User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="">
                <div class="modal-body">
                    <input type="hidden" name="id_user" id="id_user" value="<?= htmlspecialchars($kodeUser); ?>">
                    <div class="form-group row">
                        <label for="username" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="password" class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="user_role" class="col-sm-4 col-form-label">User Role</label>
                        <div class="col-sm-8">
                            <select class="form-control" id="user_role" name="user_role" required>
                                <option value="admin">Administrator</option>
                                <option value="operator">Operator</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="gantiPassword" tabindex="-1" aria-labelledby="gantiPasswordLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-primary" id="gantiPasswordLabel">Ganti Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="">
                <div class="modal-body">
                    <input type="hidden" name="id_user" id="id_user_ganti">
                    <div class="form-group row">
                        <label for="password_baru" class="col-sm-4 col-form-label">Password Baru</label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" id="password_baru" name="password" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                    <button type="submit" name="ganti_password" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once('templates/footer.php'); ?>
