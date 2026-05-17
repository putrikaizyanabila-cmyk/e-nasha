<?php
// register.php

session_start();
require_once 'config/database.php';

$nama = $email = '';
$nama_err = $email_err = $password_err = $confirm_password_err = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi nama
    if (empty($nama)) {
        $nama_err = 'Nama harus diisi.';
    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $nama)) {
        $nama_err = 'Nama hanya boleh huruf, spasi, tanda hubung, dan apostrof.';
    }

    // Validasi email
    if (empty($email)) {
        $email_err = 'Email harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = 'Format email tidak valid.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $email_err = 'Email sudah terdaftar.';
        }
    }

    // Validasi password
    if (empty($password)) {
        $password_err = 'Password harus diisi.';
    } elseif (strlen($password) < 6) {
        $password_err = 'Password minimal 6 karakter.';
    }

    // Konfirmasi password
    if (empty($confirm_password)) {
        $confirm_password_err = 'Harap konfirmasi password.';
    } elseif ($password !== $confirm_password) {
        $confirm_password_err = 'Password tidak cocok.';
    }

    // Jika tidak ada error, simpan ke database
    if (empty($nama_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'siswa'; // Default role

        try {
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $email, $hashed_password, $role]);

            $_SESSION['new_user'] = ['nama' => $nama, 'email' => $email];
            $success = true;
            header('refresh:3;url=login.php');
        } catch (PDOException $e) {
            die("Terjadi kesalahan: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar - E-LearningKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>.error{color:#e53e3e;font-size:0.875rem;margin-top:0.25rem;}</style>
</head>
<body class="bg-blue-700">
  <div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="bg-blue-600 text-white py-6 px-6 text-center">
        <h1 class="text-2xl font-bold">Daftar Akun Baru</h1>
        <p class="opacity-90">Mulai perjalanan belajarmu sekarang!</p>
      </div>

      <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-4 text-center border-b">
          <i class="fas fa-check-circle mr-2"></i>
          Berhasil mendaftar! Anda akan dialihkan ke halaman login...
        </div>
      <?php else: ?>
        <form method="POST" class="p-6">
          <div class="mb-4">
            <label class="font-medium text-blue-600">Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" class="w-full px-4 py-2 border <?= $nama_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Nama lengkap">
            <?php if ($nama_err): ?><p class="error"><?= $nama_err ?></p><?php endif; ?>
          </div>

          <div class="mb-4"> 
            <label class="font-medium text-blue-600">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="w-full px-4 py-2 border <?= $email_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Email aktif">
            <?php if ($email_err): ?><p class="error"><?= $email_err ?></p><?php endif; ?>
          </div>

          <div class="mb-4">
            <label class="font-medium text-blue-600">Password</label>
            <input type="password" name="password" class="w-full px-4 py-2 border <?= $password_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Minimal 6 karakter">
            <?php if ($password_err): ?><p class="error"><?= $password_err ?></p><?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="font-medium text-blue-600">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="w-full px-4 py-2 border <?= $confirm_password_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ketik ulang password">
            <?php if ($confirm_password_err): ?><p class="error"><?= $confirm_password_err ?></p><?php endif; ?>
          </div>

          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
            Daftar Sekarang
          </button>
        </form>

        <div class="bg-gray-50 px-6 py-4 text-center border-t">
          <p>Sudah punya akun? <a href="login.php" class="text-blue-600 font-medium">Masuk di sini</a></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>