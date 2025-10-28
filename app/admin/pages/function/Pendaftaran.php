<?php
if ($_GET['aksi'] == 'tambah') {
    include "../../config/koneksi.php";

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Gunakan hashing untuk keamanan
    $role = $_POST['role']; // admin atau anggota
    $status = ($role === 'admin') ? 'approved' : 'pending'; // Admin langsung disetujui

    $query = "INSERT INTO user (nama, email, password, role, status) VALUES ('$nama', '$email', '$password', '$role', '$status')";
    if (mysqli_query($koneksi, $query)) {
        echo "Pendaftaran berhasil";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
