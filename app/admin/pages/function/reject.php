<?php
session_start();
include "../config/koneksi.php";
if ($_GET['aksi'] == "reject" && isset($_GET['id'])) {
    $id = $_GET['id'];
    // Update status menjadi 'rejected' jika admin menolak
    $sql = "UPDATE user SET status = 'rejected' WHERE id = '$id'";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Anggota berhasil ditolak!";
    } else {
        $_SESSION['gagal'] = "Gagal menolak anggota!";
    }
    header("location: " . $_SERVER['HTTP_REFERER']);
}
