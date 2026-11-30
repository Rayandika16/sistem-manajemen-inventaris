# Sistem Inventori - PT Hamparan Artha Citra (HAC)

Aplikasi web manajemen inventori berbasis **PHP Native**, **MySQL**, **Bootstrap 4**, dan **SweetAlert2**. Sistem ini mengelola stok barang, transaksi barang masuk & keluar, alur persetujuan (approval) permintaan barang, serta pencetakan laporan secara multi-role.

---

## 🚀 Fitur Utama
- **Multi-Role Authentication**: Mendukung 4 peran (`admin`, `owner`, `head`, `staff`) dengan otorisasi per halaman.
- **Master Data**: Manajemen Data Barang, Jenis Barang, Satuan, Data Supplier, dan Data User.
- **Transaksi Real-Time**:
  - **Barang Masuk**: Kode transaksi otomatis (`TRM-YYYYMMDD-XXX`), pilih supplier, input multi-barang, hitung total stok.
  - **Barang Keluar**: Kode transaksi otomatis (`TRK-YYYYMMDD-XXX`), filter berdasarkan jenis barang, validasi otomatis agar jumlah keluar tidak melebihi stok tersedia.
- **Approval System (Inbox Notifikasi)**: Permintaan barang masuk/keluar berstatus awal `pending` dan diproses oleh Admin / Kepala Gudang (`diterima` atau `ditolak`), lengkap dengan fitur **Terima Semua**.
- **Laporan & Cetak**: Filter berdasarkan rentang tanggal dan cetak laporan dengan kop surat resmi untuk Barang Masuk, Barang Keluar, dan Laporan Stok.
- **Monitoring Stok Minimum**: Dashboard menampilkan status stok (`Barang Habis`, `Barang Hampir Habis`, `Tersedia`).

---

## 👥 Hak Akses (Role)

| Role | Dashboard | Master Data | Transaksi | Approval Inbox | Laporan | Data User |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| **Admin** (`admin`) | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Kepala Gudang** (`head`) | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Staff Gudang** (`staff`) | ✅ | ❌ | ✅ | ❌ | ✅ | ❌ |
| **Owner** (`owner`) | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ |

---

## 🖥️ Deskripsi Tampilan Antarmuka

1. **Splash Screen (`index.php`)**: Halaman pembuka animasi logo dan progress bar sebelum otomatis diarahkan ke halaman login.
2. **Halaman Login (`login.php`)**: Form login dengan input `Username`, `Kata Sandi`, dan pilihan `Pilih Peran` (`Admin`, `Owner`, `Kepala Gudang`, `Staff Gudang`), dilengkapi notifikasi error SweetAlert2.
3. **Dashboard (`home.php`)**: Menampilkan 3 kartu ringkasan jumlah (**Data Barang**, **Jenis Barang**, **Satuan**) serta tabel status stok barang diurutkan dari stok terkecil.
4. **Navbar & Sidebar**: Navigasi responsif SB Admin lengkap dengan ikon notifikasi real-time (lonceng) untuk Admin & Kepala Gudang, serta tombol **Logout**.
5. **Tabel & Modal CRUD**: Seluruh halaman master dan transaksi menggunakan DataTables (pencarian, sorting, pagination) dengan modal popup untuk tambah/edit data dan SweetAlert2 untuk konfirmasi hapus.

---

## 🛠️ Instalasi & Menjalankan

1. **Letakkan Project** di folder web server (misal: `C:\xampp\htdocs\hamparan`).
2. **Import Database**:
   - Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
   - Buka **phpMyAdmin** (`http://localhost/phpmyadmin/`).
   - Buat database baru bernama **`db_hac`**.
   - Import file **`db_hac.sql`** yang ada di root project.
3. **Konfigurasi Koneksi**:
   - Pengaturan koneksi berada di `config/config.php`.
   - Secara default terhubung ke `localhost`, user `root`, tanpa password, database `db_hac` (mendukung environment variable `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`; lihat `.env.example`).
