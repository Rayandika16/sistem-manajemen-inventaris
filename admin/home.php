<?php
// Jumlah anggota
$sql = "SELECT COUNT(id_barang) AS jumlah_barang FROM databarang";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $jumlah_barang = $row["jumlah_barang"];
} else {
  $jumlah_barang = 0;
}

$sql = "SELECT COUNT(id_jenis) AS jumlah_jenis FROM jenisbarang";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $jumlah_jenis = $row["jumlah_jenis"];
} else {
  $jumlah_jenis = 0;
}

$sql = "SELECT COUNT(id_satuan) AS jumlah_satuan FROM satuan";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $jumlah_satuan = $row["jumlah_satuan"];
} else {
  $jumlah_satuan = 0;
}
?>
<div class="container-fluid">
  <div class="bg-dasboard">
    <h1 class="mt-4 mb-4"><i class="fas fa-home"></i> Dashboard</h1>
  </div>

  <!-- Card -->
  <div class="half-background"></div>
  <div class="container main-content">
    <div class="row">

      <!-- Card 1: Data Barang -->
      <div class="col-md-4 mb-4">
        <a href="?page=databarang" class="card-link">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Data Barang</h5>
                <i class="fas fa-box fa-2x text-primary"></i>
              </div>
              <hr>
              <h3 class="text-center text-dark mt-3 mb-0"><?php echo $jumlah_barang; ?></h3>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 2: Jenis Barang -->
      <div class="col-md-4 mb-4">
        <a href="?page=jenisbarang" class="card-link">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Jenis Barang</h5>
                <i class="fas fa-tags fa-2x text-success"></i>
              </div>
              <hr>
              <h3 class="text-center text-dark mt-3 mb-0"><?php echo $jumlah_jenis; ?></h3>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 3: Satuan -->
      <div class="col-md-4 mb-4">
        <a href="?page=satuan" class="card-link">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Satuan</h5>
                <i class="fas fa-ruler fa-2x text-warning"></i>
              </div>
              <hr>
              <h3 class="text-center text-dark mt-3 mb-0"><?php echo $jumlah_satuan; ?></h3>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>

  <!-- Data Tables -->
  <div class="card mb-4">
    <div class="card-header">
      <i class="fas fa-info-circle"></i>
      Stok barang telah mencapai batas minimum
    </div>
    <div class="card-body shadow-sm">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th>No</th>
              <th>Nama Barang</th>
              <th>Jenis Barang</th>
              <th>Stok</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $sql = $conn->query("SELECT databarang.*, jenisbarang.nama_jenis, satuan.satuan
                                 FROM databarang
                                 JOIN jenisbarang ON databarang.id_jenis = jenisbarang.id_jenis
                                 JOIN satuan ON databarang.id_satuan = satuan.id_satuan
                                 ORDER BY databarang.stok ASC"); // stok terkecil dulu

            while ($data = $sql->fetch_assoc()) {
            ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nama_barang']; ?></td>
                <td><?php echo $data['nama_jenis']; ?></td>
                <td>
                  <span class="badge 
                    <?php
                    if ($data['stok'] == 0) {
                      echo 'badge-danger text-white';
                    } elseif ($data['stok'] > 0 && $data['stok'] <= 10) {
                      echo 'badge-warning text-dark';
                    } else {
                      echo 'badge-success text-white';
                    }
                    ?>">
                    <?php
                    if ($data['stok'] == 0) {
                      echo "Barang Habis";
                    } elseif ($data['stok'] > 0 && $data['stok'] <= 10) {
                      echo "Barang Hampir Habis";
                    } else {
                      echo "Tersedia";
                    }
                    ?>
                  </span>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>