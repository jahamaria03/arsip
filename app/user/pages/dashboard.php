<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Dashboard
            <small>
                <script type='text/javascript'>
                    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum&#39;at', 'Sabtu'];
                    var date = new Date();
                    var day = date.getDate();
                    var month = date.getMonth();
                    var thisDay = date.getDay(),
                        thisDay = myDays[thisDay];
                    var yy = date.getYear();
                    var year = (yy < 1000) ? yy + 1900 : yy;
                    document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);
                    //
                </script>
            </small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="../../assets/#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <?php
        include "../../config/koneksi.php";

        // Ambil identitas aplikasi
        $sql = mysqli_query($koneksi, "SELECT * FROM identitas");
        $row1 = mysqli_fetch_assoc($sql);

        // Ambil data user berdasarkan session username
        $username = $_SESSION['username'];
        $user_query = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
        $user_data = mysqli_fetch_assoc($user_query);

        // Ambil keterangan dari user
        $keterangan = $user_data['keterangan'];

        // Tentukan salam otomatis berdasarkan waktu
        $jam = date('H');
        if ($jam >= 5 && $jam <= 10) {
            $salam = "Pagi";
        } elseif ($jam >= 11 && $jam <= 14) {
            $salam = "Siang";
        } elseif ($jam >= 15 && $jam <= 17) {
            $salam = "Sore";
        } else {
            $salam = "Malam";
        }
        ?>

        <div class="alert alert-secondary" style="color: #383d41; background-color: #e2e3e5; border-color: #d6d8db;">
            Selamat datang, <b><?= $keterangan; ?> <?= $_SESSION['username']; ?></b> di <?= $row1['nama_app']; ?>.
        </div>

        <div class="row">
            <div class="col-lg-6 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>Pengguna</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-circle" aria-hidden="true"></i>
                    </div>
                    <a href="Anggota" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-6 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>File Skripsi</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    </div>
                    <a href="File" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <!-- -->
        <?php
        include "../../config/koneksi.php";
        $query = mysqli_query($koneksi, "SELECT * FROM identitas");
        $row = mysqli_fetch_assoc($query);

        ?>

        <img src="../../assets/dist/img/23.png" width="300px" height="270px" style="display: block; margin-left: auto; margin-right: auto; margin-top: 50px;">


        <p class="text-center">Alamat : <?= $row['alamat_app']; ?> | Email : <?= $row['email_app']; ?> | Nomor Telpon : <?= $row['nomor_hp']; ?> </p>
    </section>

    <!-- /.content -->
</div>