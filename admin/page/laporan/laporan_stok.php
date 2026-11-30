<style>
    #dataTable th,
    #dataTable td {
        text-align: center;
        vertical-align: middle !important;
    }
</style>

<div class="container-fluid">
    <div class="bg-dashboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-file"></i> Laporan Stok Barang</h1>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Data Stok
        </div>
        <div class="card-body shadow-sm">
            <div class="row">
                <div class="col-md-6">
                    <label for="tanggal_dari">Tanggal Dari:</label>
                    <input type="date" id="tanggal_dari" class="form-control mb-3" style="width: 250px;">

                    <label for="tanggal_sampai">Tanggal Sampai:</label>
                    <input type="date" id="tanggal_sampai" class="form-control mb-3" style="width: 250px;">

                    <button id="tampilkanBtn" class="btn btn-primary btn-sm">Tampilkan</button>
                    <button class="btn btn-secondary btn-sm" onclick="customPrint()">Cetak</button>
                    <p id="hasilTampil" class="mt-2"></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Stok Awal</th>
                            <th>Stok Masuk</th>
                            <th>Stok Keluar</th>
                            <th>Stok Akhir</th>
                        </tr>
                    </thead>
                    <tbody id="dataRows">
                        <!-- Data akan dimuat di sini -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Set tanggal default
        const today = new Date();
        const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);

        document.getElementById('tanggal_dari').value = formatDate(firstDayOfMonth);
        document.getElementById('tanggal_sampai').value = formatDate(today);

        const tampilkanBtn = document.getElementById("tampilkanBtn");

        tampilkanBtn.addEventListener("click", () => {
            const tanggalDari = document.getElementById("tanggal_dari").value;
            const tanggalSampai = document.getElementById("tanggal_sampai").value;

            if (!tanggalDari || !tanggalSampai) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Lengkap',
                    text: 'Mohon pilih tanggal dari dan tanggal sampai.',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            // Validasi tanggal
            if (new Date(tanggalDari) > new Date(tanggalSampai)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal Tidak Valid',
                    text: 'Tanggal dari tidak boleh lebih besar dari tanggal sampai.',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            const tampilText = `Menampilkan data stok dari: ${formatDateDisplay(tanggalDari)} sampai ${formatDateDisplay(tanggalSampai)}`;
            document.getElementById("hasilTampil").innerText = tampilText;

            Swal.fire({
                icon: 'success',
                title: 'Data Ditampilkan',
                text: tampilText,
                timer: 2000,
                showConfirmButton: false
            });

            fetch(`page/laporan/get_stok_barang.php?tanggal_dari=${tanggalDari}&tanggal_sampai=${tanggalSampai}`)
                .then(response => response.json())
                .then(data => {
                    const dataRows = document.getElementById("dataRows");

                    if (data.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Kosong',
                            text: 'Tidak ada data stok untuk rentang tanggal ini.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        dataRows.innerHTML = '';
                        return;
                    }

                    let rows = '';
                    let no = 1;

                    data.forEach(item => {
                        rows += `
                        <tr>
                            <td>${no++}</td>
                            <td>${item.nama_barang || '-'}</td>
                            <td>${item.satuan || '-'}</td>
                            <td>${item.stok_awal || 0}</td>
                            <td>${item.stok_masuk || 0}</td>
                            <td>${item.stok_keluar || 0}</td>
                            <td>${item.stok_akhir || 0}</td>
                        </tr>
                    `;
                    });

                    dataRows.innerHTML = rows;
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    alert('Terjadi kesalahan saat mengambil data.');
                });
        });
    });

    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    function formatDateDisplay(dateString) {
        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        return date.toLocaleDateString('id-ID', options);
    }

    function customPrint() {
        const tanggalDari = document.getElementById("tanggal_dari").value;
        const tanggalSampai = document.getElementById("tanggal_sampai").value;

        if (!tanggalDari || !tanggalSampai) {
            alert('Mohon pilih tanggal dari dan tanggal sampai terlebih dahulu.');
            return;
        }

        const judulLaporan = `Laporan Stok Barang - ${formatDateDisplay(tanggalDari)} s/d ${formatDateDisplay(tanggalSampai)}`;
        const table = document.getElementById("dataTable").outerHTML;
        const logoURL = "../assets/img/logo.png";

        const printWindow = window.open('', '', 'height=800,width=1200');
        printWindow.document.write(`
        <html>
        <head>
            <title>${judulLaporan}</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
            <style>
                body { padding: 30px; font-family: Arial, sans-serif; }
                .kop { text-align: center; margin-bottom: 20px; }
                .kop img { max-width: 80px; display: block; margin: 0 auto 10px; }
                .kop h1 { font-size: 20px; margin: 0; font-weight: bold; }
                .kop h2 { font-size: 16px; margin: 0; font-weight: normal; }
                table { width: 100%; border-collapse: collapse; margin-top: 30px; }
                th, td { text-align: center; vertical-align: middle !important; border: 1px solid #ddd; padding: 6px; font-size: 12px; }
                th { background-color: #f8f9fa; }
            </style>
        </head>
        <body>
            <div class="kop">
                <img src="${logoURL}" alt="Logo">
                <h1>Inventori Hamparan Artha Citra</h1>
                <h2>${judulLaporan}</h2>
            </div>
            ${table}
        </body>
        </html>
    `);

        printWindow.document.close();
        printWindow.focus();
        printWindow.onload = function() {
            printWindow.print();
            printWindow.close();
        };
    }
</script>