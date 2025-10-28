<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">File Skripsi</h3>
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
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-warning">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Penulis Skripsi</th>
                                    <th>Judul Skripsi</th>
                                    <th>Tahun Skripsi</th>
                                    <th>Kategori</th> <!-- Tambahan -->
                                    <th>File Skripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include "../../config/koneksi.php";

                                $no = 1;
                                // JOIN arsip dengan kategori
                                $query = mysqli_query($koneksi, "SELECT a.*, k.k_nama 
                                         FROM arsip a 
                                         LEFT JOIN kategori k ON a.kateg = k.id_k");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $filePath = "/Arsip/uploads/" . rawurlencode($row['files']);
                                    $ext = strtolower(pathinfo($row['files'], PATHINFO_EXTENSION));
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $row['ns']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['tahun']; ?></td>
                                        <td><?= $row['k_nama']; ?></td> <!-- Tampilkan nama kategori -->
                                        <td>
                                            <?php if ($ext === 'pdf'): ?>
                                                <a href="<?= $filePath; ?>" target="_blank" class="btn btn-info btn-sm">
                                                    <i class="fa fa-eye"></i> Lihat
                                                </a>
                                            <?php endif; ?>
                                            <a href="/Arsip/app/user/pages/function/download.php?id=<?= $row['id_arsip']; ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        </td>

                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>

    <!-- /.content -->
</div>

<!-- /.modal -->
<script>
    function tambahAlternatif() {
        $('#modalTambahAlternatif').modal('show');
    }
</script>
<!-- jQuery 3 -->
<script src="../../assets/bower_components/jquery/dist/jquery.min.js"></script>
<script src="../../assets/dist/js/sweetalert.min.js"></script>
<!-- Pesan Berhasil Edit -->
<script>
    <?php
    if (isset($_SESSION['berhasil']) && $_SESSION['berhasil'] <> '') {
        echo "swal({
            icon: 'success',
            title: 'Berhasil',
            text: '$_SESSION[berhasil]'
        })";
    }
    $_SESSION['berhasil'] = '';
    ?>
</script>
<!-- Notif Gagal -->
<script>
    <?php
    if (isset($_SESSION['gagal']) && $_SESSION['gagal'] <> '') {
        echo "swal({
                icon: 'error',
                title: 'Gagal',
                text: '$_SESSION[gagal]'
              })";
    }
    $_SESSION['gagal'] = '';
    ?>
</script>
<!-- Swal Hapus Data -->
<script>
    $('.btn-del').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href')

        swal({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Apakah anda yakin ingin menghapus data arsip ini ?',
                buttons: true,
                dangerMode: true,
                buttons: ['Tidak, Batalkan !', 'Iya, Hapus']
            })
            .then((willDelete) => {
                if (willDelete) {
                    document.location.href = href;
                } else {
                    swal({
                        icon: 'error',
                        title: 'Dibatalkan',
                        text: 'Data alternatif tersebut aman !'
                    })
                }
            });
    })
</script>