<?php
// dashboard.php

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Simulasi role user (nanti dari database)
$role = $_SESSION['role'] ?? 'siswa'; // Default: siswa
$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - E-Nasha</title>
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
    <?php if ($role === 'siswa'): ?>
      <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-home mr-3 text-blue-600"></i> Beranda</a>
      <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Materi Saya</a>
      <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
    <?php else: ?>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book-open mr-3"></i> Kelola Kursus</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-users mr-3"></i> Manajemen Siswa</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-chart-pie mr-3"></i> Laporan</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-cog mr-3"></i> Pengaturan Kursus</a>
    <?php endif; ?>
  </nav>

  <div class="p-4 border-t">
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </div>
</aside>

<!-- Mobile Header -->
<header class="md:hidden bg-white shadow-sm p-4 flex justify-between items-center">
  <h2 class="text-lg font-semibold text-gray-800">Dashboard</h2>
  <button id="menu-btn" class="text-gray-700 focus:outline-none">
    <i class="fas fa-bars text-xl"></i>
  </button>
</header>

<!-- Mobile Sidebar -->
<aside id="mobile-sidebar" class="hidden fixed inset-0 z-50 bg-white w-64 shadow-lg md:hidden transform transition-transform">
  <!-- Isi mobile sidebar tetap sama -->
  <div class="p-6 border-b">
    <h2 class="text-2xl font-bold text-blue-700">E-Nasha</h2>
  </div>
  <nav class="p-4 space-y-2">
    <?php if ($role === 'siswa'): ?>
<a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-home mr-3 text-blue-600"></i> Beranda</a>
      <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Materi Saya</a>
      <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
    <?php else: ?>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book-open mr-3"></i> Kelola Kursus</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-users mr-3"></i> Siswa</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-chart-pie mr-3"></i> Laporan</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-cog mr-3"></i> Pengaturan</a>
    <?php endif; ?>
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded mt-8"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-6 md:ml-64 min-h-screen bg-gray-50">
  <!-- Header -->
  <div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
      <?php echo $role === 'siswa' ? 'Halo, ' . htmlspecialchars($username) . '!' : 'Selamat datang, Admin!'; ?>
    </h1>
    <div class="flex items-center space-x-4">
      <button class="relative text-gray-600"><i class="fas fa-bell text-lg"></i><span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">2</span></button>
      <div class="relative">
        <img src="icon1756789853.png" alt="Profile" class="w-10 h-10 rounded-full border">
        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
      </div>
    </div>
  </div>

  <!-- Konten Dashboard -->
  <?php if ($role === 'siswa'): ?>
    <!-- Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-2xl font-bold text-blue-600">18</h3>
        <p class="text-gray-600">Materi Nahwu Jurumiyah</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-2xl font-bold text-green-600">9</h3>
        <p class="text-gray-600">Materi Sharaf</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-2xl font-bold text-purple-600">17,03</h3>
        <p class="text-gray-600">Siswa Aktif</p>
      </div>
    </div>

  <!--  <h2 class="text-xl font-semibold mb-4 text-gray-800">Materi-materi Nahwu dan Sharaf</h2>-->
     <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">Materi Nahwu</h3>
                <p class="mt-2 text-gray-600">Nahwu Jurumiyah</p>
                <a href="nahwu-jurumiyah/index.php"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">Materi Sharaf</h3>
                <p class="mt-2 text-gray-600">Khasilul Maqsud</p>
                <a href="sharaf/index.php"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

             <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">Sertifikat E-NahwuKu</h3>
                <p class="mt-2 text-gray-600">Dapatkan Sertifikat Dengan Melengkapi Persyaratan</p>
                <a href="dashboard-sertikat.php"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Dapatkan Sertifikat</a>
            </div>
          
      </div>

    <!-- Card Sertifikat -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
  <!-- Card 1 -->
  <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:shadow-lg">
    <div class="h-48 bg-gray-200 flex items-center justify-center">
      <img src="esertif-e-nahwuku/1sertifikat.png" alt="Sertifikat 1" class="w-full h-full object-cover">
    </div>
    <div class="p-5">
      <h3 class="text-lg font-semibold text-gray-800">Sertifikat Nahwu Imrithi Dan Shorof Khasilul Maqsud</h3>
      <p class="text-gray-600 text-sm mt-1">Untuk peserta yang berhasil menyelesaikan materi Nahwu Imrithi Dan Shorof Khasilul Maqsud.</p>
      <a href="esertif-e-nahwuku/1sertifikat.png" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition" target="_blank">Lihat Sertifikat</a>
    </div><!-- iki juga-->
  </div>

  <!-- Card 2 -->
  <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:shadow-lg">
    <div class="h-48 bg-gray-200 flex items-center justify-center">
      <img src="esertif-e-nahwuku/2sertifikat.png" alt="Sertifikat 2" class="w-full h-full object-cover">
    </div>
    <div class="p-5">
      <h3 class="text-lg font-semibold text-gray-800">Sertifikat Nahwu Jurumiyah</h3>
      <p class="text-gray-600 text-sm mt-1">Diberikan kepada siswa yang menguasai konsep Nahwu.</p>
      <a href="esertif-e-nahwuku/2sertifikat.png" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition" target="_blank">Lihat Sertifikat</a>
    </div> <!-- iki juga-->
  </div>

  <!-- Card 3 -->
  <div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:shadow-lg">
    <div class="h-48 bg-gray-200 flex items-center justify-center">
      <img src="esertif-e-nahwuku/3sertifikat.png" alt="Sertifikat 3" class="w-full h-full object-cover">
    </div>
    <div class="p-5">
      <h3 class="text-lg font-semibold text-gray-800">Sertifikat Komprehensif</h3>
      <p class="text-gray-600 text-sm mt-1">Untuk siswa yang mengikuti panduan seluruh modul.</p>
      <a href="esertif-e-nahwuku/3sertifikat.png" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition" target="_blank">Lihat Sertifikat</a>
    </div>
  </div>
