<?php
require_once('koneksi.php');

/**
 * Menjalankan query SELECT dan mengembalikan hasil sebagai array asosiatif.
 */
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Upload gambar tamu ke folder assets/upload_gambar/.
 * Mengembalikan nama file baru jika berhasil, '' jika tidak ada file, atau false jika gagal validasi.
 */
function uploadGambar() {
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        return '';
    }

    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    if ($error !== 0) {
        echo "<script>alert('Terjadi kesalahan saat mengunggah gambar!');</script>";
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar      = explode('.', $namaFile);
    $ekstensiGambar      = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('File yang diunggah harus berupa gambar (jpg, jpeg, png)!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar! Maksimal 2MB.');</script>";
        return false;
    }

    $targetDir = __DIR__ . '/assets/upload_gambar/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $namaFileBaru = uniqid('tamu_') . '.' . $ekstensiGambar;
    if (!move_uploaded_file($tmpName, $targetDir . $namaFileBaru)) {
        echo "<script>alert('Gagal memindahkan file gambar!');</script>";
        return false;
    }

    return $namaFileBaru;
}

/**
 * Menambahkan data tamu baru menggunakan prepared statement.
 */
function tambah_tamu($data) {
    global $koneksi;

    $kode        = trim($data["id_tamu"] ?? '');
    $tanggal     = date("Y-m-d");
    $nama_tamu   = trim($data["nama_tamu"] ?? '');
    $alamat      = trim($data["alamat"] ?? '');
    $no_hp       = trim($data["no_hp"] ?? '');
    $bertemu     = trim($data["bertemu"] ?? '');
    $kepentingan = trim($data["kepentingan"] ?? '');

    if ($kode === '' || $nama_tamu === '' || $alamat === '' || $no_hp === '' || $bertemu === '' || $kepentingan === '') {
        return 0;
    }

    $gambar = uploadGambar();
    if ($gambar === false) {
        return -1;
    }

    $stmt = mysqli_prepare($koneksi, "INSERT INTO buku_tamu (id_tamu, tanggal, nama_tamu, alamat, no_hp, bertemu, kepentingan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $kode, $tanggal, $nama_tamu, $alamat, $no_hp, $bertemu, $kepentingan, $gambar);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Mengubah data tamu menggunakan prepared statement.
 */
function ubah_tamu($data) {
    global $koneksi;

    $id          = trim($data["id_tamu"] ?? '');
    $nama_tamu   = trim($data["nama_tamu"] ?? '');
    $alamat      = trim($data["alamat"] ?? '');
    $no_hp       = trim($data["no_hp"] ?? '');
    $bertemu     = trim($data["bertemu"] ?? '');
    $kepentingan = trim($data["kepentingan"] ?? '');
    $gambarLama  = trim($data["gambarLama"] ?? '');

    if ($id === '' || $nama_tamu === '' || $alamat === '' || $no_hp === '' || $bertemu === '' || $kepentingan === '') {
        return 0;
    }

    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if ($gambar === false) {
            return -1;
        }
        if ($gambarLama !== '' && file_exists(__DIR__ . '/assets/upload_gambar/' . $gambarLama)) {
            @unlink(__DIR__ . '/assets/upload_gambar/' . $gambarLama);
        }
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE buku_tamu SET nama_tamu = ?, alamat = ?, no_hp = ?, bertemu = ?, kepentingan = ?, gambar = ? WHERE id_tamu = ?");
    mysqli_stmt_bind_param($stmt, "sssssss", $nama_tamu, $alamat, $no_hp, $bertemu, $kepentingan, $gambar, $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Menghapus data tamu berdasarkan id_tamu menggunakan prepared statement.
 */
function hapus_tamu($id) {
    global $koneksi;

    $stmtSelect = mysqli_prepare($koneksi, "SELECT gambar FROM buku_tamu WHERE id_tamu = ?");
    mysqli_stmt_bind_param($stmtSelect, "s", $id);
    mysqli_stmt_execute($stmtSelect);
    $res = mysqli_stmt_get_result($stmtSelect);
    if ($row = mysqli_fetch_assoc($res)) {
        if (!empty($row['gambar']) && file_exists(__DIR__ . '/assets/upload_gambar/' . $row['gambar'])) {
            @unlink(__DIR__ . '/assets/upload_gambar/' . $row['gambar']);
        }
    }
    mysqli_stmt_close($stmtSelect);

    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku_tamu WHERE id_tamu = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Menambahkan user baru menggunakan prepared statement dan password_hash().
 */
function tambah_user($data) {
    global $koneksi;

    $kode      = trim($data["id_user"] ?? '');
    $username  = trim($data["username"] ?? '');
    $password  = $data["password"] ?? '';
    $user_role = trim($data["user_role"] ?? 'operator');

    if ($kode === '' || $username === '' || $password === '' || !in_array($user_role, ['admin', 'operator'])) {
        return 0;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (id_user, username, password, user_role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $kode, $username, $password_hash, $user_role);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Mengubah username dan role user menggunakan prepared statement.
 */
function ubah_user($data) {
    global $koneksi;

    $kode      = trim($data["id_user"] ?? '');
    $username  = trim($data["username"] ?? '');
    $user_role = trim($data["user_role"] ?? 'operator');

    if ($kode === '' || $username === '' || !in_array($user_role, ['admin', 'operator'])) {
        return 0;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE users SET username = ?, user_role = ? WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "sss", $username, $user_role, $kode);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Menghapus user berdasarkan id_user menggunakan prepared statement.
 */
function hapus_user($id) {
    global $koneksi;

    $stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}

/**
 * Mengganti password user menggunakan prepared statement dan password_hash().
 */
function ganti_password($data) {
    global $koneksi;

    $kode     = trim($data["id_user"] ?? '');
    $password = $data["password"] ?? '';

    if ($kode === '' || $password === '') {
        return 0;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "ss", $password_hash, $kode);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected;
}
?>
