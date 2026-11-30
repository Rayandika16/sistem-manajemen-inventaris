<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk cek status dan jumlah
    $result = $conn->query("SELECT * FROM barangkeluar WHERE id_keluar = '$id'");

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $jumlah = $data['jumlah'];
        $id_barang = $data['id_barang'];
        $status = strtolower($data['status']); // ambil status dan buat lowercase

        // Hapus data barangkeluar
        $conn->query("DELETE FROM barangkeluar WHERE id_keluar = '$id'");

        // Tambah stok hanya jika status = diterima
        if ($status === 'diterima') {
            $conn->query("UPDATE databarang SET stok = stok + $jumlah WHERE id_barang = '$id_barang'");
        }

        // Tampilkan SweetAlert sukses
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data berhasil dihapus dan stok diperbarui.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?page=barangkeluar';
        });
        </script>";
    } else {
        // Tampilkan SweetAlert gagal
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            title: 'Gagal!',
            text: 'Data tidak ditemukan.',
            icon: 'error',
            confirmButtonText: 'Kembali'
        }).then(() => {
            window.location.href = '?page=barangkeluar';
        });
        </script>";
    }
}
