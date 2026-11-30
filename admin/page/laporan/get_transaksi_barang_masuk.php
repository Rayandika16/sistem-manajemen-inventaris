<?php
include '../../../koneksi.php'; // Pastikan koneksi database sudah benar

$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : 'all';
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : 'all';

// Query dasar
$sql = "SELECT 
            bm.kode_masuk, 
            db.nama_barang, 
            bm.jumlah, 
            s.satuan, 
            sup.nama_supplier, 
            bm.tanggal_masuk, 
            bm.keterangan
        FROM barangmasuk bm
        JOIN databarang db ON bm.id_barang = db.id_barang
        JOIN satuan s ON db.id_satuan = s.id_satuan
        JOIN supplier sup ON bm.id_supplier = sup.id_supplier";

$filters = ["bm.status = 'diterima'"]; // Hanya data yang sudah di-ACC

if ($tanggal_dari != 'all' && $tanggal_sampai != 'all') {
    $filters[] = "DATE(bm.tanggal_masuk) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
}

if (!empty($filters)) {
    $sql .= " WHERE " . implode(' AND ', $filters);
}

$sql .= " ORDER BY bm.kode_masuk ASC, bm.tanggal_masuk ASC";

$result = $conn->query($sql);

$data = [];
$current_kode_masuk = null;
$current_data = [];

while ($row = $result->fetch_assoc()) {
    if ($row['kode_masuk'] !== $current_kode_masuk) {
        if ($current_kode_masuk !== null) {
            $data[] = $current_data;
        }

        $current_kode_masuk = $row['kode_masuk'];
        $current_data = [
            'kode_masuk' => $row['kode_masuk'],
            'items' => []
        ];
    }

    $current_data['items'][] = [
        'nama_barang' => $row['nama_barang'],
        'jumlah' => $row['jumlah'],
        'satuan' => $row['satuan'],
        'nama_supplier' => $row['nama_supplier'],
        'tanggal_masuk' => $row['tanggal_masuk'],
        'keterangan' => $row['keterangan']
    ];
}

if ($current_data) {
    $data[] = $current_data;
}

header('Content-Type: application/json');
echo json_encode($data);
