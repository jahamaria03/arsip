<?php
session_start();
include "../../../../config/koneksi.php";

if ($_GET['act'] == "tambah") {
    $keterangan = $_POST['keterangan'];
    $kode_kriteria = $_POST['kode_kriteria'];
    $bobot = $_POST['bobot'];
    $jenis = $_POST['jenis'];

    // PROCESS INSERT DATA TO DATABASE
    $sql = "INSERT INTO kriteria(keterangan,kode_kriteria,bobot,jenis)
        VALUES('" .  $keterangan . "','" .  $kode_kriteria . "','" .  $bobot . "','" .  $jenis . "')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data kriteria berhasil ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kriteria gagal ditambahkan !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "edit") {
    $id_kriteria = $_POST['id_kriteria'];
    $keterangan = $_POST['keterangan'];
    $kode_kriteria = $_POST['kode_kriteria'];
    $bobot = $_POST['bobot'];
    $jenis = $_POST['jenis'];

    // PROCESS EDIT DATA
    $query = "UPDATE kriteria SET keterangan = '$keterangan', kode_kriteria = '$kode_kriteria', bobot = '$bobot', jenis = '$jenis' ";
    $query .= "WHERE id_kriteria = $id_kriteria";

    $sql = mysqli_query($koneksi, $query);
    if ($sql) {
        $_SESSION['berhasil'] = "Data kriteria berhasil diedit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kriteria gagal diedit !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "hapus") {
    $id_kriteria = $_GET['id'];

    $sql = mysqli_query($koneksi, "DELETE FROM kriteria WHERE id_kriteria = '$id_kriteria'");

    if ($sql) {
        $_SESSION['berhasil'] = "Data kriteria berhasil dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data kriteria gagal dihapus !";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
