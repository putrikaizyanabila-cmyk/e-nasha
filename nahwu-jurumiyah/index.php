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
    <h2 class="text-xl font-semibold mb-4 text-gray-800">Materi-materi Nahwu</h2>
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <a href="../dashboard-materi.php" class="font-bold text-lg text-blue-600">← Kembali ke materi</a>
    </div>
     <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">1. Al-Kalām (الكلام)</h3>
                <p class="mt-2 text-gray-600">Pengantar Nahwu: definisi kalimat dalam bahasa Arab.</p>
                <a href="1-pengertian-kalam.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">2. Al-I'rāb (الإعراب)</h3>
                <p class="mt-2 text-gray-600">Tiga jenis kata utama dalam tata bahasa Arab.</p>
                <a href="2-pengertian-irab.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">3. Al-Ma'rifah wal Nakirah (المعرفة والنكرة)</h3>
                <p class="mt-2 text-gray-600">Struktur kalimat isimiyah dan fungsinya.</p>
                <a href="3-pengertian-marifah-nakirah.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

              <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">4. Al-‘Alamatul I’rāb (علامات الإعراب)</h3>
                <p class="mt-2 text-gray-600">Tanda-tanda i‘rāb seperti dhammah, fathah, kasrah, dan sukun.</p>
                <a href="4-pengertian-alamatul-irab.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">5. Al-Mabniy (المبني)</h3>
                <p class="mt-2 text-gray-600">Kata-kata yang tetap pada satu bentuk akhir tanpa berubah.</p>
                <a href="5-pengertian-mabniy.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">6. Al-Mu’rab (المعرب)</h3>
                <p class="mt-2 text-gray-600">Kata-kata yang mengalami perubahan akhir sesuai posisi dalam kalimat.</p>
                <a href="6-pengertian-al-murab.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">7. Af’āl (الأفعال)</h3>
                <p class="mt-2 text-gray-600">Jenis-jenis kata kerja dalam bahasa Arab dan karakteristiknya.</p>
                <a href="7-pengertian-afaal.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">8. Asmaul Khamsah (الأسماء الخمسة)</h3>
                <p class="mt-2 text-gray-600">Lima isim khusus yang memiliki kaidah i‘rāb berbeda.</p>
                <a href="8-pengertian-asmaul-khamsah.html" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">9. Isim Mutsanna (المثنى)</h3>
                <p class="mt-2 text-gray-600">Kata benda yang menunjukkan bilangan dua dan kaidahnya.</p>
                <a href="9-pengertian-isim-mutsanna.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">10. Isim Jamak (جمع التكسير وجمع المذكر والمؤنث السالم)</h3>
                <p class="mt-2 text-gray-600">Macam-macam bentuk jamak dan perubahannya dalam kalimat.</p>
                <a href="10-pengertian-isim-jamak.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">11. Ismul Isyarah (أسماء الإشارة)</h3>
                <p class="mt-2 text-gray-600">Kata tunjuk seperti "ini", "itu", dan penggunaannya.</p>
                <a href="11-pengertian-ismul-isyarah.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">12. Ismul Maushul (الأسماء الموصولة)</h3>
                <p class="mt-2 text-gray-600">Kata sambung seperti "yang" dalam struktur kalimat.</p>
                <a href="12-pengertian-ismul-maushul.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">13. Isim Istifham (أسماء الاستفهام)</h3>
                <p class="mt-2 text-gray-600">Kata tanya dalam bahasa Arab dan penggunaannya.</p>
                <a href="13-pengertian-ismul-istifham.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">14. Isim Syarat (أسماء الشرط)</h3>
                <p class="mt-2 text-gray-600">Kata syarat seperti "jika" dan struktur jawabannya.</p>
                <a href="14-pengertian-ismul-syart.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">15. Isim Maushūf & Na’at</h3>
                <p class="mt-2 text-gray-600">Kata benda dan sifat yang menerangkannya (sifat & yang disifati).</p>
                <a href="15-pengertian-maushuf-naat.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">16. Idhafah (الإضافة)</h3>
                <p class="mt-2 text-gray-600">Struktur kepemilikan atau keterangan antar dua kata benda.</p>
                <a href="16-pengertian-idhafah.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">17. Majrūr dan Huruf Jar (المجرور وحروف الجر)</h3>
                <p class="mt-2 text-gray-600">Kata benda yang dibaca majrūr karena huruf jar.</p>
                <a href="17-pengertian-majrur-dan-huruf-jar.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition-all">
                <h3 class="text-xl font-semibold text-blue-600">18. Mahfūzhātul Asmā' (المحفوظات الأسماء)</h3>
                <p class="mt-2 text-gray-600">Kata-kata benda khusus yang harus dihafal dan dikuasai.</p>
                <a href="18-pengertian-mahfudzatul-asma.html"class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Buka Materi</a>
            </div>
            
        </div>

  <?php else: ?>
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