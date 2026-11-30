<?php
if (!isset($conn)) { require_once __DIR__ . '/../../../config/config.php'; }

$query = "SELECT id_masuk, id_barang, jumlah FROM barangmasuk WHERE status = 'pending'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id_masuk = $row['id_masuk'];
        $id_barang = $row['id_barang'];
        $jumlah = $row['jumlah'];

        // Update status barangmasuk
        $conn->query("UPDATE barangmasuk SET status = 'diterima' WHERE id_masuk = $id_masuk");

        // Tambah stok barang
        $conn->query("UPDATE databarang SET stok = stok + $jumlah WHERE id_barang = $id_barang");
    }

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Tidak ada data pending']);
}
