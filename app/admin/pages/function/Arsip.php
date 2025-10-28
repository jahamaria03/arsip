<?php
session_start();
include "../../../../config/koneksi.php";

// -------------------- TAMBAH --------------------
if ($_GET['act'] == "tambah") {
    $ns = $_POST['ns'];
    $kateg = $_POST['id_k']; // perbaikan: ambil dari name="id_k"
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun']);

    if (isset($_FILES['files']) && $_FILES['files']['error'] === 0) {
        $file_tmp  = $_FILES['files']['tmp_name'];
        $file_name = basename($_FILES['files']['name']);

        // Lokasi penyimpanan file
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/Arsip/uploads/";
        $target_path = $upload_dir . $file_name;

        // Path untuk database
        $file_url = $file_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($file_tmp, $target_path)) {
            // Perbaikan query: tambahkan kolom 'kateg'
            $sql = "INSERT INTO arsip (ns, judul, tahun, kateg, files) 
                    VALUES ('$ns', '$judul', '$tahun', '$kateg', '$file_url')";
            $query = mysqli_query($koneksi, $sql);

            if ($query) {
                $_SESSION['berhasil'] = "Data arsip berhasil ditambahkan!";
            } else {
                $_SESSION['gagal'] = "Gagal menyimpan ke database!";
            }
        } else {
            $_SESSION['gagal'] = "File gagal dipindahkan!";
        }
    } else {
        $_SESSION['gagal'] = "File tidak ditemukan atau error saat upload!";
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// -------------------- EDIT --------------------
if ($_GET['act'] == "edit") {
    $id_arsip = $_POST['id_arsip'];
    $ns = $_POST['ns'];
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun']);
    $kateg = $_POST['id_k'];

    if (isset($_FILES['files']) && $_FILES['files']['error'] == 0) {
        $file_tmp = $_FILES['files']['tmp_name'];
        $file_name = basename($_FILES['files']['name']);

        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/Arsip/uploads/";
        $target_path = $upload_dir . $file_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($file_tmp, $target_path)) {
            $sql = "UPDATE arsip SET ns='$ns', judul='$judul', tahun='$tahun', kateg='$kateg', files='$file_name' 
                    WHERE id_arsip='$id_arsip'";
        } else {
            $_SESSION['gagal'] = "Gagal upload file baru!";
            header("location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }
    } else {
        // Tanpa update file
        $sql = "UPDATE arsip SET ns='$ns', judul='$judul', tahun='$tahun', kateg='$kateg' 
                WHERE id_arsip='$id_arsip'";
    }

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        $_SESSION['berhasil'] = "Data arsip berhasil diperbarui!";
    } else {
        $_SESSION['gagal'] = "Data arsip gagal diperbarui!";
    }

    header("location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
// -------------------- HAPUS --------------------
if ($_GET['act'] == "hapus") {
    $id_arsip = $_GET['id'];

    // Ambil nama file terlebih dahulu agar bisa dihapus dari folder
    $getFile = mysqli_query($koneksi, "SELECT files FROM arsip WHERE id_arsip = '$id_arsip'");
    $data = mysqli_fetch_assoc($getFile);
    $file_name = $data['files'];

    // Path file
    $file_path = $_SERVER['DOCUMENT_ROOT'] . "/Arsip/uploads/" . $file_name;

    // Hapus file dari folder jika ada
    if (file_exists($file_path)) {
        unlink($file_path); // hapus file
    }

    // Hapus data dari database
    $hapus = mysqli_query($koneksi, "DELETE FROM arsip WHERE id_arsip = '$id_arsip'");

    if ($hapus) {
        $_SESSION['berhasil'] = "Data arsip berhasil dihapus!";
    } else {
        $_SESSION['gagal'] = "Gagal menghapus data arsip!";
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
