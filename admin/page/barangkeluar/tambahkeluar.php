<?php
if (isset($_POST['simpan_keluar'])) {
    $kode_keluar = mysqli_real_escape_string($conn, $_POST['kode_keluar']);
    $id_barangs  = $_POST['id_barang'] ?? [];
    $jumlahs     = $_POST['jumlah'] ?? [];
    $tanggal     = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');
    $status      = 'pending';

    // 1. Cegah submit jika tidak ada baris barang sama sekali
    if (empty($id_barangs)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Minimal harus ada 1 barang keluar yang dipilih.'
            });
        </script>";
    } else {
        // 2. Gabungkan total keluar per id_barang (anti duplikat baris)
        $total_per_barang = [];
        $input_valid = true;

        foreach ($id_barangs as $i => $id_barang) {
            $id_barang = (int) $id_barang;
            $jumlah    = (int) ($jumlahs[$i] ?? 0);

            if ($id_barang <= 0 || $jumlah <= 0) {
                $input_valid = false;
                break;
            }

            $total_per_barang[$id_barang] = ($total_per_barang[$id_barang] ?? 0) + $jumlah;
        }

        // 3. Validasi stok ke database berdasarkan total akumulasi
        $stok_cukup  = true;
        $pesan_error = '';

        if (!$input_valid) {
            $stok_cukup  = false;
            $pesan_error = 'Pastikan semua barang sudah dipilih dan jumlah keluar minimal 1.';
        } else {
            foreach ($total_per_barang as $id_barang => $total_keluar) {
                $qStok = $conn->query("SELECT nama_barang, stok FROM databarang WHERE id_barang = '$id_barang'");
                $dataBarang = $qStok->fetch_assoc();

                if (!$dataBarang || $total_keluar > (int)$dataBarang['stok']) {
                    $stok_cukup  = false;
                    $nama        = $dataBarang['nama_barang'] ?? 'Barang';
                    $sisa        = $dataBarang['stok'] ?? 0;
                    $pesan_error = "Stok $nama tidak mencukupi (Stok tersedia: $sisa, Total diminta: $total_keluar).";
                    break;
                }
            }
        }

        // 4. Jika semua aman, baru simpan ke database
        if (!$stok_cukup) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Transaksi Ditolak!',
                    text: " . json_encode($pesan_error) . "
                });
            </script>";
        } else {
            foreach ($id_barangs as $i => $id_barang) {
                $id_barang = (int) $id_barang;
                $jumlah    = (int) $jumlahs[$i];

                $conn->query("INSERT INTO barangkeluar (kode_keluar, id_barang, jumlah, tanggal_keluar, keterangan, status)
                              VALUES ('$kode_keluar', '$id_barang', '$jumlah', '$tanggal', '$keterangan', '$status')");

                // Update stok
            }

            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data barang keluar berhasil disimpan.',
                }).then(() => {
                    window.location.href = '?page=barangkeluar';
                });
            </script>";
        }
    }
}
?>

