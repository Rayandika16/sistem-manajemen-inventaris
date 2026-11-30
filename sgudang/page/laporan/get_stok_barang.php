<?php
require_once __DIR__ . '/../../../config/config.php';

if (!isset($pdo) || !$pdo) {
    echo json_encode(['error' => 'Koneksi database PDO gagal']);
    exit();
}

// Ambil parameter tanggal
$tanggal_dari = $_GET['tanggal_dari'] ?? '';
$tanggal_sampai = $_GET['tanggal_sampai'] ?? '';

// Validasi input
if (empty($tanggal_dari) || empty($tanggal_sampai)) {
    echo json_encode(['error' => 'Tanggal dari dan tanggal sampai harus diisi']);
    exit();
}

try {
    // Query untuk mengambil semua barang dan menghitung stok
    $query = "
        SELECT 
            db.id_barang,
            db.nama_barang,
            s.satuan,
            
            -- Stok Awal: Total masuk sampai tanggal dari - Total keluar sampai tanggal dari
            (
                COALESCE(masuk_sampai_dari.total_masuk, 0) - 
                COALESCE(keluar_sampai_dari.total_keluar, 0)
            ) AS stok_awal,
            
            -- Stok Masuk dalam periode yang dipilih
            COALESCE(masuk_periode.total_masuk, 0) AS stok_masuk,
            
            -- Stok Keluar dalam periode yang dipilih
            COALESCE(keluar_periode.total_keluar, 0) AS stok_keluar,
            
            -- Stok Akhir = Stok Awal + Stok Masuk - Stok Keluar
            (
                (COALESCE(masuk_sampai_dari.total_masuk, 0) - COALESCE(keluar_sampai_dari.total_keluar, 0)) + 
                COALESCE(masuk_periode.total_masuk, 0) - 
                COALESCE(keluar_periode.total_keluar, 0)
            ) AS stok_akhir
            
        FROM databarang db
        LEFT JOIN satuan s ON db.id_satuan = s.id_satuan
        
        -- Total barang masuk dari awal sampai tanggal dari (untuk stok awal)
        LEFT JOIN (
            SELECT 
                id_barang, 
                SUM(jumlah) as total_masuk
            FROM barangmasuk 
            WHERE tanggal_masuk < :tanggal_dari
            AND status = 'diterima'
            GROUP BY id_barang
        ) masuk_sampai_dari ON db.id_barang = masuk_sampai_dari.id_barang
        
        -- Total barang keluar dari awal sampai tanggal dari (untuk stok awal)
        LEFT JOIN (
            SELECT 
                id_barang, 
                SUM(jumlah) as total_keluar
            FROM barangkeluar 
            WHERE tanggal_keluar < :tanggal_dari
            AND status = 'diterima'
            GROUP BY id_barang
        ) keluar_sampai_dari ON db.id_barang = keluar_sampai_dari.id_barang
        
        -- Barang masuk dalam periode yang dipilih
        LEFT JOIN (
            SELECT 
                id_barang, 
                SUM(jumlah) as total_masuk
            FROM barangmasuk 
            WHERE tanggal_masuk BETWEEN :tanggal_dari AND :tanggal_sampai
            AND status = 'diterima'
            GROUP BY id_barang
        ) masuk_periode ON db.id_barang = masuk_periode.id_barang
        
        -- Barang keluar dalam periode yang dipilih
        LEFT JOIN (
            SELECT 
                id_barang, 
                SUM(jumlah) as total_keluar
            FROM barangkeluar 
            WHERE tanggal_keluar BETWEEN :tanggal_dari AND :tanggal_sampai
            AND status = 'diterima'
            GROUP BY id_barang
        ) keluar_periode ON db.id_barang = keluar_periode.id_barang
        
        ORDER BY db.nama_barang ASC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':tanggal_dari', $tanggal_dari);
    $stmt->bindParam(':tanggal_sampai', $tanggal_sampai);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format hasil untuk JSON
    $data = [];
    foreach ($results as $row) {
        $data[] = [
            'id_barang' => $row['id_barang'],
            'nama_barang' => $row['nama_barang'],
            'satuan' => $row['satuan'],
            'stok_awal' => (int)$row['stok_awal'],
            'stok_masuk' => (int)$row['stok_masuk'],
            'stok_keluar' => (int)$row['stok_keluar'],
            'stok_akhir' => (int)$row['stok_akhir']
        ];
    }

    // Set header untuk JSON
    header('Content-Type: application/json');
    echo json_encode($data);
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query failed: ' . $e->getMessage()]);
}
