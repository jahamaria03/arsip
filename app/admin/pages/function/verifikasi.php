<?php
session_start();
include "../../../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "UPDATE user SET verif='Iya' WHERE id_user='$id'");

    if ($result) {
        $_SESSION['berhasil'] = "Pendaftaran berhasil diverifikasi!";
    } else {
        $_SESSION['gagal'] = "Verifikasi Pendaftaran gagal!";
    }
} elseif (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $result = mysqli_query($koneksi, "DELETE FROM user WHERE id_user='$id'");

    if ($result) {
        $_SESSION['gagal'] = "Pendaftaran Ditolak!";
    } else {
        $_SESSION['berhasil'] = "Gagal menghapus anggota!";
    }
} else {
    $_SESSION['gagal'] = "Aksi tidak valid!";
}

// Kembali ke halaman sebelumnya
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
