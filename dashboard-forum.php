<?php
// dashboard-forum.php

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
  <title>Forum Diskusi - E-Nasha</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
     .content-wrapper {
            margin-top: 64px; /* Sesuaikan dengan tinggi header (biasanya ~64px) */
margin-left: 20px; 
        }
  </style>
</head>
<body class="bg-gray-50 font-sans">

<!-- Sidebar (Desktop) -->
<aside class="hidden md:flex md:flex-col fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
  <div class="p-6 border-b">
    <h2 class="text-2xl font-bold text-blue-700">E-Nasha</h2>
  </div>

  <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
    <?php if ($role === 'siswa'): ?>
      <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg"><i class="fas fa-home mr-3"></i> Beranda</a>
      <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Materi Saya</a>
      <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-comments mr-3 text-blue-600"></i> Forum Diskusi</a>
    <?php endif; ?>
  </nav>

  <div class="p-4 border-t">
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </div>
</aside>

<!-- Mobile Header -->
<header class="md:hidden bg-white shadow-sm p-4 flex justify-between items-center">
  <h2 class="text-lg font-semibold text-gray-800">Forum Diskusi</h2>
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
    <?php if ($role === 'siswa'): ?>
      <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg"><i class="fas fa-home mr-3"></i> Beranda</a>
      <a href="dashboard-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-book mr-3"></i> Materi Saya</a>
      <a href="dashboard-sertifikat.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-certificate mr-3"></i> Sertifikat</a>
      <a href="dashboard-upload-materi.php" class="flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded"><i class="fas fa-file-upload mr-3"></i> Upload Materi</a>
      <a href="dashboard-forum.php" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 rounded-lg font-medium"><i class="fas fa-comments mr-3 text-blue-600"></i> Forum Diskusi</a>
    <?php endif; ?>
    <a href="logout.php" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded mt-8"><i class="fas fa-sign-out-alt mr-3"></i> Keluar</a>
  </nav>
</aside>

<!-- Konten Utama (dengan padding-top agar tidak tertutup header) -->
        <main class="flex-1 overflow-y-auto content-wrapper p-4 md:p-6 bg-gray-50 lg:ml-64">
            <div class="max-w-4xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-blue-600">Forum Diskusi</h2>
                    <button id="newThreadBtnMobile" class="md:hidden bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Buat
                    </button>
                </div>
            <!-- New thread button -->
      <div class="flex justify-end mb-4">
  <button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium shadow-lg shadow-blue-900/20 hover:bg-blue-500 transition-all duration-150">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
    Buat Topik Baru
  </button>
</div>
                <!-- Search -->
                <div class="mb-6">
                    <input type="text" placeholder="Cari topik diskusi..." 
                           class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- Daftar Diskusi -->
                <div class="space-y-4">
                    <!-- Diskusi 1 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-800 w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <span class="font-semibold text-xs">RZ</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 truncate">Apa perbedaan Fi'il Madhi dan Fi'il Mudhari?</h3>
                                    <p class="text-gray-600 text-sm mt-1">Dibuat oleh Rizqi Zidhani • 2 jam yang lalu</p>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded">Nahwu</span>
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">Pemula</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex flex-col items-end">
                                    <span class="text-xs text-gray-500">2 balasan</span>
                                    <span class="text-xs text-gray-400 mt-1">127 views</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Diskusi 2 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="bg-purple-100 text-purple-800 w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <span class="font-semibold text-xs">FA</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 truncate">Cara menentukan Isim Ma'rifah dan Isim Nakiroh</h3>
                                    <p class="text-gray-600 text-sm mt-1">Dibuat oleh Farida A. • 1 hari yang lalu</p>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded">Nahwu</span>
                                        <span class="bg-green-50 text-green-700 text-xs px-2 py-1 rounded">Menengah</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex flex-col items-end">
                                    <span class="text-xs text-gray-500">5 balasan</span>
                                    <span class="text-xs text-gray-400 mt-1">342 views</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Diskusi 3 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-4">
                            <div class="flex items-start">
                                <div class="bg-yellow-100 text-yellow-800 w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <span class="font-semibold text-xs">UK</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 truncate">Materi I'rob Kalimat: Alif Lam Syamsiyah</h3>
                                    <p class="text-gray-600 text-sm mt-1">Dibuat oleh Ustadz Khalid • 2 hari yang lalu</p>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <span class="bg-blue-50 text-blue-700 text-xs px-2 py-1 rounded">Sharaf</span>
                                        <span class="bg-red-50 text-red-700 text-xs px-2 py-1 rounded">Mahir</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex flex-col items-end">
                                    <span class="text-xs text-gray-500">1 balasan</span>
                                    <span class="text-xs text-gray-400 mt-1">89 views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-8 flex justify-center space-x-2">
                    <button class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300">«</button>
                    <button class="px-3 py-1.5 bg-primary text-white rounded text-sm">1</button>
                    <button class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300">2</button>
                    <button class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300">3</button>
                    <button class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded text-sm hover:bg-gray-300">»</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg w-full max-w-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Buat Diskusi Baru</h3>
            <form id="threadForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Judul Diskusi</label>
                    <input type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary" placeholder="Tulis judul...">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Deskripsi</label>
                    <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary" rows="4" placeholder="Tulis pertanyaan..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Tag Topik</label>
                    <select class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                        <option>Nahwu</option>
                        <option>Sharaf</option>
                        <option>I'rob</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" id="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary text-sm">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modal');
        const btn = document.getElementById('newThreadBtn');
        const btnMobile = document.getElementById('newThreadBtnMobile');
        const closeModal = document.getElementById('closeModal');

        [btn, btnMobile].forEach(b => {
            if (b) b.onclick = () => modal.classList.remove('hidden');
        });

        closeModal.onclick = () => modal.classList.add('hidden');
        window.onclick = (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        };

        document.getElementById('threadForm').addEventListener('submit', e => {
            e.preventDefault();
            alert('Diskusi baru berhasil dibuat!');
            modal.classList.add('hidden');
        });
    </script>

    <!-- Modal Form -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg w-full max-w-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Buat Diskusi Baru</h3>
            <form id="threadForm">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Judul Diskusi</label>
                    <input type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Tulis judul diskusi...">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Deskripsi</label>
                    <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="4" placeholder="Tulis pertanyaan atau diskusi..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Tag Topik</label>
                    <select class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option>Nahwu</option>
                        <option>Sharaf</option>
                        <option>I'rob</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" id="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Kirim</button>
                </div>
            </form>
        </div>
    </div>
<!-- Footer -->
    <footer class="bg-blue-600 text-white py-6 mt-8">
        <div class="container mx-auto text-center">
            <p>&copy; 2026 E-Nasha. Dibuat oleh Kaizya. <i>Design: ZiqoCode | SantriCode.</i></p>
        </div>
    </footer>
    <script>
        const modal = document.getElementById('modal');
        const btn = document.getElementById('newThreadBtn');
        const span = document.getElementById('closeModal');

        btn.onclick = function() {
            modal.classList.remove('hidden');
        }

        span.onclick = function() {
            modal.classList.add('hidden');
        }

        window.onclick = function(event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        }

        // Simulasi form submit
        document.getElementById('threadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Diskusi baru berhasil dibuat!');
            modal.classList.add('hidden');
        });
    </script>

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