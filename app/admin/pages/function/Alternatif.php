<?php
session_start();
include "../../../../config/koneksi.php";
if ($_GET['act'] == "tambah") {
    // Ambil nilai dari form
    $kode_alternatif = $_POST['kode_alternatif']; // Sesuaikan dengan nama field pada form
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $tl = $_POST['tl'];
    $alamat = $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];

    // Query untuk menambahkan data ke dalam database
    $sql = "INSERT INTO alternatif (kode_alternatif, nama, jk, tl, alamat, pekerjaan) VALUES ('$kode_alternatif', '$nama', '$jk', '$tl', '$alamat', '$pekerjaan')";

    // Eksekusi query
    $query = mysqli_query($koneksi, $sql);

    // Periksa apakah query berhasil dieksekusi
    if ($query) {
        // Jika berhasil, set pesan berhasil dan arahkan kembali ke halaman sebelumnya
        $_SESSION['berhasil'] = "Data arsip berhasil ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // Jika gagal, set pesan gagal dan arahkan kembali ke halaman sebelumnya
        $_SESSION['gagal'] = "Data arsip gagal ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "edit") {
    // Ambil nilai dari form
    $id_alternatif = $_POST['id_alternatif'];
    $kode_alternatif = $_POST['kode_alternatif'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $tl = $_POST['tl'];
    $alamat = $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];

    // Query untuk mengupdate data ke dalam database
    $sql = "UPDATE alternatif SET kode_alternatif='$kode_alternatif', nama='$nama', jk='$jk', tl='$tl', alamat='$alamat', pekerjaan='$pekerjaan' WHERE id_alternatif='$id_alternatif'";

    // Eksekusi query
    $query = mysqli_query($koneksi, $sql);

    // Periksa apakah query berhasil dieksekusi
    if ($query) {
        // Jika berhasil, set pesan berhasil dan arahkan kembali ke halaman sebelumnya
        $_SESSION['berhasil'] = "Data alternatif berhasil diubah!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // Jika gagal, set pesan gagal dan arahkan kembali ke halaman sebelumnya
        $_SESSION['gagal'] = "Data alternatif gagal diubah!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "hapus") {
    $id_alternatif = $_GET['id'];

    $sql = mysqli_query($koneksi, "DELETE FROM alternatif WHERE id_alternatif = '$id_alternatif'");

    if ($sql) {
        $_SESSION['berhasil'] = "Data alternatif berhasil di hapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data alternatif gagal di hapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
