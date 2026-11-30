<div class="container-fluid">
    <div class="bg-dasboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-box"></i> Data Barang</h1>
    </div>

    <!-- Data Tables -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Data Barang
        </div>
        <div class="card-body shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jenis Barang</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch data from the database
                        $no = 1;
                        $sql = $conn->query("SELECT databarang.*, jenisbarang.nama_jenis, satuan.satuan
                                            FROM databarang
                                            JOIN jenisbarang ON databarang.id_jenis = jenisbarang.id_jenis
                                            JOIN satuan ON databarang.id_satuan = satuan.id_satuan");

                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['nama_barang']; ?></td>
                                <td><?php echo $data['nama_jenis']; ?></td>
                                <!-- Menambahkan background warna berdasarkan stok -->
                                <td><span class="badge <?php
                                                        if ($data['stok'] == 0) {
                                                            echo 'badge-danger text-white'; // Merah untuk stok 0
                                                        } elseif ($data['stok'] > 0 && $data['stok'] <= 10) {
                                                            echo 'badge-warning text-dark'; // Kuning untuk stok 1-10
                                                        } else {
                                                            echo 'badge-success text-white'; // Hijau untuk stok >10
                                                        }
                                                        ?>">
                                        <?php echo $data['stok']; ?>
                                </td>
                                <td><?php echo $data['satuan']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#formModal-edit<?php echo $data['id_barang']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php require 'editdata.php'; ?>

                                    <a href="#" class="btn btn-danger btn-sm" onclick="confirmHapus('<?php echo $data['id_barang']; ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <!-- Tombol untuk membuka modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formModal">
                    Tambah
                </button>
                <?php require 'tambahdata.php'; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmHapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke URL penghapusan
                window.location.href = `?page=databarang&aksi=hapusbarang&id=${id}`;
            }
        });
    }
</script>