</div>  

  <?php else: ?>
    <!-- Statistik Admin -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-lg text-gray-600">Total Siswa</h3>
        <p class="text-2xl font-bold text-blue-600">1.240</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-lg text-gray-600">Kursus Aktif</h3>
        <p class="text-2xl font-bold text-green-600">24</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-lg text-gray-600">Pendapatan Bulan Ini</h3>
        <p class="text-2xl font-bold text-purple-600">Rp 42.500.000</p> 
      </div>
      <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-lg text-gray-600">Kuis Baru</h3>
        <p class="text-2xl font-bold text-orange-600">8</p>
      </div>
    </div>

    <!-- Daftar Kursus -->
    <h2 class="text-xl font-semibold mb-4 text-gray-800">Daftar Kursus</h2>
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul Kursus</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instruktur</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr>
            <td class="px-6 py-4">Web Development Dasar</td>
            <td class="px-6 py-4">Budi Santoso</td>
            <td class="px-6 py-4">142</td>
            <td class="px-6 py-4">
              <a href="#" class="text-blue-600 hover:underline mr-3">Edit</a>
              <a href="#" class="text-red-600 hover:underline">Hapus</a>
            </td>
          </tr>
          <tr>
            <td class="px-6 py-4">Data Science untuk Pemula</td>
            <td class="px-6 py-4">Rina Putri</td>
            <td class="px-6 py-4">98</td>
            <td class="px-6 py-4">
              <a href="#" class="text-blue-600 hover:underline mr-3">Edit</a>
              <a href="#" class="text-red-600 hover:underline">Hapus</a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Tambah Kursus -->
    <div class="mt-6 text-right">
      <a href="#" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        <i class="fas fa-plus mr-2"></i> Tambah Kursus
      </a>
    </div>
  <?php endif; ?>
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