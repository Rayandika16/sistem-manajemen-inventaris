<style>
    #dataTable th,
    #dataTable td {
        text-align: center;
        vertical-align: middle !important;
    }
</style>

<div class="container-fluid">
    <div class="bg-dasboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-box-open"></i> Transaksi Barang Keluar</h1>
    </div>

    <!-- Data Tables -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle"></i>
            Transaksi Keluar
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
                            <th>Keterangan</th>
                            <th>Tanggal Keluar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $conn->query("SELECT bk.*, db.nama_barang, s.satuan 
                     FROM barangkeluar bk
                     JOIN databarang db ON bk.id_barang = db.id_barang
                     JOIN satuan s ON db.id_satuan = s.id_satuan
                     ORDER BY bk.id_keluar DESC");
                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $data['kode_keluar']; ?></td>
                                <td><?= $data['nama_barang']; ?></td>
                                <td><?= $data['jumlah']; ?></td>
                                <td><?= $data['satuan']; ?></td>
                                <td><?= $data['keterangan']; ?></td>
                                <td><?= date('d-m-Y', strtotime($data['tanggal_keluar'])); ?></td>
                                <td id="status-<?= $data['id_keluar']; ?>">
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
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#formModal-edit<?= $data['id_keluar']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <!-- Tombol Hapus -->
                                    <a href="#" class="btn btn-danger btn-sm" onclick="confirmHapus('<?php echo $data['id_keluar']; ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php require 'editkeluar.php' ?>
                            </tr>
                        <?php } ?>
                    </tbody>

                </table>

                <!-- Tombol untuk membuka modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formModal">
                    Tambah Barang Keluar
                </button>

                <?php require 'tambahkeluar.php' ?>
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
                window.location.href = `?page=barangkeluar&aksi=hapuskeluar&id=${id}`;
            }
        });
    }

    // Fungsi untuk memuat dan memperbarui status transaksi barang keluar secara real-time
    function updateStatusKeluar() {
        fetch("page/barangkeluar/get_pending.php") // Ganti dengan endpoint yang sesuai
            .then(response => response.json())
            .then(data => {
                data.forEach(item => {
                    const statusElement = document.getElementById(`status-${item.id_keluar}`);
                    if (statusElement) {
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

    // Panggil saat halaman pertama kali dimuat
    window.onload = updateStatusKeluar;

    // Perbarui status setiap 5 detik
    setInterval(updateStatusKeluar, 5000);
</script>