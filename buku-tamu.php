<?php
require_once('function.php');
include_once('templates/header.php');

// Generate kode tamu otomatis (zt001, zt002, ...)
$resKode = mysqli_query($koneksi, "SELECT MAX(id_tamu) AS kodeTerbesar FROM buku_tamu");
$dataKode = mysqli_fetch_assoc($resKode);
$kodeTerbesar = $dataKode['kodeTerbesar'] ?? 'zt000';
$urutan = (int) substr($kodeTerbesar, 2, 3);
$urutan++;
$kodeTamu = "zt" . sprintf("%03s", $urutan);
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

    <?php
    if (isset($_POST['simpan'])) {
        $hasil = tambah_tamu($_POST);
        if ($hasil > 0) {
            echo '<div class="alert alert-success alert-auto-close" role="alert"><i class="fas fa-check-circle mr-2"></i>Data tamu berhasil disimpan!</div>';
            // Refresh kode tamu setelah insert berhasil
            $urutan++;
            $kodeTamu = "zt" . sprintf("%03s", $urutan);
        } elseif ($hasil === 0) {
            echo '<div class="alert alert-danger alert-auto-close" role="alert"><i class="fas fa-exclamation-triangle mr-2"></i>Data gagal disimpan! Pastikan semua kolom wajib diisi.</div>';
        }
    }
    ?>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tamu</h6>
            <button type="button" class="btn btn-primary btn-icon-split btn-sm" data-toggle="modal" data-target="#tambahModal">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah Data Tamu</span>
            </button>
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
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $buku_tamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC");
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
                                <td class="text-center">
                                    <?php if (!empty($tamu['gambar']) && file_exists(__DIR__ . '/assets/upload_gambar/' . $tamu['gambar'])) : ?>
                                        <img src="assets/upload_gambar/<?= htmlspecialchars($tamu['gambar']); ?>" alt="Foto Tamu" width="50" class="img-thumbnail">
                                    <?php else : ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <a class="btn btn-success btn-sm" href="edit-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">
                                        <i class="fas fa-edit"></i> Ubah
                                    </a>
                                    <a onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm" href="hapus-tamu.php?id=<?= urlencode($tamu['id_tamu']); ?>">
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

<!-- Modal Tambah Data Tamu -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-primary" id="tambahModalLabel">Tambah Data Tamu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id_tamu" id="id_tamu" value="<?= htmlspecialchars($kodeTamu); ?>">
                    <div class="form-group row">
                        <label for="nama_tamu" class="col-sm-4 col-form-label">Nama Tamu</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="no_hp" class="col-sm-4 col-form-label">No. Telepon</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="13" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="bertemu" class="col-sm-4 col-form-label">Bertemu dg.</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="bertemu" name="bertemu" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="kepentingan" class="col-sm-4 col-form-label">Kepentingan</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="kepentingan" name="kepentingan" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="gambar" class="col-sm-4 col-form-label">Unggah Foto</label>
                        <div class="col-sm-8">
                            <input type="file" class="form-control-file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">
                            <small class="form-text text-muted">Opsional. Format: jpg, jpeg, png (maks. 2MB).</small>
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

<?php include_once('templates/footer.php'); ?>
