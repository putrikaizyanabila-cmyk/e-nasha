<?php
// dashboard-courses.php

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$role = $_SESSION['role'] ?? 'siswa';
$username = htmlspecialchars($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kursus Video - E-Nasha</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
  <!-- Header Desktop (jika ingin ditampilkan juga di desktop) -->
  <header class="hidden md:block bg-blue-600 text-white py-3 px-6 shadow-md z-30">
    <div class="container mx-auto flex justify-between items-center">
      <h1 class="text-xl font-bold">E-Nasha</h1>
      <div class="flex items-center space-x-4">
        <span>Halo, <?= $username ?></span>
        <i class="fas fa-user-circle text-xl"></i>
      </div>
    </div>
  </header>

  <!-- Layout Utama: Flex untuk Desktop (sidebar + main) -->
  <div class="flex min-h-screen">
    <!-- Sidebar (Desktop) -->
    <aside class="hidden md:flex md:flex-col fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
      <div class="p-6 border-b">
        <h2 class="text-2xl font-bold text-blue-700">E-Nasha</h2>
      </div>

      <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <?php if ($role === 'siswa'): ?>
          <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-home mr-3"></i> Beranda
          </a>
          <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium">
            <i class="fas fa-video mr-3 text-blue-600"></i> Kursus Video
          </a>
          <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-certificate mr-3"></i> Sertifikat
          </a>
          <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-file-upload mr-3"></i> Upload Materi
          </a>
          <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-comments mr-3"></i> Forum Diskusi
          </a>
        <?php else: ?>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium">
            <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-book-open mr-3"></i> Kelola Kursus
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-users mr-3"></i> Manajemen Siswa
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-chart-pie mr-3"></i> Laporan
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-cog mr-3"></i> Pengaturan Kursus
          </a>
        <?php endif; ?>
      </nav>

      <div class="p-4 border-t">
        <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded">
          <i class="fas fa-sign-out-alt mr-3"></i> Keluar
        </a>
      </div>
    </aside>

    <!-- Mobile Header -->
    <header class="md:hidden bg-white shadow-sm p-4 flex justify-between items-center">
      <h2 class="text-lg font-semibold text-gray-800">Kursus Video</h2>
      <button id="menu-btn" class="text-gray-700 focus:outline-none">
        <i class="fas fa-bars text-xl"></i>
      </button>
    </header>

    <!-- Mobile Sidebar -->
    <aside id="mobile-sidebar" class="hidden fixed inset-0 z-50 bg-white w-64 shadow-lg md:hidden transform transition-transform">
      <div class="p-6 border-b">
        <h2 class="text-2xl font-bold text-blue-700">E-Nasha</h2>
      </div>
      <nav class="p-4 space-y-2">
        <?php if ($role === 'siswa'): ?>
          <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-home mr-3"></i> Beranda
          </a>
          <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium">
            <i class="fas fa-video mr-3 text-blue-600"></i> Kursus Video
          </a>
          <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-certificate mr-3"></i> Sertifikat
          </a>
          <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-file-upload mr-3"></i> Upload Materi
          </a>
          <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-comments mr-3"></i> Forum Diskusi
          </a>
        <?php else: ?>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium">
            <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-book-open mr-3"></i> Kelola Kursus
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-users mr-3"></i> Siswa
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-chart-pie mr-3"></i> Laporan
          </a>
          <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded">
            <i class="fas fa-cog mr-3"></i> Pengaturan
          </a>
        <?php endif; ?>
        <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded mt-8">
          <i class="fas fa-sign-out-alt mr-3"></i> Keluar
        </a>
      </nav>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 md:ml-64 overflow-y-auto pt-16 md:pt-0 bg-gray-50">
      <div class="container mx-auto p-4 md:p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Kursus Video Saya</h2>

        <!-- Grid Kursus -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          
          <!-- Course 1 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://youtu.be/Vxam8vOrtC8?si=KsjAPoj_shbgPlX-" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4"> 
              <h3 class="font-bold text-gray-800">Nahwu Dasar</h3>
              <p class="text-gray-600 text-sm mt-1">Pelajari dasar-dasar Nahwu Arab untuk pemula.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>12 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>2.345 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

          <!-- Course 2 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://via.placeholder.com/400x225/ef4444/FFFFFF?text=Sharaf+Dasar" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4">
              <h3 class="font-bold text-gray-800">Sharaf Dasar</h3>
              <p class="text-gray-600 text-sm mt-1">Memahami bentuk-bentuk kata kerja dan akar dalam Sharaf.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>10 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>1.876 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

          <!-- Course 3 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://via.placeholder.com/400x225/10b981/FFFFFF?text=Fi'il+Madhi" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4">
              <h3 class="font-bold text-gray-800">Fi'il Madhi</h3>
              <p class="text-gray-600 text-sm mt-1">Penggunaan dan konjugasi kata kerja lampau dalam kalimat.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>8 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>987 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

          <!-- Course 4 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://via.placeholder.com/400x225/f59e0b/FFFFFF?text=Fi'il+Mudhari" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4">
              <h3 class="font-bold text-gray-800">Fi'il Mudhari'</h3>
              <p class="text-gray-600 text-sm mt-1">Kata kerja sekarang dan masa depan serta aturan penggunaannya.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>10 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>1.201 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

          <!-- Course 5 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://via.placeholder.com/400x225/8b5cf6/FFFFFF?text=I'rab+Kalimat" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4">
              <h3 class="font-bold text-gray-800">I'rab Kalimat</h3>
              <p class="text-gray-600 text-sm mt-1">Analisis tata bahasa dan hubungan antar kata dalam kalimat.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>15 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>854 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

          <!-- Course 6 -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <img src="https://via.placeholder.com/400x225/ec4899/FFFFFF?text=Kitab+Nahwu" alt="Thumbnail Kursus" class="w-full h-40 object-cover">
            <div class="p-4">
              <h3 class="font-bold text-gray-800">Kitab Nahwu Al-Ajurumiyyah</h3>
              <p class="text-gray-600 text-sm mt-1">Belajar dari kitab klasik Nahwu yang populer.</p>
              <div class="mt-3 flex items-center text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>
                <span>20 Jam</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-graduate mr-1"></i>
                <span>632 Siswa</span>
              </div>
              <a href="#" class="mt-4 inline-block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Mulai Belajar
              </a>
            </div>
          </div>

        </div>
      </div>
    </main>
  </div>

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