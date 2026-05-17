<?php
// register.php

session_start();

// Inisialisasi variabel
$nama = $email = '';
$nama_err = $email_err = $password_err = $confirm_password_err = '';
$success = false;

// Daftar email yang sudah terdaftar (simulasi database)
$registered_emails = ['user@example.com', 'admin@example.com']; // contoh email yang sudah dipakai

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi nama
    if (empty($nama)) {
        $nama_err = 'Nama lengkap harus diisi.';
    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $nama)) {
        $nama_err = 'Nama hanya boleh berisi huruf, spasi, tanda hubung, dan apostrof.';
    }

    // Validasi email
    if (empty($email)) {
        $email_err = 'Email harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = 'Format email tidak valid.';
    } elseif (in_array($email, $registered_emails)) {
        $email_err = 'Email sudah terdaftar. Silakan gunakan email lain.';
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

    // Jika tidak ada error, simpan data (simulasi)
    if (empty($nama_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        // Di sini kamu bisa simpan ke database
        // Untuk demo, kita simpan ke session
        $_SESSION['new_user'] = [
            'nama' => $nama,
            'email' => $email
        ];

        // Tambahkan email ke daftar terdaftar (untuk simulasi)
        $registered_emails[] = $email;

        $success = true;
        $nama = $email = ''; // reset form

        // Redirect setelah 3 detik
        header('refresh:3;url=login.php');
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - E-NahwuKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="1756864248.png" type="image/x-icon">
    <style>
    .error { color: #e53e3e; font-size: 0.875rem; margin-top: 0.25rem; }
  </style>
</head>
<body class="bg-blue-700 min-h-screen flex items-center justify-center p-4">

  <div class="flex flex-col md:flex-row w-full max-w-6xl mx-auto gap-8">

    <!-- Gambar Ilustrasi -->
    <div class="w-full md:w-1/2 flex flex-col items-center justify-center relative">
      <img src="icon1756795186.png" alt="Student with Hologram" class=" w-full max-w-xs md:max-w-md object-cover">
      
      <!-- Logo -->
      <div class="absolute top-8 left-8">
        <div class="bg-white text-blue-700 px-4 py-2 rounded-full text-sm font-bold">E-NahwuKu</div>
      </div>

      <!-- Slogan -->
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-white text-4xl md:text-6xl font-bold tracking-wider">
      </div>
    </div>

    <!-- Form Login -->
     <div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg overflow-hidden">

      <!-- Header -->
      <div class="bg-blue-600 text-white py-6 px-6 text-center">
        <h1 class="text-2xl font-bold">Daftar Akun Baru</h1>
        <p class="opacity-90">Mulai perjalanan belajarmu sekarang!</p>
      </div>

      <!-- Success Message -->
      <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-4 text-center border-b">
          <i class="fas fa-check-circle mr-2"></i>
          Pendaftaran berhasil! Anda akan dialihkan ke halaman login...
        </div>
      <?php else: ?>
        <!-- Form Register -->
        <form method="POST" class="p-6">
          <!-- Nama Lengkap -->
          <div class="mb-4">
            <label for="nama" class="block text-gray-700 text-sm font-medium mb-2">Nama Lengkap</label>
            <input
              type="text"
              id="nama"
              name="nama"
              value="<?= htmlspecialchars($nama) ?>"
              class="w-full px-4 py-2 border <?= $nama_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan nama lengkap"
            >
            <?php if ($nama_err): ?>
              <p class="error"><?= $nama_err ?></p>
            <?php endif; ?>
          </div>

          <!-- Email -->
          <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              value="<?= htmlspecialchars($email) ?>"
              class="w-full px-4 py-2 border <?= $email_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan email aktif"
            >
            <?php if ($email_err): ?>
              <p class="error"><?= $email_err ?></p>
            <?php endif; ?>
          </div>

          <!-- Password -->
          <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              class="w-full px-4 py-2 border <?= $password_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Minimal 6 karakter"
            >
            <?php if ($password_err): ?>
              <p class="error"><?= $password_err ?></p>
            <?php endif; ?>
          </div>

          <!-- Konfirmasi Password -->
          <div class="mb-6">
            <label for="confirm_password" class="block text-gray-700 text-sm font-medium mb-2">Konfirmasi Password</label>
            <input
              type="password"
              id="confirm_password"
              name="confirm_password"
              class="w-full px-4 py-2 border <?= $confirm_password_err ? 'border-red-500' : 'border-gray-300' ?> rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Ketik ulang password"
            >
            <?php if ($confirm_password_err): ?>
              <p class="error"><?= $confirm_password_err ?></p>
            <?php endif; ?>
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300 shadow-md hover:shadow-lg"
          >
            Daftar Sekarang
          </button>
        </form>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 text-center border-t">
          <p class="text-gray-600 text-sm">
            Sudah punya akun?
            <a href="login.php" class="text-blue-600 hover:underline font-medium">Masuk di sini</a>
          </p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  </div>

</body>
</html>