<?php
session_start();
include "../../../../config/koneksi.php";

if ($_GET['act'] == "tambah") {
    $id_kriteria  = $_POST['id_kriteria'];
    $nama_sub = $_POST['nama_sub'];
    $bobot = $_POST['bobot'];

    // CHECK IF THE SUB-CRITERIA ALREADY EXISTS
    $check_query = mysqli_query($koneksi, "SELECT * FROM sub_kriteria WHERE id_kriteria = '$id_kriteria' AND nama_sub = '$nama_sub'");
    $check_result = mysqli_fetch_assoc($check_query);
    if ($check_result) {
        $_SESSION['gagal'] = "Sub-kriteria sudah ada!";
        header("location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    // PROCESS INSERT DATA TO DATABASE
    $sql = "INSERT INTO sub_kriteria(id_kriteria, nama_sub, bobot)
        VALUES('" . $id_kriteria . "','" . $nama_sub . "','" . $bobot . "')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data sub-kriteria berhasil ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data sub-kriteria gagal ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "edit") {
    $id_subkriteria = $_POST['id_subkriteria'];
    $id_kriteria = $_POST['id_kriteria'];
    $nama_sub = $_POST['nama_sub'];
    $bobot = $_POST['bobot'];

    // CHECK IF THE SUB-CRITERIA ALREADY EXISTS
    $check_query = mysqli_query($koneksi, "SELECT * FROM sub_kriteria WHERE id_kriteria = '$id_kriteria' AND nama_sub = '$nama_sub'");
    $check_result = mysqli_fetch_assoc($check_query);
    if ($check_result && $check_result['id_subkriteria'] != $id_subkriteria) {
        $_SESSION['gagal'] = "Sub-kriteria sudah ada!";
        header("location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    // PROCESS EDIT DATA IN DATABASE
    $sql = "UPDATE sub_kriteria SET
        nama_sub = '" . $nama_sub . "',
        bobot = '" . $bobot . "'
        WHERE id_subkriteria = '" . $id_subkriteria . "'";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data sub-kriteria berhasil diubah!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data sub-kriteria gagal diubah!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "hapus") {
    $id_subkriteria = $_GET['id'];

    // PROCESS DELETE DATA FROM DATABASE
    $sql = "DELETE FROM sub_kriteria WHERE id_subkriteria = '" . $id_subkriteria . "'";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data sub-kriteria berhasil dihapus!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data sub-kriteria gagal dihapus!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}
