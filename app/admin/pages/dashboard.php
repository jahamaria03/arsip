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
            <li><a href="dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="alert alert-secondary" style="color: #383d41; background-color: #e2e3e5; border-color: #d6d8db;">
            Selamat Datang, <?= $_SESSION['username']; ?>
        </div>
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>Data Admin</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <a href="administrator" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>User</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-circle" aria-hidden="true"></i>
                    </div>
                    <a href="anggota" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>Arsip Mahasiswa</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-balance-scale" aria-hidden="true"></i>
                    </div>
                    <a href="arsip" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner"><br><br>
                        <p></p>
                        <p>Verifikasi</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-file-text-o" aria-hidden="true"></i>
                    </div>
                    <a href="Verifikasi" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <?php
        include "../../config/koneksi.php";

        // Query ambil data jumlah download per kategori
        $query = mysqli_query($koneksi, "
    SELECT k.k_nama AS kategori, COUNT(*) AS total
    FROM riwayat_download rd
    JOIN arsip a ON rd.id_arsip = a.id_arsip
    JOIN kategori k ON a.kateg = k.id_k
    GROUP BY k.k_nama
");

        $labels = [];
        $data = [];

        while ($row = mysqli_fetch_assoc($query)) {
            $labels[] = $row['kategori'];
            $data[] = $row['total'];
        }
        ?>

        <!-- HTML Chart -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border text-center">
                        <h3 class="box-title">Statistik Download per Kategori</h3>
                    </div>
                    <div class="box-body text-center">
                        <canvas id="chartKategoriDownload" style="max-width: 350px; max-height: 350px; margin: auto;"></canvas>
                    </div>
                </div>
            </div>
        </div>



        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <!-- Script untuk menampilkan chart -->
        <script>
            const ctx = document.getElementById('chartKategoriDownload').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode($labels); ?>,
                    datasets: [{
                        label: 'Jumlah Download',
                        data: <?= json_encode($data); ?>,
                        backgroundColor: [
                            '#f39c12', '#00c0ef', '#dd4b39', '#00a65a', '#3c8dbc', '#605ca8',
                            '#1abc9c', '#2ecc71', '#e74c3c', '#8e44ad'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        </script>

        <!-- /.row -->
        <div class="row">
            <!-- -->
            <?php
            include "../../config/koneksi.php";
            $query = mysqli_query($koneksi, "SELECT * FROM identitas");
            $row = mysqli_fetch_assoc($query);
            ?>
            <p class="text-center">Alamat : <?= $row['alamat_app']; ?>| Email : <?= $row['email_app']; ?> | Nomor Telpon : <?= $row['nomor_hp']; ?> </p>

        </div>
    </section>
    <!-- /.content -->
</div>