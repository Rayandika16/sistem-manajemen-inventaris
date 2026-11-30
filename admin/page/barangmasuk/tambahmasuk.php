<?php
if (isset($_POST['simpan_masuk'])) {
    $kode_masuk = $_POST['kode_masuk'];
    $id_barangs = $_POST['id_barang'];
    $jumlahs = $_POST['jumlah'];
    $id_supplier = $_POST['id_supplier'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'] ?? '';

    foreach ($id_barangs as $i => $id_barang) {
        $jumlah = $jumlahs[$i];
        $conn->query("INSERT INTO barangmasuk (kode_masuk, id_barang, id_supplier, jumlah, tanggal_masuk, keterangan, status)
        VALUES ('$kode_masuk', '$id_barang', '$id_supplier', '$jumlah', '$tanggal', '$keterangan', 'pending')");
    }

    echo "<script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Barang berhasil ditambahkan.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?page=barangmasuk';
        });
    </script>";
}
?>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang Masuk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-row">
                        <?php
                        $tanggal_hari_ini = date('Ymd');
                        $prefix = "TRM-$tanggal_hari_ini";
                        $cekKode = $conn->query("SELECT kode_masuk FROM barangmasuk 
                        WHERE kode_masuk LIKE '$prefix%' 
                        ORDER BY kode_masuk DESC LIMIT 1");

                        if ($cekKode->num_rows > 0) {
                            $lastKode = $cekKode->fetch_assoc()['kode_masuk'];
                            $lastUrutan = (int)substr($lastKode, -3);
                            $nextUrutan = $lastUrutan + 1;
                        } else {
                            $nextUrutan = 1;
                        }

                        $kode = $prefix . "-" . str_pad($nextUrutan, 3, "0", STR_PAD_LEFT);
                        ?>
                        <div class="form-group col-md-4">
                            <label>Kode Transaksi</label>
                            <input type="text" name="kode_masuk" class="form-control" value="<?= $kode ?>" readonly required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Supplier</label>
                            <select name="id_supplier" id="selectSupplier" class="form-control" required onchange="filterBarangBySupplier()">
                                <option value="">-- Pilih Supplier --</option>
                                <?php
                                $supplier = $conn->query("SELECT * FROM supplier");
                                while ($s = $supplier->fetch_assoc()) {
                                    echo "<option value='{$s['id_supplier']}'>{$s['nama_supplier']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Tanggal Masuk</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                    </div>

                    <hr>
                    <div id="barang-container"></div>
                    <button type="button" class="btn btn-success btn-sm mb-3" onclick="tambahBarang()">+ Tambah Barang</button>

                    <div class="form-group">
                        <label>Keterangan (opsional)</label>
                        <textarea name="keterangan" class="form-control" placeholder="Keterangan umum transaksi"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_masuk" class="btn btn-primary">Simpan Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Ambil data barang dan satuan dari PHP ke JS (tanpa jenis)
    const barangData = <?php
                        $barangResult = $conn->query("SELECT databarang.*, satuan.satuan FROM databarang JOIN satuan ON databarang.id_satuan = satuan.id_satuan");
                        $arrBarang = [];
                        while ($b = $barangResult->fetch_assoc()) {
                            $arrBarang[] = $b;
                        }
                        echo json_encode($arrBarang);
                        ?>;

    function tambahBarang() {
        const container = document.getElementById("barang-container");
        const row = document.createElement("div");
        row.classList.add("row", "mb-3");

        const selectedSupplier = document.getElementById('selectSupplier').value;

        // Filter barang berdasarkan supplier langsung
        const filteredBarang = barangData.filter(b => b.id_supplier == selectedSupplier);

        // Buat options tanpa optgroup
        let optionsHtml = '<option value="">-- Pilih Barang --</option>';
        filteredBarang.forEach(b => {
            optionsHtml += `<option value="${b.id_barang}" data-stok="${b.stok}">${b.nama_barang} (${b.satuan})</option>`;
        });

        row.innerHTML = `
            <div class="col-md-3">
                <label>Barang</label>
                <select name="id_barang[]" class="form-control barang-select" required onchange="updateStok(this)">
                    ${optionsHtml}
                </select>
            </div>
            <div class="col-md-2">
                <label>Stok Saat Ini</label>
                <input type="number" class="form-control stok-saat-ini" readonly>
            </div>
            <div class="col-md-2">
                <label>Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control jumlah-input" required min="1" oninput="hitungTotalStok(this)">
            </div>
            <div class="col-md-2">
                <label>Total Stok</label>
                <input type="number" class="form-control total-stok" readonly>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBarang(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;

        container.appendChild(row);
    }

    function hapusBarang(btn) {
        btn.closest('.row').remove();
    }

    function updateStok(selectEl) {
        const stok = selectEl.options[selectEl.selectedIndex].getAttribute('data-stok') || 0;
        const row = selectEl.closest('.row');
        row.querySelector('.stok-saat-ini').value = stok;
        row.querySelector('.jumlah-input').value = '';
        row.querySelector('.total-stok').value = stok;
    }

    function hitungTotalStok(inputEl) {
        const row = inputEl.closest('.row');
        const stokSaatIni = parseInt(row.querySelector('.stok-saat-ini').value) || 0;
        const jumlah = parseInt(inputEl.value) || 0;
        row.querySelector('.total-stok').value = stokSaatIni + jumlah;
    }

    function filterBarangBySupplier() {
        const supplierId = document.getElementById('selectSupplier').value;
        const container = document.getElementById('barang-container');
        container.innerHTML = ''; // Kosongkan semua baris

        if (supplierId) {
            tambahBarang();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Tidak otomatis tambah baris sebelum supplier dipilih
    });
</script>