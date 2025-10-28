<?php
session_start();
include "../../../../config/koneksi.php";

if ($_GET['act'] == "tambah") {
    $id_alternatif  = $_POST['id_alternatif'];
    $id_kriteria = $_POST['id_kriteria'];
    $nilai = $_POST['nilai'];

    // PROCESS INSERT DATA TO DATABASE
    foreach ($id_kriteria as $index => $id) {
        $id_kriteria_item = $id;
        $nilai_item = $nilai[$index];

        // GET bobot FROM sub_kriteria
        $query = mysqli_query($koneksi, "SELECT bobot FROM sub_kriteria WHERE id_kriteria = '$id_kriteria_item' AND nama_sub = '$nilai_item'");
        $row = mysqli_fetch_assoc($query);
        $bobot = $row['bobot'];

        $sql = "INSERT INTO penilaian(id_alternatif, id_kriteria, nilai)
            VALUES('" . $id_alternatif . "','" . $id_kriteria_item . "','" . $bobot . "')";
        $query = mysqli_query($koneksi, $sql);
    }

    if ($query) {
        $_SESSION['berhasil'] = "Data penilaian berhasil ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    } else {
        $_SESSION['gagal'] = "Data penilaian gagal ditambahkan!";
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
} elseif ($_GET['act'] == "edit") {
    $id_kriteria = $_POST['id_kriteria'];
    $nama_sub = $_POST['nilai']; // Mengambil nama sub-kriteria dari select

    // Inisialisasi variabel untuk pesan berhasil dan gagal
    $berhasil = true;

    for ($i = 0; $i < count($id_kriteria); $i++) {
        // GET THE nilai BASED ON THE SELECTED NAMA_SUB
        $query_sub_kriteria = mysqli_query($koneksi, "SELECT * FROM sub_kriteria WHERE id_kriteria = '$id_kriteria[$i]' AND nama_sub = '$nama_sub[$i]'");
        $row_sub_kriteria = mysqli_fetch_assoc($query_sub_kriteria);

        // Memeriksa apakah sub-kriteria ada
        if (!$row_sub_kriteria) {
            $_SESSION['gagal'] = "Sub-kriteria tidak valid!";
            $berhasil = false; // Mengubah status berhasil menjadi false
            break; // Menghentikan loop jika sub-kriteria tidak valid
        }

        $nilai = $row_sub_kriteria['bobot'];

        // PROCESS EDIT DATA IN DATABASE
        $sql = "UPDATE penilaian SET
            nilai = '$nilai'
            WHERE id_kriteria = '$id_kriteria[$i]' AND id_alternatif = '" . $_POST['id_alternatif'] . "'";
        $query = mysqli_query($koneksi, $sql);

        // Memeriksa keberhasilan query
        if (!$query) {
            $berhasil = false; // Mengubah status berhasil menjadi false
            break; // Menghentikan loop jika query gagal
        }
    }

    if ($berhasil) {
        $_SESSION['berhasil'] = "Data penilaian berhasil diubah!";
    } else {
        $_SESSION['gagal'] = "Data penilaian gagal diubah!";
    }

    // Mengarahkan kembali pengguna ke halaman sebelumnya
    header("location: " . $_SERVER['HTTP_REFERER']);
    exit(); // Memastikan tidak ada kode yang dieksekusi setelah pengalihan
} elseif ($_GET['act'] == "hapus" && isset($_GET['id'])) {
    $id_alternatif = $_GET['id'];

    // Lakukan proses penghapusan data berdasarkan id_alternatif
    $query = "DELETE FROM penilaian WHERE id_alternatif = '$id_alternatif'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $_SESSION['berhasil'] = "Data kriteria berhasil dihapus!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        $_SESSION['gagal'] = "Data kriteria gagal dihapus!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
