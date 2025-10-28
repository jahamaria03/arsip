<?php
session_start();
include "../config/koneksi.php";

if ($_GET['aksi'] == "tambah") {
    $username = addslashes(strtolower($_POST['username']));
    $ndn = $_POST['ndn'];
    $email = $_POST['email'];
    $keterangan = $_POST['keterangan'];
    $password = $_POST['password'];
    $verif = "Tidak"; // Belum disetujui
    $role = "Anggota";
    $join_date = date('Y-m-d');

    // Cek apakah username/email sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['gagal'] = "Username atau Email sudah terdaftar!";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO user(username, ndn, email, keterangan, password, verif, role, join_date)
        VALUES('$username', '$ndn', '$email', '$keterangan', '$password', '$verif', '$role', '$join_date')");

        if ($query) {
            $_SESSION['berhasil'] = "Pendaftaran berhasil, menunggu persetujuan admin!";
        } else {
            $_SESSION['gagal'] = "Pendaftaran gagal, silakan coba lagi!";
        }
    }
    header("location: " . $_SERVER['HTTP_REFERER']);
}
