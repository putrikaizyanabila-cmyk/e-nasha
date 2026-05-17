<?php
// dashboard-sertifikat.php

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Hanya siswa yang bisa akses halaman ini
$role = $_SESSION['role'] ?? 'siswa';
if ($role !== 'siswa') {
    header('Location: dashboard.php');
    exit();
}

$username = htmlspecialchars($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sertifikat - E-Nasha</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="1756864248.png" type="image/x-icon">
</head>
<body class="bg-gray-50 font-sans">

<!-- Sidebar (Desktop) -->
<aside class="hidden md:flex md:flex-col fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
  <div class="p-6 border-b">
    <h2 class="text-2xl font-bold text-blue-700">E-Nasha</h2>
  </div>

  <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
    <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg"><i class="fas fa-home mr-3"></i> Beranda</a>
    <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Materi Saya</a>
    <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-certificate mr-3 text-blue-600"></i> Sertifikat</a>
    <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
    <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
  </nav>

  <div class="p-4 border-t">
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </div>
</aside>

<!-- Mobile Header -->
<header class="md:hidden bg-white shadow-sm p-4 flex justify-between items-center">
  <h2 class="text-lg font-semibold text-gray-800">Sertifikat</h2>
  <button id="menu-btn" class="text-gray-700 focus:outline-none">
    <i class="fas fa-bars text-xl"></i>
  </button>
</header>

<!-- Mobile Sidebar -->
<aside id="mobile-sidebar" class="hidden fixed inset-0 z-50 bg-white w-64 shadow-lg md:hidden transform transition-transform">
  <div class="p-6 border-b">
    <h2 class="text-2xl font-bold text-blue-700">E-NahwuKu</h2>
  </div>
  <nav class="p-4 space-y-2">
    <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-home mr-3"></i> Beranda</a>
    <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Kursus Saya</a>
    <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-certificate mr-3 text-blue-600"></i> Sertifikat</a>
    <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
    <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded mt-8"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-6 md:ml-64 min-h-screen bg-gray-50">
  <div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-800">Dapatkan Sertifikatmu</h1>
      <p class="text-gray-600 mt-2">Selesaikan semua langkah berikut untuk menerima sertifikat kelulusan dari E-NahwuKu.</p>
    </div>

    <!-- Langkah 1: Soal Evaluasi -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-3">1. Selesaikan Soal Evaluasi</h2>
      <p class="text-gray-600 mb-4">Kamu harus menyelesaikan kuis akhir untuk menilai pemahamanmu tentang materi Nahwu dan Sharaf.</p>
      <a href="dashboard-quiz.php" class="inline-flex items-center px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-clipboard-list mr-2"></i> Kerjakan Soal Sekarang
      </a>
    </div>

    <!-- Langkah 2: Follow Instagram -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-3">2. Follow Instagram Kami</h2>
      <p class="text-gray-600 mb-4">Dukung kami dengan mengikuti media sosial untuk mendapatkan update.</p>
      <a href="https://www.instagram.com/maulazidhanainul_" target="_blank" class="inline-flex items-center px-5 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
        <i class="fab fa-instagram mr-2"></i> Follow @maulazidhanainul_
      </a>
      <a href="https://www.instagram.com/keyyzhea_/" target="_blank" class="inline-flex items-center px-5 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
        <i class="fab fa-instagram mr-2"></i>Follow @keyyzhea_
      </a>
    </div>

    <!-- Langkah 3: Isi Formulir Sertifikat -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
      <h2 class="text-xl font-semibold text-gray-800 mb-3">3. Isi Formulir Permintaan Sertifikat</h2>
      <p class="text-gray-600 mb-4">Setelah menyelesaikan soal dan follow Instagram, isi formulir di bawah untuk meminta sertifikat.</p>
      <a href="https://tally.so/r/mebvde" target="_blank" class="inline-flex items-center px-5 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
        <i class="fas fa-file-alt mr-2"></i> Isi Formulir Sertifikat
      </a>
    </div>

    <!-- Catatan -->
    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6">
      <p class="text-blue-800 text-sm">
        <strong>Catatan:</strong> Sertifikat akan dikirimkan ke email kamu dalam 1-3 hari kerja setelah semua langkah selesai.
      </p>
    </div>

    <!-- Badge Motivasi -->
    <div class="text-center py-6">
      <p class="text-lg text-gray-700">🎉 <strong>Selamat, <?= $username ?>!</strong> Kamu sudah hampir selesai. Tinggal beberapa langkah lagi!</p>
    </div>

  </div>
</main>

<!-- Mobile Menu Script -->
<script>
  const menuBtn = document.getElementById('menu-btn');
  const mobileSidebar = document.getElementById('mobile-sidebar');

  menuBtn.addEventListener('click', () => {
    mobileSidebar.classList.toggle('hidden');
  });

  // Tutup sidebar saat klik di luar
  document.addEventListener('click', (e) => {
    if (!mobileSidebar.contains(e.target) && !e.target.closest('#menu-btn')) {
      mobileSidebar.classList.add('hidden');
    }
  });
</script>

</body>
</html>