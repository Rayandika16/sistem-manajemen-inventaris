<?php
require_once __DIR__ . '/../config/config.php';

// Array untuk menyimpan data notifikasi
$items = [];
$count = 0;

// Ambil notifikasi dari barang masuk (status pending)
$sqlMasuk = "
    SELECT bm.id_masuk AS id, bm.tanggal_masuk AS tanggal, db.nama_barang, bm.jumlah, 'masuk' AS jenis
    FROM barangmasuk bm
    JOIN databarang db ON bm.id_barang = db.id_barang
    WHERE bm.status = 'pending'
";

// Ambil notifikasi dari barang keluar (status pending)
$sqlKeluar = "
    SELECT bk.id_keluar AS id, bk.tanggal_keluar AS tanggal, db.nama_barang, bk.jumlah, 'keluar' AS jenis
    FROM barangkeluar bk
    JOIN databarang db ON bk.id_barang = db.id_barang
    WHERE bk.status = 'pending'
";

// Eksekusi dan gabungkan hasilnya
$resultMasuk = $conn->query($sqlMasuk);
$resultKeluar = $conn->query($sqlKeluar);

// Gabungkan hasil query barang masuk
if ($resultMasuk) {
    while ($row = $resultMasuk->fetch_assoc()) {
        $items[] = [
            'id'       => $row['id'],
            'tanggal'  => $row['tanggal'],
            'nama_barang' => $row['nama_barang'],
            'jumlah'   => $row['jumlah'],
            'jenis'    => $row['jenis']
        ];
        $count++;
    }
}

// Gabungkan hasil query barang keluar
if ($resultKeluar) {
    while ($row = $resultKeluar->fetch_assoc()) {
        $items[] = [
            'id'       => $row['id'],
            'tanggal'  => $row['tanggal'],
            'nama_barang' => $row['nama_barang'],
            'jumlah'   => $row['jumlah'],
            'jenis'    => $row['jenis']
        ];
        $count++;
    }
}

// Urutkan array berdasarkan tanggal DESC
usort($items, function ($a, $b) {
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});

// Batasi ke 5 notifikasi terbaru
$items = array_slice($items, 0, 5);

// Format tanggal
foreach ($items as &$item) {
    $item['tanggal'] = date('d-m-Y', strtotime($item['tanggal']));
}

$response = [
    'count' => $count,
    'items' => $items
];

// Keluarkan JSON
header('Content-Type: application/json');
echo json_encode($response);
