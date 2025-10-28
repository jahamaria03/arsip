<header class="main-header">
    <!-- Logo -->
    <a href="dashboard" class="logo" style="font-family: 'Quicksand', sans-serif">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini">
            <>Arsip
        </span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>Arsip</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="../../assets/#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <!-- Messages: style can be found in dropdown.less-->

                <!-- User Account: style can be found in dropdown.less -->
                <?php
                include "../../config/koneksi.php";
                $id = $_SESSION['id_user'];
                $query_verif = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$id'");
                $row = mysqli_fetch_array($query_verif);

                $foto = !empty($row['foto']) ? $row['foto'] : 'default.png';
                $fotoPath = "../../uploads/user/" . $foto;
                ?>

                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?= $fotoPath ?>" class="user-image" alt="User Image" style="object-fit: cover;">
                        <span class="hidden-xs">
                            <?= $_SESSION['username']; ?>
                            <?php if ($row['verif'] == "Iya"): ?>
                                <i class="fa fa-check-circle" title="Akun Terverifikasi" data-toggle="tooltip" data-placement="bottom"></i>
                            <?php endif; ?>
                        </span>
                    </a>


                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <?php
                            $fotoPath = "/Arsip/uploads/user/" . $row['foto'];
                            $realPath = $_SERVER['DOCUMENT_ROOT'] . $fotoPath;

                            $fotoUrl = (!empty($row['foto']) && file_exists($realPath))
                                ? $fotoPath
                                : "/Arsip/uploads/user/default.png";
                            ?>
                            <img src="<?= $fotoUrl ?>" width="80" height="80" class="img-circle">


                            <p>
                                <?= $_SESSION['username']; ?>
                                <!-- -->
                                <?php
                                include "../../config/koneksi.php";

                                $id = $_SESSION['id_user'];
                                $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$id'");
                                while ($row = mysqli_fetch_array($query)) {
                                ?>
                                    <small>Tanggal Bergabung : <?= $row['join_date']; ?></small>
                                    <small>Terakhir Login : <?= $row['terakhir_login']; ?></small>
                                <?php
                                }
                                ?>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <a href="#Logout" data-toggle="modal" data-target="#modalLogoutConfirm" class="btn btn-default btn-flat">Keluar</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>