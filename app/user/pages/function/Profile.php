<?php
session_start(); // pastikan ini ada di baris atas!

include "../../../../config/koneksi.php";

if ($_GET['aksi'] == 'edit') {
    $id_user = $_POST['IdUser'];
    $username = $_POST['Username'];
    $password = $_POST['Password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");
    $data = mysqli_fetch_assoc($query);
    $fotoLama = $data['foto'];
    $foto = $fotoLama;
    $folderUpload = __DIR__ . "/../../../../uploads/user/";

    if (!empty($_FILES['Foto']['name'])) {
        $namaAsli = $_FILES['Foto']['name'];
        $tmpFile = $_FILES['Foto']['tmp_name'];
        $ukuran = $_FILES['Foto']['size'];
        $extValid = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));
        $namaBaru = uniqid() . '.' . $ext;

        if (!in_array($ext, $extValid)) {
            $_SESSION['gagal'] = "Ekstensi file tidak valid. Hanya jpg/jpeg/png/gif.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        if ($ukuran > 2 * 1024 * 1024) {
            $_SESSION['gagal'] = "Ukuran file terlalu besar. Maksimal 2MB.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        if (move_uploaded_file($tmpFile, $folderUpload . $namaBaru)) {
            if (!empty($fotoLama) && $fotoLama != 'default.png') {
                $pathLama = $folderUpload . $fotoLama;
                if (file_exists($pathLama)) unlink($pathLama);
            }
            $foto = $namaBaru;
        } else {
            $_SESSION['gagal'] = "Gagal upload file.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }

    $update = mysqli_query($koneksi, "UPDATE user SET username = '$username', password = '$password',foto = '$foto' WHERE id_user = '$id_user'");

    if ($update) {
        $_SESSION['berhasil'] = "Profil berhasil diperbarui!";
    } else {
        $_SESSION['gagal'] = "Gagal memperbarui profil.";
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
