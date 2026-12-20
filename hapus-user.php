<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda tidak memiliki akses!'); window.location.href='index.php';</script>";
    exit;
}

require_once 'function.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (hapus_user($id) > 0) {
        echo "<script>alert('Data user berhasil dihapus!'); window.location.href='users.php';</script>";
    } else {
        echo "<script>alert('Data user gagal dihapus!'); window.location.href='users.php';</script>";
    }
} else {
    header('Location: users.php');
    exit;
}
?>
