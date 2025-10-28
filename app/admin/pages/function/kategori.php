<?php
session_start();
include "../../../../config/koneksi.php";

if ($_GET['aksi'] == "tambah") {
    $k_nama = $_POST['k_nama'];

    // PROCESS INSERT DATA TO DATABASE
    $sql = "INSERT INTO kategori(k_nama)
        VALUES('" .  $k_nama . "')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data kategori berhasil ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kategori gagal ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['aksi'] == "edit") {
    $id_k = $_POST['id_k'];
    $k_nama = $_POST['k_nama'];
    // PROCESS EDIT DATA
    $query = "UPDATE kategori SET k_nama = '$k_nama' ";
    $query .= "WHERE id_k = $id_k";

    $sql = mysqli_query($koneksi, $query);
    if ($sql) {
        $_SESSION['berhasil'] = "Data kategori berhasil diedit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kategori gagal diedit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['aksi'] == "hapus") {
    $id_k = $_GET['id'];

    $sql = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_k = '$id_k'");

    if ($sql) {
        $_SESSION['berhasil'] = "Data kategori berhasil dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kategori gagal dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
