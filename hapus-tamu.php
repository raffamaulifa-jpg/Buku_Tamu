<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'function.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (hapus_tamu($id) > 0) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='buku-tamu.php';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus!'); window.location.href='buku-tamu.php';</script>";
    }
} else {
    header('Location: buku-tamu.php');
    exit;
}
?>
