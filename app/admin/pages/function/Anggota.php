<?php
session_start();
include "../../../../config/koneksi.php";

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == "tambah") {
        $username = addslashes(strtolower($_POST['username']));
        $ndn = $_POST['ndn'];
        $email = $_POST['email'];
        $keterangan = $_POST['keterangan'];
        $password = $_POST['password'];
        $verif = "Tidak";
        $role = "Anggota";
        $join_date = date('d-m-Y');

        $sql = "INSERT INTO user(username, ndn, email, keterangan, password, verif, role, join_date)
                VALUES('$username', '$ndn', '$email', '$keterangan', '$password', '$verif', '$role', '$join_date')";
        $result = mysqli_query($koneksi, $sql);

        if ($result) {
            $_SESSION['berhasil'] = "Anggota berhasil ditambahkan !";
        } else {
            $_SESSION['gagal'] = "Anggota gagal ditambahkan !";
        }
    } elseif ($aksi == "edit") {
        $id_user = $_POST['idUser'];
        $username = htmlspecialchars(strtolower($_POST['uSername']));
        $ndn = $_POST['ndn'];
        $email = $_POST['email'];
        $keterangan = $_POST['keterangan'];
        $password = htmlspecialchars(trim($_POST['pAssword']));

        $query = "UPDATE user SET username = '$username', ndn = '$ndn', email = '$email',keterangan = '$keterangan', password = '$password' WHERE id_user = '$id_user'";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            $_SESSION['berhasil'] = "Data anggota berhasil dirubah !";
        } else {
            $_SESSION['gagal'] = "Data anggota gagal dirubah !";
        }
    } elseif ($aksi == "hapus") {
        $id_user = $_GET['id'];

        $result = mysqli_query($koneksi, "DELETE FROM user WHERE id_user = $id_user");

        if ($result) {
            $_SESSION['berhasil'] = "Anggota berhasil dihapus !";
        } else {
            $_SESSION['gagal'] = "Anggota gagal dihapus !";
        }
    }

    header("location: " . $_SERVER['HTTP_REFERER']);
} else {
    $_SESSION['gagal'] = "Aksi tidak ditemukan!";
    header("location: " . $_SERVER['HTTP_REFERER']);
}
