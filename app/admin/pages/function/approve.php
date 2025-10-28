<?php
session_start();
include "../config/koneksi.php";
if ($_GET['aksi'] == "approve" && isset($_GET['id'])) {
    $id = $_GET['id'];
    // Update status menjadi 'approved' jika admin menyetujui
    $sql = "UPDATE user SET status = 'approved' WHERE id = '$id'";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Anggota berhasil disetujui!";
    } else {
        $_SESSION['gagal'] = "Gagal menyetujui anggota!";
    }
    header("location: " . $_SERVER['HTTP_REFERER']);
}
