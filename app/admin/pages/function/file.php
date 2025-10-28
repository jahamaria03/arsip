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
    // Memperoleh data yang akan diedit
    $id_alternatif = $_POST['id_alternatif'];
    $id_kriteria = $_POST['id_kriteria'];
    $nilai = $_POST['nilai'];
    $id_penilaian = $_POST['id_penilaian'];

    // Memperbarui data penilaian yang diubah
    for ($i = 0; $i < count($id_kriteria); $i++) {
        $id_kriteria_value = $id_kriteria[$i];
        $nilai_value = $nilai[$i];
        $id_penilaian_value = $id_penilaian[$i];

        // Query untuk memperbarui data penilaian
        if ($id_penilaian_value) {
            // Jika ID penilaian ada, update nilai
            $result = mysqli_query($koneksi, "UPDATE penilaian SET nilai = '$nilai_value' WHERE id_penilaian = '$id_penilaian_value'");
        } else {
            // Jika ID penilaian tidak ada, tambahkan data penilaian baru
            $result = mysqli_query($koneksi, "INSERT INTO penilaian (id_alternatif, id_kriteria, nilai) VALUES ('$id_alternatif', '$id_kriteria_value', '$nilai_value')");
        }
    }

    // Periksa apakah perintah UPDATE berhasil atau tidak
    if ($result) {
        $_SESSION['berhasil'] = "Data penilaian berhasil diperbarui!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        $_SESSION['gagal'] = "Data penilaian gagal diperbarui!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
} elseif ($_GET['act'] == "hapus" && isset($_GET['id'])) {
    $id_penilaian = $_GET['id'];

    // Lakukan proses penghapusan data berdasarkan id_penilaian
    $query = "DELETE FROM penilaian WHERE id_penilaian = '$id_penilaian'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        $_SESSION['berhasil'] = "Data penilaian berhasil dihapus!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        $_SESSION['gagal'] = "Data penilaian gagal dihapus!";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
