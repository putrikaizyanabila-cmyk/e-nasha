<?php
// ============================================================
// DATA STORE
// ============================================================
 $dataFile = __DIR__ . '/forum_data.json';

function getDefaultData() {
    return [
        [
            'id' => 'd_001', 'author' => 'RZ', 'initials' => 'RZ',
            'color' => 'from-emerald-900 to-teal-600',
            'title' => "Apa perbedaan Fi'il Madhi dan Fi'il Mudhari?",
            'category' => 'Nahwu', 'level' => 'Pemula',
            'replies' => 2, 'views' => 127, 'timestamp' => time() - (2 * 86400),
        ],
        [
            'id' => 'd_002', 'author' => 'FA', 'initials' => 'FA',
            'color' => 'from-violet-900 to-purple-600',
            'title' => "Cara menentukan Isim Ma'rifah dan Isim Nakiroh",
            'category' => 'Nahwu', 'level' => 'Menengah',
            'replies' => 5, 'views' => 342, 'timestamp' => time() - (1 * 86400),
        ],
        [
            'id' => 'd_003', 'author' => 'UK', 'initials' => 'UK',
            'color' => 'from-rose-900 to-pink-600',
            'title' => "Materi I'rob Kalimat: Alif Lam Syamsiyah",
            'category' => 'Sharaf', 'level' => 'Mahir',
            'replies' => 1, 'views' => 89, 'timestamp' => time() - (2 * 86400),
        ],
    ];
}

function readData() {
    global $dataFile;
    if (!file_exists($dataFile)) {
        $default = getDefaultData();
        file_put_contents($dataFile, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $default;
    }
    return json_decode(file_get_contents($dataFile), true) ?: getDefaultData();
}

// ============================================================
// API ENDPOINTS
// ============================================================
if (isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_GET['api'] === 'read') {
        echo json_encode(['success' => true, 'data' => readData()]);
        exit;
    }

    if ($_GET['api'] === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $data  = readData();

        $author = htmlspecialchars(trim($input['author'] ?? 'Anonim'), ENT_QUOTES, 'UTF-8');
        $title  = htmlspecialchars(trim($input['title']  ?? ''), ENT_QUOTES, 'UTF-8');
        $cat    = htmlspecialchars(trim($input['category'] ?? 'Nahwu'), ENT_QUOTES, 'UTF-8');
        $level  = htmlspecialchars(trim($input['level']   ?? 'Pemula'), ENT_QUOTES, 'UTF-8');

        if (empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Judul tidak boleh kosong']);
            exit;
        }

        $colors = [
            'from-blue-900 to-indigo-600', 'from-emerald-900 to-teal-600',
            'from-violet-900 to-purple-600', 'from-rose-900 to-pink-600',
            'from-amber-900 to-orange-600', 'from-cyan-900 to-sky-600',
        ];
        $initials = strtoupper(substr(preg_replace('/\s+/', '', $author), 0, 2)) ?: 'AN';

        $new = [
            'id'        => uniqid('d_'),
            'author'    => $author,
            'initials'  => $initials,
            'color'     => $colors[array_rand($colors)],
            'title'     => $title,
            'category'  => $cat,
            'level'     => $level,
            'replies'   => 0,
            'views'     => 0,
            'timestamp' => time(),
        ];

        array_unshift($data, $new);
        file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['success' => true, 'data' => $new]);
        exit;
    }

    echo json_encode(['error' => 'Unknown endpoint']);
    exit;
}

// ============================================================
// HELPER FUNCTIONS
// ============================================================
function timeAgo($ts) {
    $d = time() - $ts;
    if ($d < 60)    return 'Baru saja';
    if ($d < 3600)  return floor($d / 60) . ' menit yang lalu';
    if ($d < 86400) return floor($d / 3600) . ' jam yang lalu';
    if ($d < 2592000) return floor($d / 86400) . ' hari yang lalu';
    return date('d M Y', $ts);
}

function levelClasses($l) {
    return match($l) {
        'Pemula'   => 'bg-green-500/10 text-green-400 border-green-500/20',
        'Menengah' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
        'Mahir'    => 'bg-red-500/10 text-red-400 border-red-500/20',
        default    => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20',
    };
}

