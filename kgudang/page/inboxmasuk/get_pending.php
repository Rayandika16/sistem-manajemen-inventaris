<?php
if (!isset($conn)) { require_once __DIR__ . '/../../../config/config.php'; }

// Ambil data barang yang statusnya 'pending' dan mengelompokkan berdasarkan kode transaksi
$result = $conn->query("
    SELECT 
        bm.kode_masuk, 
        GROUP_CONCAT(db.nama_barang ORDER BY db.nama_barang) AS nama_barang, 
        GROUP_CONCAT(bm.jumlah ORDER BY db.nama_barang) AS jumlah, 
        bm.tanggal_masuk, 
        s.nama_supplier,
        GROUP_CONCAT(bm.id_masuk ORDER BY db.nama_barang) AS id_masuk,
        GROUP_CONCAT(bm.keterangan ORDER BY db.nama_barang) AS keterangan
    FROM barangmasuk bm
    JOIN databarang db ON bm.id_barang = db.id_barang
    JOIN supplier s ON bm.id_supplier = s.id_supplier
    WHERE bm.status = 'pending'
    GROUP BY bm.kode_masuk
    ORDER BY bm.id_masuk DESC
");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
