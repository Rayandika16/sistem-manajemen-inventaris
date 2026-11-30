<style>
    #dataTable th,
    #dataTable td {
        text-align: center;
        vertical-align: middle !important;
    }
</style>

<div class="container-fluid">
    <div class="bg-dashboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-box-open"></i> Transaksi Barang Masuk</h1>
    </div>

    <!-- Data Tables -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle"></i>
            Transaksi Masuk
        </div>
        <div class="card-body shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Satuan</th>
                            <th>Nama Supplier</th>
                            <th>Keterangan</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $conn->query("SELECT bm.*, db.nama_barang, s.satuan, sup.nama_supplier, bm.keterangan
                     FROM barangmasuk bm
                     JOIN databarang db ON bm.id_barang = db.id_barang
                     JOIN satuan s ON db.id_satuan = s.id_satuan
                     JOIN supplier sup ON bm.id_supplier = sup.id_supplier
                     ORDER BY bm.id_masuk DESC");

                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $data['kode_masuk']; ?></td>
                                <td><?= $data['nama_barang']; ?></td>
                                <td><?= $data['jumlah']; ?></td>
                                <td><?= $data['satuan']; ?></td>
                                <td><?= $data['nama_supplier']; ?></td>
                                <td><?= $data['keterangan']; ?></td>
                                <td><?= date('d-m-Y', strtotime($data['tanggal_masuk'])); ?></td>
                                <td id="status-<?= $data['id_masuk']; ?>">
                                    <span class="badge 
                                        <?php
                                        if ($data['status'] === 'pending') {
                                            echo 'badge-warning text-dark';
                                        } elseif ($data['status'] === 'diterima') {
                                            echo 'badge-success text-white';
                                        } elseif ($data['status'] === 'ditolak') {
                                            echo 'badge-danger text-white';
                                        } else {
                                            echo 'badge-secondary'; // default/unknown status
                                        }
                                        ?>">
                                        <?= $data['status']; ?>
                                    </span>
                                </td>

                                <td>
                                    <!-- Tombol Edit -->
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#formModal-edit<?= $data['id_masuk']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <a href="#" class="btn btn-danger btn-sm" onclick="confirmHapus('<?php echo $data['id_masuk']; ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php require 'editmasuk.php' ?>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>

                <!-- Tombol untuk membuka modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formModal">
                    Tambah Barang Masuk
                </button>

                <?php require 'tambahmasuk.php' ?>
            </div> <!-- end of .table-responsive -->
        </div> <!-- end of .card-body -->
    </div> <!-- end of .card -->
</div> <!-- end of .container-fluid -->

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
                window.location.href = `?page=barangmasuk&aksi=hapusmasuk&id=${id}`;
            }
        });
    }

    // Fungsi untuk memuat dan memperbarui status transaksi barang masuk secara real-time
    function updateStatus() {
        fetch("page/barangmasuk/get_pending.php") // Ganti dengan endpoint yang sesuai untuk mengambil data status
            .then(response => response.json())
            .then(data => {
                data.forEach(item => {
                    const statusElement = document.getElementById(`status-${item.id_masuk}`);
                    if (statusElement) {
                        // Update status based on the new value from the server
                        statusElement.innerHTML = `
                            <span class="badge 
                                ${item.status === 'pending' ? 'badge-warning text-dark' : ''}
                                ${item.status === 'diterima' ? 'badge-success text-white' : ''}
                                ${item.status === 'ditolak' ? 'badge-danger text-white' : ''}">
                                ${item.status}
                            </span>
                        `;
                    }
                });
            })
            .catch(error => console.error('Error updating status:', error));
    }

    // Memanggil fungsi updateStatus setiap 5 detik
    setInterval(updateStatus, 5000); // 5 detik untuk pembaruan status otomatis

    // Panggil updateStatus saat pertama kali halaman dimuat
    window.onload = updateStatus;
</script>