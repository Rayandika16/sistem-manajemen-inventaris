<?php
session_start();
require __DIR__ . '/../config/config.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

// Cek apakah user dengan role tersebut ada
$query = $conn->prepare("SELECT * FROM user WHERE username = ? AND role = ?");
$query->bind_param("ss", $username, $role);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Simpan data user ke session
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect sesuai role
        switch ($user['role']) {
            case 'owner':
                header("Location: ../owner/index.php");
                break;
            case 'admin':
                header("Location: ../admin/index.php");
                break;
            case 'head':
                header("Location: ../kgudang/index.php");
                break;
            case 'staff':
                header("Location: ../sgudang/index.php");
                break;
            default:
?>
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Error</title>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                </head>
                <body>
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Role tidak dikenali.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.history.back();
                        });
                    </script>
                </body>
                </html>
        <?php
                exit();
        }
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Error</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Password salah.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>
    <?php
        exit();
    }
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Error</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Username atau role tidak ditemukan.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.history.back();
            });
        </script>
    </body>
    </html>
<?php
    exit();
}
?>
