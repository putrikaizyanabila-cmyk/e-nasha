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
  <title>Dashboard - E-NahwuKu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

<!-- Ganti seluruh bagian <div class="flex min-h-screen"> ... </div> dengan ini -->

<!-- Sidebar (Desktop) -->
<aside class="hidden md:flex md:flex-col fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
  <div class="p-6 border-b">
    <h2 class="text-2xl font-bold text-blue-700">E-NahwuKu</h2>
  </div>

  <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
    <?php if ($role === 'siswa'): ?>
      <a href="../dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover::bg-gray-100 rounded"><i class="fas fa-home mr-3"></i> Beranda</a>
      <a href="../dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-book mr-3 text-blue-600"></i> Materi Saya</a>
      <a href="../dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="../dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="../dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
    <?php else: ?>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book-open mr-3"></i> Kelola Kursus</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-users mr-3"></i> Manajemen Siswa</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-chart-pie mr-3"></i> Laporan</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-cog mr-3"></i> Pengaturan Kursus</a>
    <?php endif; ?>
  </nav>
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
    <h2 class="text-2xl font-bold text-blue-700">E-NahwuKu</h2>
  </div>
  <nav class="p-4 space-y-2">
    <?php if ($role === 'siswa'): ?>
      <a href="../dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover::bg-gray-100 rounded"><i class="fas fa-home mr-3"></i> Beranda</a>
      <a href="../dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-book mr-3 text-blue-600"></i> Materi Saya</a>
      <a href="../dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="../dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="../dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-comments mr-3"></i> Forum Diskusi</a>
    <?php else: ?>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-tachometer-alt mr-3 text-blue-600"></i> Dashboard</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book-open mr-3"></i> Kelola Kursus</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-users mr-3"></i> Siswa</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-chart-pie mr-3"></i> Laporan</a>
      <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-cog mr-3"></i> Pengaturan</a>
    <?php endif; ?>
    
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
        <img src="../icon1756789853.png" alt="Profile" class="w-10 h-10 rounded-full border">
        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
      </div>
    </div>
  </div>

  <!-- Konten Dashboard -->
  <?php if ($role === 'siswa'): ?>
    <h2 class="text-xl font-semibold mb-4 text-gray-800">Materi-materi Sharaf</h2>
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <a href="../dashboard-materi.php" class="font-bold text-lg text-blue-600">← Kembali ke materi</a>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">1. Pengertian Sharaf (الصرف)</h3>
    <p class="mt-2 text-gray-600">Dasar ilmu perubahan bentuk kata dalam bahasa Arab.</p>
    <a href="1-pengertian-sharaf.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">2. Wazan Fi‘il Tsulātsī Mujarrad</h3>
    <p class="mt-2 text-gray-600">Fi‘il dengan tiga huruf asal tanpa tambahan.</p>
    <a href="2-wazan-tsulatsi.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">3. Wazan Fi‘il Tsulātsī Mazīd</h3>
    <p class="mt-2 text-gray-600">Fi‘il tsulātsī yang mendapat tambahan huruf.</p>
    <a href="3-wazan-tsulatsi-mazid.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">4. Fi‘il Rubā‘ī Mujarrad</h3>
    <p class="mt-2 text-gray-600">Fi‘il dengan empat huruf asal tanpa tambahan.</p>
    <a href="4-fiil-rubai-mujarrad.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">5. Fi‘il Rubā‘ī Mazīd</h3>
    <p class="mt-2 text-gray-600">Fi‘il rubā‘ī yang mendapat tambahan huruf.</p>
    <a href="5-fiil-rubai-mazid.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">6. Isim-isim Turunan</h3>
    <p class="mt-2 text-gray-600">Mashdar, Isim Fā‘il, Isim Maf‘ūl, Zamān, Makān, Ālah.</p>
    <a href="6-isim.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">7. Tashrīf Fi‘il</h3>
    <p class="mt-2 text-gray-600">Perubahan fi‘il: Māḍī, Muḍāri‘, Amr, Nahiy, Mashdar, Isim.</p>
    <a href="7-tashrif.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">8. Abwāb Tashrīf Tsulātsī</h3>
    <p class="mt-2 text-gray-600">Lima bab utama: Nasara, Daraba, Fataha, Samia, Karuma.</p>
    <a href="8-abwab-tsulatsi.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

  <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
    <h3 class="text-xl font-semibold text-blue-600">9. Tashrīf Tām & Istiqlāl</h3>
    <p class="mt-2 text-gray-600">Penjelasan tashrīf secara lengkap dan parsial.</p>
    <a href="9-tashrif-tam.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
  </div>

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