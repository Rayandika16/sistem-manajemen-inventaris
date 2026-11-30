<?php
if (!isset($data)) {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $data = $conn->query("SELECT bm.*, db.nama_barang, s.satuan, bm.id_supplier
                              FROM barangmasuk bm
                              JOIN databarang db ON bm.id_barang = db.id_barang
                              JOIN satuan s ON db.id_satuan = s.id_satuan
                              WHERE bm.id_masuk = '$id'")->fetch_assoc();
    }
}

$status = $data['status'] ?? 'pending'; // Ambil status
$isDisabled = ($status === 'diterima') ? 'disabled' : '';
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
                <?php if ($status === 'diterima'): ?>
                    <div class="alert alert-info">
                        Data ini sudah <strong>diterima</strong> dan tidak bisa diedit.
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="editBarangMasukForm">
                    <input type="hidden" name="id_masuk" value="<?= $data['id_masuk']; ?>">

                    <div class="row">
                        <!-- Kode Transaksi -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Transaksi (Masuk)</label>
                                <input type="text" name="kode_masuk" class="form-control" value="<?= $data['kode_masuk']; ?>" readonly required <?= $isDisabled; ?>>
                            </div>
                        </div>

                        <!-- Supplier -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Supplier</label>
                                <select id="id_supplier_edit" name="id_supplier" class="form-control" required onchange="filterBarangBySupplierEdit()" <?= $isDisabled; ?>>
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

                        <!-- Nama Barang -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <select id="id_barang_edit" name="id_barang" class="form-control" required onchange="updateStokEdit()" <?= $isDisabled; ?>>
                                    <option value="">-- Pilih Barang --</option>
                                </select>
                            </div>
                        </div>

                        <!-- Stok Saat Ini -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok Saat Ini</label>
                                <input type="number" id="stok_saat_ini_edit" class="form-control" readonly <?= $isDisabled; ?>>
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah</label>
                                <input type="number" id="jumlah_edit" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" min="1" required oninput="hitungTotalStokEdit()" <?= $isDisabled; ?>>
                            </div>
                        </div>

                        <!-- Total Stok -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Stok Setelah Ditambah</label>
                                <input type="number" id="total_stok_edit" class="form-control" readonly <?= $isDisabled; ?>>
                            </div>
                        </div>

                        <!-- Tanggal Masuk -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Masuk</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_masuk']; ?>" required <?= $isDisabled; ?>>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" placeholder="Masukkan Keterangan" <?= $isDisabled; ?>><?= $data['keterangan']; ?></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" name="update_masuk_<?= $data['id_masuk']; ?>" class="btn btn-primary" <?= $isDisabled; ?>>Simpan Perubahan</button>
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

    // Cek status dari database
    $statusCek = $conn->query("SELECT status FROM barangmasuk WHERE id_masuk = '$id_masuk'")->fetch_assoc()['status'];
    if ($statusCek === 'diterima') {
        echo "<script>
            Swal.fire({
                title: 'Tidak Bisa Diedit!',
                text: 'Data sudah diterima dan tidak dapat diubah.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
        exit;
    }

    $kode_masuk = $_POST['kode_masuk'];
    $id_barang_baru = $_POST['id_barang'];
    $jumlah_baru = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $id_supplier_baru = $_POST['id_supplier'];
    $keterangan = $_POST['keterangan'] ?? '';

    // Ambil data lama
    $lama = $conn->query("SELECT * FROM barangmasuk WHERE id_masuk = '$id_masuk'")->fetch_assoc();
    $jumlah_lama = $lama['jumlah'];
    $id_barang_lama = $lama['id_barang'];

    // Update barangmasuk
    $conn->query("UPDATE barangmasuk SET 
                    kode_masuk = '$kode_masuk', 
                    id_barang = '$id_barang_baru', 
                    id_supplier = '$id_supplier_baru',
                    jumlah = '$jumlah_baru', 
                    tanggal_masuk = '$tanggal',
                    keterangan = '" . $conn->real_escape_string($keterangan) . "'
                  WHERE id_masuk = '$id_masuk'");

    echo "<script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data berhasil diperbarui.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?page=barangmasuk';
        });
    </script>";
}
?>

<script>
    const barangDataEdit = <?= json_encode($conn->query("SELECT databarang.*, satuan.satuan, databarang.id_supplier FROM databarang JOIN satuan ON databarang.id_satuan = satuan.id_satuan")->fetch_all(MYSQLI_ASSOC)); ?>;

    const selectSupplierEdit = document.getElementById('id_supplier_edit');
    const selectBarangEdit = document.getElementById('id_barang_edit');
    const stokSaatIniEdit = document.getElementById('stok_saat_ini_edit');
    const jumlahEdit = document.getElementById('jumlah_edit');
    const totalStokEdit = document.getElementById('total_stok_edit');

    function filterBarangBySupplierEdit() {
        const supplierId = selectSupplierEdit.value;
        selectBarangEdit.innerHTML = '<option value="">-- Pilih Barang --</option>';

        if (!supplierId) return;

        barangDataEdit.forEach(b => {
            if (b.id_supplier == supplierId) {
                const option = document.createElement('option');
                option.value = b.id_barang;
                option.textContent = `${b.nama_barang} (${b.satuan})`;
                option.setAttribute('data-stok', b.stok);
                selectBarangEdit.appendChild(option);
            }
        });

        stokSaatIniEdit.value = '';
        totalStokEdit.value = '';
        jumlahEdit.value = '';
    }

    function updateStokEdit() {
        const selectedOption = selectBarangEdit.options[selectBarangEdit.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;
        const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
        stokSaatIniEdit.value = stok;
        totalStokEdit.value = stok + (parseInt(jumlahEdit.value) || 0);
    }

    function hitungTotalStokEdit() {
        const stokSaatIni = parseInt(stokSaatIniEdit.value) || 0;
        const jumlah = parseInt(jumlahEdit.value) || 0;
        totalStokEdit.value = stokSaatIni + jumlah;
    }

    // Jangan jalankan JS kalau form disabled
    document.addEventListener('DOMContentLoaded', () => {
        <?php if ($status !== 'diterima'): ?>
            filterBarangBySupplierEdit();

            const currentBarangId = '<?= $data['id_barang']; ?>';
            if (currentBarangId) {
                selectBarangEdit.value = currentBarangId;
                updateStokEdit();
                hitungTotalStokEdit();
            }
        <?php endif; ?>
    });
</script>