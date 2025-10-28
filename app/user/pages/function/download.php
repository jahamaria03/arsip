<?php
session_start();
include "../../../../config/koneksi.php";

$id = intval($_GET['id']);
$id_user = $_SESSION['id_user']; // Ambil dari sesi

$query = mysqli_query($koneksi, "SELECT * FROM arsip WHERE id_arsip = $id");

if ($data = mysqli_fetch_assoc($query)) {
    $file = "../../../../uploads/" . $data['files'];

    // Simpan ke riwayat dengan id_user
    $insert = mysqli_query($koneksi, "
        INSERT INTO riwayat_download (id_arsip, id_user, waktu_download)
        VALUES ($id, $id_user, NOW())
    ");

    if (!$insert) {
        die("Gagal insert: " . mysqli_error($koneksi));
    }

    // Proses download
    if (file_exists($file)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    } else {
        echo "File tidak ditemukan!";
    }
}
