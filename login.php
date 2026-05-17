<?php
// login.php

session_start();
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Semua field harus diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user['nama'];
                $_SESSION['role'] = $user['role'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Email atau password salah.';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - E-Nasha</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-blue-700">
  <div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="bg-blue-600 text-white py-6 px-6 text-center">
        <h1 class="text-2xl font-bold">Masuk ke Akun Anda</h1>
        <p>Selamat datang kembali di E-LearningKu</p>
      </div>

      <form method="POST" class="p-6">
        <?php if ($error): ?>
          <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
            <i class="fas fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <div class="mb-4">
          <label class="font-medium text-blue-600">Email</label>
          <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Masukkan email">
        </div>

        <div class="mb-6">
          <label class="font-medium text-blue-600">Password</label>
          <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Masukkan password">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
          Masuk
        </button>
      </form>

      <div class="bg-gray-50 px-6 py-4 text-center border-t">
        <p>Belum punya akun? <a href="register.php" class="text-blue-600 font-medium">Daftar di sini</a></p>
      </div>
    </div>
  </div>
</body>
</html>