4. **Buka Aplikasi**:
   Akses melalui browser: `http://localhost/hamparan/`

---

## 📖 Cara Pemakaian

### 1. Login
1. Buka `http://localhost/hamparan/login.php`.
2. Masukkan **Username**, **Kata Sandi**, dan pilih **Peran** yang sesuai.
3. Klik **Masuk**.

Contoh akun login **Admin**:
- **Username**: `rayan`
- **Password**: `rayan`
- **Role**: `Admin`

### 2. Transaksi Barang Masuk & Keluar (Staff Gudang / Admin)
1. Buka menu **Transaksi -> Barang Masuk** atau **Barang Keluar**.
2. Klik **Tambah Barang Masuk** / **Tambah Barang Keluar**.
3. Lengkapi data transaksi dan klik **+ Tambah Barang** untuk menambah baris barang.
4. Klik **Simpan Semua**. Transaksi akan masuk dengan status `pending`.

### 3. Persetujuan Permintaan (Kepala Gudang / Admin)
1. Buka menu **Notifikasi -> Permintaan Barang Masuk** atau **Permintaan Barang Keluar** (atau klik ikon lonceng di kanan atas).
2. Setujui atau tolak permintaan barang. Saat status menjadi `diterima`, stok barang di `databarang` otomatis diperbarui.

### 4. Mencetak Laporan (Semua Role)
1. Buka menu **Laporan** (*Laporan Barang Masuk*, *Laporan Barang Keluar*, atau *Laporan Stok*).
2. Pilih rentang tanggal yang diinginkan, lalu tampilkan data dan cetak laporan.

---

## 👤 Cara Tambah Admin / Pengguna Baru

### Cara 1: Melalui Aplikasi Web (Disarankan)
1. Login menggunakan akun dengan role **Admin**.
2. Pada sidebar, buka menu **Master -> Data -> Data Pengguna**.
3. Klik tombol **Tambah User**.
4. Isi formulir pada modal **Tambah User**:
   - **Username**: Username unik untuk login.
   - **Nama Lengkap**: Nama lengkap pengguna.
   - **Password**: Kata sandi (otomatis dienkripsi dengan `password_hash()`).
   - **Role**: Pilih `Admin`, `Owner`, `Kepala Gudang`, atau `Staff Gudang`.
5. Klik **Simpan**. Akun baru langsung aktif dan dapat digunakan untuk login.

### Cara 2: Melalui Database Langsung (phpMyAdmin)
Jika belum bisa login sebagai Admin, jalankan query SQL berikut di database **`db_hac`** melalui phpMyAdmin:

```sql
INSERT INTO `user` (`username`, `password`, `role`, `nama_lengkap`)
VALUES (
    'adminbaru',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'Administrator Baru'
);
```
> Password default dari hash di atas adalah: `password`. Untuk role lain, ganti nilai `'admin'` menjadi `'owner'`, `'head'`, atau `'staff'`.

---

## 📁 Struktur Folder

```
hamparan/
├── config/             # Koneksi database (MySQLi & PDO) & BASE_URL dinamis
├── includes/           # Komponen layout modular (header, navbar, sidebar, footer, alert)
├── assets/
│   ├── css/            # Stylesheet & DataTables CSS
│   ├── js/             # Library JS, inisialisasi DataTables & script template
│   └── img/            # Logo aplikasi
├── proses/             # Handler proses login (proses_login.php)
├── admin/              # Halaman dashboard & modul Admin
├── kgudang/            # Halaman dashboard & modul Kepala Gudang
├── sgudang/            # Halaman dashboard & modul Staff Gudang
├── owner/              # Halaman dashboard & modul Owner
├── .env.example        # Contoh konfigurasi environment
├── .gitignore          # File/folder yang diabaikan Git
├── db_hac.sql          # File dump database MySQL
├── index.php           # Splash screen
├── login.php           # Halaman login
└── logout.php          # Proses logout
```
