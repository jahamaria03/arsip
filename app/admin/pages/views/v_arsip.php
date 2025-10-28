<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content">

        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data User</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="tambahArsip()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Arsip</button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-warning">
                                <tr>
                                    <th>No</th>
                                    <th>Nama penulis Skripsi</th>
                                    <th>Judul Skripsi</th>
                                    <th>Tahun Skripsi</th>
                                    <th>Kategori</th>
                                    <th>File Skripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include "../../config/koneksi.php";

                                $no = 1;
                                $query = mysqli_query($koneksi, "SELECT a.*, k.k_nama 
                                     FROM arsip a 
                                     LEFT JOIN kategori k ON a.kateg = k.id_k");

                                while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $row['ns']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['tahun']; ?></td>
                                        <td><?= $row['k_nama']; ?></td>
                                        <td><?= $row['files']; ?></td>
                                        <td>
                                            <a href="#" data-target="#modalEditarsip<?= $row['id_arsip']; ?>" data-toggle="modal" class="btn btn-info btn-sm"><i class="fa fa-edit"></i></a>
                                            <a href="pages/function/arsip.php?act=hapus&id=<?= $row['id_arsip']; ?>" class="btn btn-danger btn-sm btn-del"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <div id="modalEditarsip<?= $row['id_arsip']; ?>" class="modal fade" role="dialog">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="pages/function/arsip.php?act=edit" method="POST" enctype="multipart/form-data">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        <h4 class="modal-title">Edit Arsip</h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id_arsip" value="<?= $row['id_arsip']; ?>">
                                                        <div class="form-group">
                                                            <label for="ns">Nama Penulis Skripsi</label>
                                                            <input type="text" class="form-control" name="ns" value="<?= $row['ns']; ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="judul">Judul Skripsi</label>
                                                            <input type="text" class="form-control" name="judul" value="<?= $row['judul']; ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="tahun">Tahun Skripsi</label>
                                                            <input type="number" class="form-control" name="tahun" value="<?= $row['tahun']; ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="kateg">Kategori</label>
                                                            <select class="form-control" name="id_k" required>
                                                                <option value="">-- Pilih Kategori --</option>
                                                                <?php
                                                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                                                                while ($k = mysqli_fetch_assoc($kategori)) {
                                                                    $selected = ($k['id_k'] == $row['id_k']) ? "selected" : "";
                                                                    echo "<option value='{$k['id_k']}' $selected>{$k['k_nama']}</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="files">File Skripsi (kosongkan jika tidak diubah)</label>
                                                            <input type="file" class="form-control" name="files">
                                                            <p class="help-block">File sebelumnya: <strong><?= basename($row['files']); ?></strong></p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- /. Modal Edit -->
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
    <!-- Modal Tambah Arsip -->
    <div id="modalTambahArsip" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tambah Arsip</h4>
                </div>
                <div class="modal-body">
                    <form action="pages/function/arsip.php?act=tambah" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="ns">Nama Penulis Skripsi</label>
                            <input type="text" class="form-control" id="ns" name="ns" required>
                        </div>
                        <div class="form-group">
                            <label for="judul">Judul Skripsi</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>
                        <div class="form-group">
                            <label for="tahun">Tahun Skripsi</label>
                            <input type="number" class="form-control" id="tahun" name="tahun" required>
                        </div>
                        <div class="form-group">
                            <label for="kateg">Kategori</label>
                            <select class="form-control" name="id_k" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($k = mysqli_fetch_assoc($kategori)) {
                                    echo "<option value='{$k['id_k']}'>{$k['k_nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="files">File Skripsi</label>
                            <input type="file" class="form-control" id="files" name="files" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- /.content -->
</div>

<!-- /.modal -->
<script>
    function tambahArsip() {
        $('#modalTambahArsip').modal('show');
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