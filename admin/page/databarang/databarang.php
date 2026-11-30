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
                            <th>Supplier</th> <!-- Tambahan kolom supplier -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch data dari database
                        $no = 1;
                        $sql = $conn->query("SELECT databarang.*, jenisbarang.nama_jenis, satuan.satuan, supplier.nama_supplier
                                             FROM databarang
                                             JOIN jenisbarang ON databarang.id_jenis = jenisbarang.id_jenis
                                             JOIN satuan ON databarang.id_satuan = satuan.id_satuan
                                             LEFT JOIN supplier ON databarang.id_supplier = supplier.id_supplier");

                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['nama_barang']; ?></td>
                                <td><?php echo $data['nama_jenis']; ?></td>
                                <!-- Warna badge stok -->
                                <td>
                                    <span class="badge <?php
                                                        if ($data['stok'] == 0) {
                                                            echo 'badge-danger text-white'; // merah
                                                        } elseif ($data['stok'] <= 10) {
                                                            echo 'badge-warning text-dark'; // kuning
                                                        } else {
                                                            echo 'badge-success text-white'; // hijau
                                                        }
                                                        ?>">
                                        <?php echo $data['stok']; ?>
                                    </span>
                                </td>
                                <td><?php echo $data['satuan']; ?></td>
                                <td><?php echo $data['nama_supplier'] ?? '<em class="text-muted"></em>'; ?></td> <!-- Nama supplier -->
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

                <!-- Tombol Tambah Data -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formModal">
                    Tambah
                </button>
                <?php require 'tambahdata.php'; ?>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert untuk konfirmasi hapus -->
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