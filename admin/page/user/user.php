<div class="container-fluid">
    <div class="bg-dashboard">
        <h1 class="mt-4 mb-4"><i class="fas fa-users"></i> Data User</h1>
    </div>
    <!-- Data Tables -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Data User
        </div>
        <div class="card-body shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $conn->query("SELECT * FROM user");
                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['username']; ?></td>
                                <td><?php echo $data['nama_lengkap']; ?></td>
                                <td><?php echo $data['role']; ?></td>
                                <td>********</td> <!-- Menyembunyikan password untuk keamanan -->
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#formModal-edit<?php echo $data['id_user']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php require 'edituser.php'; ?>

                                    <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="hapusUser('<?php echo $data['id_user']; ?>')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <!-- Tombol untuk membuka modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formModal">
                    Tambah User
                </button>
                <?php require 'tambahuser.php'; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function hapusUser(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Data user ini akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?page=user&aksi=hapususer&id=' + id;
            }
        });
    }
</script>