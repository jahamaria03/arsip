<?php
include "../../config/koneksi.php";
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Riwayat Download Skripsi
        </h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Data Riwayat Download</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Nama Penulis</th>
                            <th>Kategori</th> <!-- Tambahan -->
                            <th>Nama User</th>
                            <th>Waktu Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "
            SELECT 
                u.username, 
                a.ns AS nama_penulis, 
                a.files AS nama_file, 
                k.k_nama AS kategori,
                rd.waktu_download 
            FROM riwayat_download rd 
            LEFT JOIN user u ON rd.id_user = u.id_user 
            LEFT JOIN arsip a ON rd.id_arsip = a.id_arsip 
            LEFT JOIN kategori k ON a.kateg = k.id_k
            ORDER BY rd.waktu_download DESC
        ");

                        if (!$query) {
                            var_dump(mysqli_error($koneksi));
                        }

                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nama_file']; ?></td>
                                <td><?= $row['nama_penulis']; ?></td>
                                <td><?= $row['kategori']; ?></td> <!-- Tampilkan kategori -->
                                <td><?= $row['username']; ?></td>
                                <td><?= $row['waktu_download']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>