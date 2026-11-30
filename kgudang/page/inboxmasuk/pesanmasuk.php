<?php
if (!isset($conn)) { require_once __DIR__ . '/../../../config/config.php'; }

// Terima barang masuk
if (isset($_GET['diterima'])) {
    $ids = explode(',', $_GET['diterima']);
    foreach ($ids as $id) {
        $id = (int)$id;
        $result = $conn->query("SELECT id_barang, jumlah FROM barangmasuk WHERE id_masuk = $id AND status = 'pending'");
        if ($result && $result->num_rows > 0) {
            $item = $result->fetch_assoc();
            $conn->query("UPDATE barangmasuk SET status = 'diterima' WHERE id_masuk = $id");
            $conn->query("UPDATE databarang SET stok = stok + {$item['jumlah']} WHERE id_barang = {$item['id_barang']}");
        }
    }
    header("Location: ../../index.php?page=inboxmasuk");
    exit;
}

// Tolak barang masuk
if (isset($_GET['ditolak'])) {
    $ids = explode(',', $_GET['ditolak']);
    foreach ($ids as $id) {
        $id = (int)$id;
        $result = $conn->query("SELECT id_masuk FROM barangmasuk WHERE id_masuk = $id AND status = 'pending'");
        if ($result && $result->num_rows > 0) {
            $conn->query("UPDATE barangmasuk SET status = 'ditolak' WHERE id_masuk = $id");
        }
    }
    header("Location: ../../index.php?page=inboxmasuk");
    exit;
}
?>

<div class="container-fluid">
    <div class="bg-dashboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-database"></i>Permintaan Barang Masuk</h1>
        <button onclick="terimaSemua()" class="btn btn-success btn-sm mb-3">✅ Terima Semua</button>
    </div>

    <div id="inbox-container"></div>
</div>

<script>
    function loadInbox() {
        fetch("page/inboxmasuk/get_pending.php")
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById("inbox-container");
                container.innerHTML = "";

                if (data.length === 0) {
                    container.innerHTML = `<div class="alert alert-info">Tidak ada permintaan baru untuk barang masuk.</div>`;
                    return;
                }

                data.forEach(item => {
                    const card = document.createElement("div");
                    card.className = "card mb-3 shadow";

                    const itemTable = createItemTable(item.nama_barang, item.jumlah);

                    card.innerHTML = `
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">Kode Transaksi: <strong>${item.kode_masuk}</strong></h5>
                                    <p class="card-text mb-1">Tanggal Masuk: ${item.tanggal_masuk}</p>
                                    <p class="card-text mb-1">Supplier: ${item.nama_supplier}</p>
                                    <p class="card-text mb-2">Keterangan: ${item.keterangan}</p>
                                    <a href="page/inboxmasuk/pesanmasuk.php?diterima=${item.id_masuk}" class="btn btn-success btn-sm mr-2">✅ Terima</a>
                                    <a href="page/inboxmasuk/pesanmasuk.php?ditolak=${item.id_masuk}" class="btn btn-danger btn-sm">❌ Tolak</a>
                                </div>
                                <div class="col-md-6">
                                    ${itemTable}
                                </div>
                            </div>
                        </div>
                    `;
                    container.appendChild(card);
                });
            });
    }

    function createItemTable(namaBarangStr, jumlahStr) {
        const namaBarang = namaBarangStr.split(",");
        const jumlah = jumlahStr.split(",");
        let table = `
            <table class="table table-sm table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Nama Barang</th>
                        <th class="text-center">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
        `;

        for (let i = 0; i < namaBarang.length; i++) {
            table += `
                <tr>
                    <td>${namaBarang[i]}</td>
                    <td class="text-center">${jumlah[i]}</td>
                </tr>
            `;
        }

        table += `
                </tbody>
            </table>
        `;

        return table;
    }

    function terimaSemua() {
        Swal.fire({
            title: "Yakin ingin menyetujui semua barang masuk?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Terima Semua"
        }).then((result) => {
            if (result.isConfirmed) {
                fetch("page/inboxmasuk/terima_semua.php")
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Semua barang berhasil diterima.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            loadInbox();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: result.message || 'Terjadi kesalahan.'
                            });
                        }
                    }).catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan!',
                            text: 'Tidak dapat terhubung ke server.'
                        });
                    });
            }
        });
    }

    loadInbox();
    setInterval(loadInbox, 5000);
</script>