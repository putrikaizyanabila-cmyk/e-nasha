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
  <!-- Header -->
  <div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
     Quiz
    </h1>
    <div class="flex items-center space-x-4">
      <button class="relative text-gray-600"><i class="fas fa-bell text-lg"></i><span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">2</span></button>
      <div class="relative">
        <img src="icon1756789853.png" alt="Profile" class="w-10 h-10 rounded-full border">
        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
      </div>
    </div>
  </div>
<?php if ($role === 'siswa'): ?>
  <h1 class="text-2xl font-bold text-gray-800 mb-6"></h1>

  
<div class="bg-white rounded-2xl p-10 text-center shadow-2xl border border-white/20 max-w-md w-full">
  <div id="timer" class="text-5xl font-extrabold text-blue-700 mb-4 tracking-wider"></div>
  <div id="message" class="text-red-200 text-lg transition-all duration-500"></div>
</div>
<script>
        // ⏱️ Atur durasi dalam detik (contoh: 5 menit = 300 detik)
        let timeLeft = 3620;

        // 🔗 Ganti URL redirect di sini
        const redirectUrl = "dashboard.php"; 

        const timerElement = document.getElementById('timer');
        const messageElement = document.getElementById('message');

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;

            // Format 00:00
            timerElement.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

            // Efek 10 detik terakhir
            if (timeLeft <= 10 && timeLeft > 0) {
                timerElement.classList.add('text-red-10');
                messageElement.textContent = "";
                messageElement.classList.add('text-red-200', 'font-medium');
            }

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                timerElement.textContent = "00:00";
                messageElement.textContent = "";

                // Redirect setelah 1 detik
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 1000);
            } else {
                timeLeft--;
            }
        }

        // Jalankan setiap 1 detik
        const timerInterval = setInterval(updateTimer, 1000);

        // Tampilkan waktu awal
        updateTimer();
    </script>
  <!-- Embed Tally Form -->
  <div class="bg-white rounded-lg shadow overflow-hidden w-full" style="height: 80vh;">
    <iframe 
      src="https://tally.so/r/n04apy" 
      frameborder="0" 
      loading="lazy" 
      class="w-full h-full"
      style="border: none;">
    </iframe>
  </div>

  <p class="text-sm text-gray-500 mt-4 text-center">
   
  </p>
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