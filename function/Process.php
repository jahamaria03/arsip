<?php
session_start();
include "../config/koneksi.php";

if ($_GET['aksi'] == "masuk") {

    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username' AND password = '$password'");
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $row = mysqli_fetch_assoc($data);

        // Set session umum
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['password'] = $row['password'];
        $_SESSION['status'] = "Login";

        date_default_timezone_set('Asia/Jakarta');
        $id_user = $row['id_user'];
        $tanggal = date('d-m-Y');
        $jam = date('H:i:s');

        if ($row['role'] == "Admin") {
            $_SESSION['level'] = "Admin";
            mysqli_query($koneksi, "UPDATE user SET terakhir_login = '$tanggal ( $jam )' WHERE id_user = $id_user");
            header("location: ../admin");
            exit();
        } else if ($row['role'] == "Anggota") {
            if ($row['verif'] == "Tidak") {
                $_SESSION['gagal'] = "Akun Anda belum disetujui admin.";
                header("location: ../masuk");
                exit();
            }

            $_SESSION['level'] = "Anggota";
            mysqli_query($koneksi, "UPDATE user SET terakhir_login = '$tanggal ( $jam )' WHERE id_user = $id_user");
            header("location: ../user");
            exit();
        } else {
            $_SESSION['user_tidak_terdaftar'] = "Role tidak dikenali!";
            header("location: ../masuk");
            exit();
        }
    } else {
        $_SESSION['gagal_login'] = "Nama Pengguna atau Kata Sandi salah !!";
        header("location: ../masuk");
        exit();
    }
}
