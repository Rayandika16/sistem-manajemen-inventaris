<?php
session_start();

// Jika sudah login, arahkan ke halaman sesuai role
if (isset($_SESSION['role'])) {
  switch ($_SESSION['role']) {
    case 'admin':
      header('Location: admin');
      exit();
    case 'owner':
      header('Location: owner');
      exit();
    case 'head':
      header('Location: head/');
      exit();
    case 'staff':
      header('Location: staff');
      exit();
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Inventori HAC</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .login-container {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
      opacity: 0;
      transform: translateY(-20px);
      animation: fadeIn 0.5s ease-in-out forwards;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .form-control,
    .form-select {
      transition: 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #007bff;
      box-shadow: 0px 0px 10px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
      background: #007bff;
      border: none;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>

<body>

  <div class="login-container">
    <div class="login-box">
      <h2 class="text-center">Masuk</h2>
      <form action="proses/proses_login.php" method="POST">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username">
        </div>
        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan kata sandi">
        </div>
        <div class="form-group">
          <label for="role">Pilih Peran</label>
          <select class="form-control" name="role" id="role">
            <option value="admin">Admin</option>
            <option value="owner">Owner</option>
            <option value="head">Kepala Gudang</option>
            <option value="staff">Staff Gudang</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>