function catClasses($c) {
    return match($c) {
        'Nahwu'    => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'Sharaf'   => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'Balaghah' => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
        default    => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20',
    };
}

function renderThread($t) {
    $lc = levelClasses($t['level']);
    $cc = catClasses($t['category']);
    $time = timeAgo($t['timestamp']);
    return <<<HTML
    <a href="#" class="block glass-panel rounded-xl p-5 hover:border-zinc-700/50 hover:bg-zinc-900/40 transition-all duration-150 group">
      <div class="flex items-start gap-4">
        <div class="w-10 h-10 rounded-full bg-gradient-to-tr {$t['color']} flex items-center justify-center text-sm font-semibold text-white shrink-0 mt-0.5">{$t['initials']}</div>
        <div class="flex-1 min-w-0">
          <h3 class="text-base font-medium text-zinc-100 group-hover:text-orange-400 transition-colors duration-150 mb-1.5">{$t['title']}</h3>
          <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="inline-flex items-center px-2 py-0.5 rounded-md {$cc} text-xs font-medium border">{$t['category']}</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-md {$lc} text-xs font-medium border">{$t['level']}</span>
            <span class="text-xs text-zinc-500">• {$time}</span>
          </div>
          <div class="flex items-center gap-4 text-xs text-zinc-500">
            <span class="inline-flex items-center gap-1"><i data-lucide="message-circle" class="w-3.5 h-3.5"></i> {$t['replies']} balasan</span>
            <span class="inline-flex items-center gap-1"><i data-lucide="eye" class="w-3.5 h-3.5"></i> {$t['views']}</span>
          </div>
        </div>
        <i data-lucide="chevron-right" class="w-4 h-4 text-zinc-600 group-hover:text-zinc-400 shrink-0 mt-1 transition-colors duration-150"></i>
      </div>
    </a>
HTML;
}

 $discussions = readData();
 $threadHTML  = array_map('renderThread', $discussions);
 $threadCount = count($discussions);
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forum Diskusi - E-Nasha</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'sans-serif'] },
          colors: {
            gray: { 850: '#1f2937', 900: '#111827', 925: '#0f1218', 950: '#09090b' },
            orange: { 450: '#f97316', 550: '#ea580c' }
          }
        }
      }
    }
  </script>
  <style>
    .glass-panel {
      background: rgba(24, 24, 27, 0.6);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .glow-text { text-shadow: 0 0 20px rgba(249, 115, 22, 0.3); }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #3f3f46; }
    /* Form slide animation */
    #formPanel { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, opacity 0.3s ease; opacity: 0; }
    #formPanel.open { max-height: 600px; opacity: 1; }
    /* Toast */
    #toast { transform: translateY(20px); opacity: 0; transition: all 0.3s ease; pointer-events: none; }
    #toast.show { transform: translateY(0); opacity: 1; pointer-events: auto; }
  </style>
</head>
<body class="bg-[#050505] text-zinc-100 font-sans h-screen overflow-hidden">

  <!-- ========== SIDEBAR ========== -->
  <aside id="sidebar" class="fixed top-0 left-0 z-30 h-full w-64 bg-zinc-950 border-r border-zinc-800/60 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
    <div class="flex items-center gap-3 px-5 h-16 border-b border-zinc-800/60 shrink-0">
      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg shadow-orange-900/30">
        <span class="text-white text-xs font-bold">E</span>
      </div>
      <span class="text-lg font-semibold tracking-tight text-zinc-100">E-Nasha</span>
      <button id="closeSidebar" class="ml-auto lg:hidden text-zinc-400 hover:text-zinc-100 transition-colors duration-150">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="home" class="w-4 h-4"></i> Beranda
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="book-open" class="w-4 h-4"></i> Materi Saya
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="bookmark" class="w-4 h-4"></i> Bookmark
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-orange-500/10 text-orange-400 border border-orange-500/20 text-sm font-medium">
        <i data-lucide="messages-square" class="w-4 h-4"></i> Forum Diskusi
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Progres
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="award" class="w-4 h-4"></i> Sertifikat
      </a>
      <div class="pt-4 pb-2 px-3">
        <span class="text-[10px] font-medium uppercase tracking-wider text-zinc-600">Lainnya</span>
      </div>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="settings" class="w-4 h-4"></i> Pengaturan
      </a>
      <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 transition-all duration-150 text-sm">
        <i data-lucide="help-circle" class="w-4 h-4"></i> Bantuan
      </a>
    </nav>
    <div class="px-3 py-4 border-t border-zinc-800/60 shrink-0">
      <div class="flex items-center gap-3 px-3 py-2">
        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-900 to-indigo-600 flex items-center justify-center text-xs font-medium text-white">A</div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-zinc-200 truncate">Ahmad</p>
          <p class="text-xs text-zinc-500 truncate">ahmad@email.com</p>
        </div>
        <button class="text-zinc-500 hover:text-zinc-300 transition-colors">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </button>
      </div>
    </div>
  </aside>

  <!-- Overlay mobile -->
  <div id="overlay" class="fixed inset-0 z-20 bg-black/50 backdrop-blur-sm hidden lg:hidden"></div>

  <!-- ========== MAIN ========== -->
  <main class="lg:ml-64 h-screen overflow-y-auto transition-all duration-300">

    <!-- Top bar -->
    <header class="sticky top-0 z-10 h-16 flex items-center gap-4 px-6 md:px-8 bg-[#050505]/80 backdrop-blur-md border-b border-zinc-800/60">
      <button id="openSidebar" class="lg:hidden text-zinc-400 hover:text-zinc-100 transition-colors duration-150">
        <i data-lucide="menu" class="w-5 h-5"></i>
      </button>
      <h1 class="text-lg font-semibold tracking-tight">Forum Diskusi</h1>
      <div class="flex-1"></div>
      <button class="relative p-2 text-zinc-400 hover:text-zinc-100 transition-colors duration-150">
        <i data-lucide="bell" class="w-5 h-5"></i>
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-orange-500 rounded-full"></span>
      </button>
    </header>

    <!-- Content -->
    <div class="p-6 md:p-8 max-w-5xl mx-auto">

      <!-- Search & filter -->
      <div class="flex flex-col sm:flex-row gap-3 mb-6">
        <div class="relative flex-1">
          <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500"></i>
          <input type="text" placeholder="Cari topik diskusi..."
            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-zinc-900/60 border border-zinc-800/60 text-sm text-zinc-200 placeholder:text-zinc-500 focus:outline-none focus:border-orange-500/50 focus:ring-1 focus:ring-orange-500/20 transition-all duration-150">
        </div>
        <div class="flex gap-2">
          <select class="px-3 py-2.5 rounded-xl bg-zinc-900/60 border border-zinc-800/60 text-sm text-zinc-400 focus:outline-none focus:border-orange-500/50 transition-all duration-150 appearance-none cursor-pointer">
            <option>Semua Level</option><option>Pemula</option><option>Menengah</option><option>Mahir</option>
          </select>
          <select class="px-3 py-2.5 rounded-xl bg-zinc-900/60 border border-zinc-800/60 text-sm text-zinc-400 focus:outline-none focus:border-orange-500/50 transition-all duration-150 appearance-none cursor-pointer">
            <option>Semua Kategori</option><option>Nahwu</option><option>Sharaf</option><option>Balaghah</option>
          </select>
        </div>
      </div>

      <!-- Tombol Buat Topik -->
      <div class="flex justify-end mb-4">
        <button id="toggleFormBtn" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium shadow-lg shadow-blue-900/20 hover:bg-blue-500 transition-all duration-150">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          Buat Topik Baru
        </button>
      </div>

      <!-- ========== FORM TAMBAH DISKUSI (slide-down) ========== -->
      <div id="formPanel" class="mb-6">
        <div class="glass-panel rounded-xl p-6">
          <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-full bg-blue-600/20 flex items-center justify-center">
              <i data-lucide="pen-line" class="w-5 h-5 text-blue-400"></i>
            </div>
            <div>
              <h3 class="text-base font-semibold text-zinc-100">Mulai Diskusi Baru</h3>
              <p class="text-xs text-zinc-500">Tanyakan atau bagikan topik pembahasan</p>
            </div>
            <button id="closeFormBtn" class="ml-auto text-zinc-500 hover:text-zinc-200 transition-colors">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <form id="discussionForm" class="space-y-4">
            <!-- Nama -->
            <div>
              <label class="block text-xs font-medium text-zinc-400 mb-1.5">Nama Anda</label>
              <input type="text" id="fAuthor" placeholder="Contoh: Ahmad Fauzi" maxlength="50" required
                class="w-full px-4 py-2.5 rounded-xl bg-zinc-900/80 border border-zinc-800/60 text-sm text-zinc-200 placeholder:text-zinc-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all duration-150">
            </div>
            <!-- Judul -->
            <div>
              <label class="block text-xs font-medium text-zinc-400 mb-1.5">Judul Topik <span class="text-red-400">*</span></label>
              <input type="text" id="fTitle" placeholder="Contoh: Apa perbedaan antara Isim Fa'il dan Isim Maf'ul?" maxlength="200" required
                class="w-full px-4 py-2.5 rounded-xl bg-zinc-900/80 border border-zinc-800/60 text-sm text-zinc-200 placeholder:text-zinc-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all duration-150">
            </div>
            <!-- Kategori & Level -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-medium text-zinc-400 mb-1.5">Kategori</label>
                <select id="fCategory"
                  class="w-full px-4 py-2.5 rounded-xl bg-zinc-900/80 border border-zinc-800/60 text-sm text-zinc-200 focus:outline-none focus:border-blue-500/50 transition-all duration-150 appearance-none cursor-pointer">
                  <option value="Nahwu">Nahwu</option>
                  <option value="Sharaf">Sharaf</option>
                  <option value="Balaghah">Balaghah</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-medium text-zinc-400 mb-1.5">Level</label>
                <select id="fLevel"
                  class="w-full px-4 py-2.5 rounded-xl bg-zinc-900/80 border border-zinc-800/60 text-sm text-zinc-200 focus:outline-none focus:border-blue-500/50 transition-all duration-150 appearance-none cursor-pointer">
                  <option value="Pemula">Pemula</option>
                  <option value="Menengah">Menengah</option>
                  <option value="Mahir">Mahir</option>
                </select>
              </div>
            </div>
            <!-- Error message area -->
            <p id="formError" class="text-xs text-red-400 hidden"></p>
            <!-- Submit -->
            <div class="flex justify-end gap-3 pt-2">
              <button type="button" id="cancelFormBtn" class="px-4 py-2.5 rounded-xl bg-zinc-800/60 border border-zinc-700/50 text-sm text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800 transition-all duration-150">Batal</button>
              <button type="submit" id="submitBtn" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium shadow-lg shadow-blue-900/20 hover:bg-blue-500 transition-all duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg id="spinnerIcon" class="animate-spin hidden w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                <span id="submitText">Kirim Diskusi</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Thread list -->
      <div id="threadList" class="space-y-3">
        <?php echo implode("\n", $threadHTML); ?>
      </div>

      <p id="threadCount" class="text-center text-xs text-zinc-600 mt-8">Menampilkan <?php echo $threadCount; ?> topik diskusi</p>
    </div>
  </main>

  <!-- ========== TOAST ========== -->
  <div id="toast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-xl bg-zinc-900 border border-zinc-700/50 shadow-2xl">
    <i data-lucide="check-circle" class="w-5 h-5 text-green-400 shrink-0"></i>
    <span id="toastMsg" class="text-sm text-zinc-200">Berhasil!</span>
  </div>

  <!-- ========== SCRIPTS ========== -->
  <script>
    lucide.createIcons();

    // --- Sidebar toggle ---
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('overlay');
    document.getElementById('openSidebar').addEventListener('click', () => {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
    });
    function closeSidebar() {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    }
    document.getElementById('closeSidebar').addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
    window.addEventListener('resize', () => { if (innerWidth >= 1024) overlay.classList.add('hidden'); });

    // --- Form toggle ---
    const formPanel = document.getElementById('formPanel');
    const formError = document.getElementById('formError');
    const submitBtn = document.getElementById('submitBtn');
    const spinner   = document.getElementById('spinnerIcon');
    const submitTxt = document.getElementById('submitText');

    function openForm() {
      formPanel.classList.add('open');
      document.getElementById('fAuthor').focus();
      lucide.createIcons();
    }
    function closeForm() {
      formPanel.classList.remove('open');
      document.getElementById('discussionForm').reset();
      formError.classList.add('hidden');
    }

    document.getElementById('toggleFormBtn').addEventListener('click', () => {
      formPanel.classList.contains('open') ? closeForm() : openForm();
    });
    document.getElementById('closeFormBtn').addEventListener('click', closeForm);
    document.getElementById('cancelFormBtn').addEventListener('click', closeForm);

    // --- Helper: render single thread HTML ---
    function buildThreadHTML(t) {
      const levelMap = {
        'Pemula':   'bg-green-500/10 text-green-400 border-green-500/20',
        'Menengah': 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
        'Mahir':    'bg-red-500/10 text-red-400 border-red-500/20',
      };
      const catMap = {
        'Nahwu':    'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'Sharaf':   'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'Balaghah': 'bg-orange-500/10 text-orange-400 border-orange-500/20',
      };
      const lc = levelMap[t.level] || 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20';
      const cc = catMap[t.category] || 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20';

      return `<a href="#" class="block glass-panel rounded-xl p-5 hover:border-zinc-700/50 hover:bg-zinc-900/40 transition-all duration-150 group">
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 rounded-full bg-gradient-to-tr ${t.color} flex items-center justify-center text-sm font-semibold text-white shrink-0 mt-0.5">${t.initials}</div>
          <div class="flex-1 min-w-0">
            <h3 class="text-base font-medium text-zinc-100 group-hover:text-orange-400 transition-colors duration-150 mb-1.5">${t.title}</h3>
            <div class="flex flex-wrap items-center gap-2 mb-3">
              <span class="inline-flex items-center px-2 py-0.5 rounded-md ${cc} text-xs font-medium border">${t.category}</span>
              <span class="inline-flex items-center px-2 py-0.5 rounded-md ${lc} text-xs font-medium border">${t.level}</span>
              <span class="text-xs text-zinc-500">• ${t.timeAgo}</span>
            </div>
            <div class="flex items-center gap-4 text-xs text-zinc-500">
              <span class="inline-flex items-center gap-1"><i data-lucide="message-circle" class="w-3.5 h-3.5"></i> ${t.replies} balasan</span>
              <span class="inline-flex items-center gap-1"><i data-lucide="eye" class="w-3.5 h-3.5"></i> ${t.views}</span>
            </div>
          </div>
          <i data-lucide="chevron-right" class="w-4 h-4 text-zinc-600 group-hover:text-zinc-400 shrink-0 mt-1 transition-colors duration-150"></i>
        </div>
      </a>`;
    }

    // --- Toast ---
    function showToast(msg) {
      const toast = document.getElementById('toast');
      document.getElementById('toastMsg').textContent = msg;
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // --- Submit form via AJAX ---
    document.getElementById('discussionForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      formError.classList.add('hidden');

      const title    = document.getElementById('fTitle').value.trim();
      const author   = document.getElementById('fAuthor').value.trim() || 'Anonim';
      const category = document.getElementById('fCategory').value;
      const level    = document.getElementById('fLevel').value;

      if (!title) {
        formError.textContent = 'Judul topik wajib diisi.';
        formError.classList.remove('hidden');
        return;
      }

      // Loading state
      submitBtn.disabled = true;
      spinner.classList.remove('hidden');
      submitTxt.textContent = 'Mengirim...';

      try {
        const res = await fetch('?api=create', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ author, title, category, level }),
        });
        const result = await res.json();

        if (result.success) {
          const d = result.data;
          // Prepend ke list
          const list = document.getElementById('threadList');
          list.insertAdjacentHTML('afterbegin', buildThreadHTML({
            ...d,
            timeAgo: 'Baru saja',
          }));
          lucide.createIcons();

          // Update counter
          const countEl = document.getElementById('threadCount');
          const num = list.children.length;
          countEl.textContent = `Menampilkan ${num} topik diskusi`;

          closeForm();
          showToast('Topik diskusi berhasil ditambahkan!');

          // Scroll ke atas list
          list.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
          formError.textContent = result.message || 'Gagal mengirim.';
          formError.classList.remove('hidden');
        }
      } catch (err) {
        formError.textContent = 'Terjadi kesalahan koneksi.';
        formError.classList.remove('hidden');
      } finally {
        submitBtn.disabled = false;
        spinner.classList.add('hidden');
        submitTxt.textContent = 'Kirim Diskusi';
      }
    });
  </script>
</body>
</html>