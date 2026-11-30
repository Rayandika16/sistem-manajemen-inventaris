<?php
if (!isset($data)) {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $data = $conn->query("SELECT bm.*, db.nama_barang, s.satuan 
                              FROM barangmasuk bm
                              JOIN databarang db ON bm.id_barang = db.id_barang
                              JOIN satuan s ON db.id_satuan = s.id_satuan
                              WHERE bm.id_masuk = '$id'")->fetch_assoc();
    }
}
?>

<!-- Modal Edit Barang Masuk -->
<div class="modal fade" id="formModal-edit<?= $data['id_masuk']; ?>" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabel">Edit Barang Masuk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body Form -->
            <div class="modal-body">
                <form method="POST" action="" id="editBarangMasukForm">
                    <input type="hidden" name="id_masuk" value="<?= $data['id_masuk']; ?>">

                    <div class="row">
                        <!-- Kolom pertama untuk kode transaksi -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Transaksi (Masuk)</label>
                                <input type="text" name="kode_masuk" class="form-control" value="<?= $data['kode_masuk']; ?>" readonly required>
                            </div>
                        </div>

                        <!-- Kolom kedua untuk nama barang -->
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

                        <!-- Kolom untuk nama supplier -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Supplier</label>
                                <select id="id_supplier" name="id_supplier" class="form-control" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    <?php
                                    $supplier = $conn->query("SELECT * FROM supplier");
                                    while ($s = $supplier->fetch_assoc()) {
                                        $selected = ($data['id_supplier'] == $s['id_supplier']) ? 'selected' : '';
                                        echo "<option value='" . $s['id_supplier'] . "' $selected>" . $s['nama_supplier'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Kolom untuk stok saat ini -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok Saat Ini</label>
                                <input type="number" id="stok_saat_ini_edit" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- Kolom untuk jumlah -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah</label>
                                <input type="number" id="jumlah_edit" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" min="1" required>
                            </div>
                        </div>

                        <!-- Kolom untuk total stok -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Stok Setelah Ditambah</label>
                                <input type="number" id="total_stok_edit" class="form-control" readonly>
                            </div>
                        </div>

                        <!-- Kolom untuk tanggal masuk -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Masuk</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_masuk']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" placeholder="Masukkan Keterangan"><?= $data['keterangan']; ?></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" name="update_masuk_<?= $data['id_masuk']; ?>" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<?php
// Proses Update Barang Masuk
if (isset($_POST["update_masuk_" . $data['id_masuk']])) {
    $id_masuk = $_POST['id_masuk'];
    $kode_masuk = $_POST['kode_masuk'];
    $id_barang_baru = $_POST['id_barang'];
    $jumlah_baru = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // Ambil data lama
    $lama = $conn->query("SELECT * FROM barangmasuk WHERE id_masuk = '$id_masuk'")->fetch_assoc();
    $jumlah_lama = $lama['jumlah'];
    $id_barang_lama = $lama['id_barang'];

    // Update barangmasuk
    $conn->query("UPDATE barangmasuk SET 
                    kode_masuk = '$kode_masuk', 
                    id_barang = '$id_barang_baru', 
                    jumlah = '$jumlah_baru', 
                    tanggal_masuk = '$tanggal' 
                  WHERE id_masuk = '$id_masuk'");

    // Perbarui stok: tambahkan stok baru, kembalikan stok lama
    $conn->query("UPDATE databarang SET stok = stok - $jumlah_lama WHERE id_barang = '$id_barang_lama'");
    $conn->query("UPDATE databarang SET stok = stok + $jumlah_baru WHERE id_barang = '$id_barang_baru'");

    echo "<script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data berhasil diperbarui.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?page=barangmasuk';
            }
        });
    </script>";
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
                totalStokEdit.value = stokSaatIni + jumlah; // Update total stok
            }
        });

        // Set stok awal
        const stokAwal = idBarangEdit.options[idBarangEdit.selectedIndex]?.getAttribute('data-stok') || 0;
        stokSaatIniEdit.value = stokAwal;
        totalStokEdit.value = stokAwal;
    });
</script>