<?php
// login.php

session_start();

// Daftar user dan password (simulasi database)
$users = [
    'siswa' => [
        'password' => 'siswa2025',
        'role' => 'siswa'
    ],
    'admin' => [
        'password' => 'admin123',
        'role' => 'admin'
    ]
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'Semua field harus diisi.';
    } elseif (array_key_exists($username, $users) && $users[$username]['password'] === $password) {
        // Login berhasil
        $_SESSION['user'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - E-NahwuKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="1756864248.png" type="image/x-icon">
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
    <div class="w-full md:w-1/2 flex items-center justify-center">
      <div class="w-full max-w-md bg-white rounded-xl shadow-2xl p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang!</h1>
        <p class="text-gray-600 mb-6">Silakan masuk dengan username: siswa password: siswa2025.</p>

        <?php if ($error): ?>
          <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
            <i class="fas fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
          <div>
            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Email atau Nomor Telepon</label>
            <input
              type="text"
              id="username"
              name="username"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Masukkan email atau nomor telepon"
              value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            >
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
              <input
                type="password"
                id="password"
                name="password"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Masukkan password"
              >
              <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between">
            <label class="flex items-center text-sm text-gray-600">
              <input type="checkbox" class="mr-2 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
              Ingat saya
            </label>
          </div>

          <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300 shadow-md hover:shadow-lg"
          >
            Masuk
          </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
          Belum punya akun? <a href="register.php" class="text-blue-600 hover:underline font-medium">Daftar di sini</a>
        </div>
      </div>
    </div>

  </div>

</body>
</html>