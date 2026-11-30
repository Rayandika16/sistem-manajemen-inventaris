<?php
if (!isset($data)) {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $data = $conn->query("SELECT bk.*, db.nama_barang, s.satuan 
                              FROM barangkeluar bk
                              JOIN databarang db ON bk.id_barang = db.id_barang
                              JOIN satuan s ON db.id_satuan = s.id_satuan
                              WHERE bk.id_keluar = '$id'")->fetch_assoc();
    }
}
?>

<!-- Modal Edit Barang Keluar -->
<div class="modal fade" id="formModal-edit<?= $data['id_keluar']; ?>" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabel">Edit Barang Keluar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body Form -->
            <div class="modal-body">
                <form method="POST" action="" id="editBarangKeluarForm">
                    <input type="hidden" name="id_keluar" value="<?= $data['id_keluar']; ?>">

                    <!-- Grid 2 Kolom (Samping) -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Transaksi (Keluar)</label>
                                <input type="text" name="kode_keluar" class="form-control" value="<?= $data['kode_keluar']; ?>" readonly required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <select id="id_barang_edit" name="id_barang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $barang = $conn->query("SELECT databarang.*, satuan.satuan 
                                                            FROM databarang 
                                                            JOIN satuan ON databarang.id_satuan = satuan.id_satuan");
                                    while ($b = $barang->fetch_assoc()) {
                                        $selected = ($data['id_barang'] == $b['id_barang']) ? 'selected' : '';
                                        echo "<option value='" . $b['id_barang'] . "' data-stok='" . $b['stok'] . "' $selected>" . $b['nama_barang'] . " (" . $b['satuan'] . ")</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Grid 2 Kolom (Samping) -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok Saat Ini</label>
                                <input type="number" id="stok_saat_ini_edit" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah</label>
                                <input type="number" id="jumlah_edit" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" min="1" required>
                            </div>
                        </div>
                    </div>

                    <!-- Grid 2 Kolom (Samping) -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Stok Setelah Barang Keluar</label>
                                <input type="number" id="total_stok_edit" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Keluar</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_keluar']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div class="">
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" placeholder="Masukkan Keterangan"><?= $data['keterangan']; ?></textarea>
                            <!-- Keterangan yang ditambahkan di form untuk mengubah atau menambahkan deskripsi transaksi -->
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" name="update_keluar_<?= $data['id_keluar']; ?>" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<?php
// Proses Update Barang Keluar
if (isset($_POST["update_keluar_" . $data['id_keluar']])) {
    $id_keluar = $_POST['id_keluar'];
    $kode_keluar = $_POST['kode_keluar'];
    $id_barang_baru = $_POST['id_barang'];
    $jumlah_baru = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan']; // Ambil keterangan dari input form

    // Ambil data lama
    $lama = $conn->query("SELECT * FROM barangkeluar WHERE id_keluar = '$id_keluar'")->fetch_assoc();
    $jumlah_lama = $lama['jumlah'];
    $id_barang_lama = $lama['id_barang'];

    // Validasi stok
    $stok_baru = $conn->query("SELECT stok FROM databarang WHERE id_barang = '$id_barang_baru'")->fetch_assoc()['stok'];

    if ($jumlah_baru > $stok_baru) {
        echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Jumlah tidak boleh melebihi stok barang.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {
        // Update barangkeluar
        $conn->query("UPDATE barangkeluar SET 
                        kode_keluar = '$kode_keluar', 
                        id_barang = '$id_barang_baru', 
                        jumlah = '$jumlah_baru', 
                        tanggal_keluar = '$tanggal', 
                        keterangan = '$keterangan'  -- Menyimpan keterangan baru yang dimasukkan
                      WHERE id_keluar = '$id_keluar'");

        // Perbarui stok: kembalikan stok lama, kurangi stok baru
        $conn->query("UPDATE databarang SET stok = stok + $jumlah_lama WHERE id_barang = '$id_barang_lama'");
        $conn->query("UPDATE databarang SET stok = stok - $jumlah_baru WHERE id_barang = '$id_barang_baru'");

        echo "<script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data berhasil diperbarui.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?page=barangkeluar';
                }
            });
        </script>";
    }
}
?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const idBarangEdit = document.getElementById('id_barang_edit');
        const stokSaatIniEdit = document.getElementById('stok_saat_ini_edit');
        const jumlahEdit = document.getElementById('jumlah_edit');
        const totalStokEdit = document.getElementById('total_stok_edit');

        // Update stok saat ini ketika barang dipilih
        idBarangEdit.addEventListener('change', () => {
            const stok = idBarangEdit.options[idBarangEdit.selectedIndex].getAttribute('data-stok') || 0;
            stokSaatIniEdit.value = stok;
            totalStokEdit.value = stok; // Reset total stok
        });

        // Validasi jumlah input dan update total stok
        jumlahEdit.addEventListener('input', () => {
            const stokSaatIni = parseInt(stokSaatIniEdit.value) || 0;
            const jumlah = parseInt(jumlahEdit.value) || 0;

            if (jumlah > stokSaatIni) {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Jumlah tidak boleh melebihi stok barang.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                jumlahEdit.value = stokSaatIni;
            } else {
                totalStokEdit.value = stokSaatIni - jumlah; // Update total stok
            }
        });

        // Set stok awal
        const stokAwal = idBarangEdit.options[idBarangEdit.selectedIndex]?.getAttribute('data-stok') || 0;
        stokSaatIniEdit.value = stokAwal;
        totalStokEdit.value = stokAwal;
    });
</script>