<!-- Modal Tambah Barang Keluar -->
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form method="POST" id="formBarangKeluar">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang Keluar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-row">
                        <?php
                        $tanggal_hari_ini = date('Ymd');
                        $prefix = "TRK-$tanggal_hari_ini";
                        $cekKode = $conn->query("SELECT kode_keluar FROM barangkeluar 
                            WHERE kode_keluar LIKE '$prefix%' 
                            ORDER BY kode_keluar DESC LIMIT 1");

                        if ($cekKode->num_rows > 0) {
                            $lastKode = $cekKode->fetch_assoc()['kode_keluar'];
                            $lastUrutan = (int)substr($lastKode, -3);
                            $nextUrutan = $lastUrutan + 1;
                        } else {
                            $nextUrutan = 1;
                        }

                        $kode = $prefix . "-" . str_pad($nextUrutan, 3, "0", STR_PAD_LEFT);
                        ?>
                        <div class="form-group col-md-4">
                            <label>Kode Transaksi</label>
                            <input type="text" name="kode_keluar" class="form-control" value="<?= $kode ?>" readonly required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Jenis Barang</label>
                            <select name="id_jenis" id="selectJenis" class="form-control" required onchange="filterBarangByJenis()">
                                <option value="">-- Pilih Jenis Barang --</option>
                                <?php
                                $jenis = $conn->query("SELECT * FROM jenisbarang ORDER BY nama_jenis ASC");
                                while ($j = $jenis->fetch_assoc()) {
                                    echo "<option value='{$j['id_jenis']}'>{$j['nama_jenis']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Tanggal Keluar</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                    </div>

                    <hr>
                    <div id="barang-keluar-container"></div>
                    <button type="button" class="btn btn-success btn-sm mb-3" onclick="tambahBarangKeluar()">+ Tambah Barang</button>

                    <div class="form-group">
                        <label>Keterangan (opsional)</label>
                        <textarea name="keterangan" class="form-control" placeholder="Keterangan umum transaksi"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_keluar" id="btnSimpanKeluar" class="btn btn-primary" disabled>Simpan Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const barangData = <?php
                        $barangResult = $conn->query("SELECT databarang.*, satuan.satuan FROM databarang 
            JOIN satuan ON databarang.id_satuan = satuan.id_satuan");
                        $arrBarang = [];
                        while ($b = $barangResult->fetch_assoc()) {
                            $arrBarang[] = $b;
                        }
                        echo json_encode($arrBarang);
                        ?>;

    function tambahBarangKeluar() {
        const selectedJenis = document.getElementById('selectJenis').value;
        if (!selectedJenis) {
            Swal.fire({
                icon: 'warning',
                title: 'Jenis Barang Belum Dipilih',
                text: 'Pilih jenis barang terlebih dahulu.',
            });
            return;
        }

        const container = document.getElementById("barang-keluar-container");
        const row = document.createElement("div");
        row.classList.add("row", "mb-3", "item-row");

        const filteredBarang = barangData.filter(b => b.id_jenis == selectedJenis);

        let optionsHtml = '<option value="">-- Pilih Barang --</option>';
        filteredBarang.forEach(b => {
            const labelBase = `${b.nama_barang} (${b.satuan})`;
            const disabledAttr = parseInt(b.stok) <= 0 ? 'disabled' : '';
            const labelFinal = parseInt(b.stok) <= 0 ? `${labelBase} - Stok Habis` : labelBase;

            optionsHtml += `<option value="${b.id_barang}" data-stok="${b.stok}" data-label="${labelBase}" ${disabledAttr}>
                ${labelFinal}
            </option>`;
        });

        row.innerHTML = `
            <div class="col-md-3">
                <label>Barang</label>
                <select name="id_barang[]" class="form-control barang-select" required onchange="updateStokKeluar(this)">
                    ${optionsHtml}
                </select>
            </div>
            <div class="col-md-2">
                <label>Stok Saat Ini</label>
                <input type="number" class="form-control stok-saat-ini" readonly>
            </div>
            <div class="col-md-2">
                <label>Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control jumlah-input" required min="1" oninput="hitungSisaStok(this)">
            </div>
            <div class="col-md-2">
                <label>Sisa Stok</label>
                <input type="number" class="form-control sisa-stok" readonly>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBarangKeluar(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(row);

        refreshOpsiBarang();
        validasiSemuaBaris();
    }

    function hapusBarangKeluar(btn) {
        btn.closest('.item-row').remove();
        refreshOpsiBarang();
        validasiSemuaBaris();
    }

    function updateStokKeluar(selectEl) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const stok = selectedOption ? (selectedOption.getAttribute('data-stok') || 0) : 0;
        const row = selectEl.closest('.item-row');

        row.querySelector('.stok-saat-ini').value = selectEl.value ? stok : '';
        row.querySelector('.jumlah-input').value = '';
        row.querySelector('.sisa-stok').value = selectEl.value ? stok : '';

        refreshOpsiBarang();
        validasiSemuaBaris();
    }

    function hitungSisaStok(inputEl) {
        const row = inputEl.closest('.item-row');
        const stokSaatIni = parseInt(row.querySelector('.stok-saat-ini').value) || 0;
        const jumlah = parseInt(inputEl.value) || 0;

        if (jumlah > stokSaatIni) {
            Swal.fire({
                icon: 'warning',
                title: 'Jumlah Melebihi Stok',
                text: 'Jumlah tidak boleh melebihi stok tersedia.',
            });
            inputEl.value = stokSaatIni;
        }

        validasiSemuaBaris();
    }

    // Mencegah barang yang sama dipilih dua kali di baris berbeda
    function refreshOpsiBarang() {
        const selects = document.querySelectorAll('.barang-select');
        const selectedIds = Array.from(selects)
            .map(s => s.value)
            .filter(val => val !== '');

        selects.forEach(select => {
            const currentVal = select.value;
            Array.from(select.options).forEach(opt => {
                if (!opt.value) return;

                const stok = parseInt(opt.getAttribute('data-stok')) || 0;
                const baseLabel = opt.getAttribute('data-label') || opt.textContent;

                if (stok <= 0) {
                    opt.disabled = true;
                    opt.textContent = `${baseLabel} - Stok Habis`;
                } else if (selectedIds.includes(opt.value) && opt.value !== currentVal) {
                    opt.disabled = true;
                    opt.textContent = `${baseLabel} (Sudah dipilih)`;
                } else {
                    opt.disabled = false;
                    opt.textContent = baseLabel;
                }
            });
        });
    }

    // Hitung akumulasi sisa stok lintas baris & kunci tombol submit jika tidak valid/minus
    function validasiSemuaBaris() {
        const rows = document.querySelectorAll('#barang-keluar-container .item-row');
        const btnSimpan = document.getElementById('btnSimpanKeluar');
        const akumulasiKeluar = {};
        let semuaValid = rows.length > 0;

        rows.forEach(row => {
            const selectEl = row.querySelector('.barang-select');
            const stokInput = row.querySelector('.stok-saat-ini');
            const jumlahInput = row.querySelector('.jumlah-input');
            const sisaInput = row.querySelector('.sisa-stok');

            const idBarang = selectEl.value;
            const stokAsli = parseInt(stokInput.value) || 0;
            const rawJumlah = jumlahInput.value;
            const jumlah = parseInt(rawJumlah) || 0;

            if (!idBarang) {
                semuaValid = false;
                return;
            }

            const sudahDipakai = akumulasiKeluar[idBarang] || 0;
            const sisaAktual = stokAsli - sudahDipakai - jumlah;
            akumulasiKeluar[idBarang] = sudahDipakai + jumlah;

            sisaInput.value = sisaAktual;

            const barisMinusAtauNol = (rawJumlah !== '' && jumlah <= 0) || sisaAktual < 0;

            if (barisMinusAtauNol) {
                jumlahInput.classList.add('is-invalid');
                sisaInput.classList.add('is-invalid', 'text-danger', 'font-weight-bold');
                semuaValid = false;
            } else {
                jumlahInput.classList.remove('is-invalid');
                sisaInput.classList.remove('is-invalid', 'text-danger', 'font-weight-bold');
                if (rawJumlah === '') {
                    semuaValid = false;
                }
            }
        });

        btnSimpan.disabled = !semuaValid;
        return semuaValid;
    }

    function filterBarangByJenis() {
        document.getElementById('barang-keluar-container').innerHTML = '';
        tambahBarangKeluar();
    }

    // Pengaman terakhir saat form di-submit (klik tombol atau tekan Enter)
    document.getElementById('formBarangKeluar').addEventListener('submit', function(e) {
        if (!validasiSemuaBaris()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Tidak Dapat Menyimpan',
                text: 'Pastikan minimal ada 1 barang, semua kolom jumlah terisi minimal 1, dan sisa stok tidak minus.'
            });
        }
    });
</script>