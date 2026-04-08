<?php
session_start();


require_once 'classes/CetakLaporan.php';
require_once 'classes/User.php';
require_once 'classes/Mahasiswa.php';
require_once 'classes/Dosen.php';

 
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    unset($_SESSION['mahasiswa']);
    unset($_SESSION['matakuliah']);
    header("Location: index.php?p=dashboard&msg=reset");
    exit;
}

// 2. Inisialisasi Database (Session)
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [];
}
if (!isset($_SESSION['matakuliah'])) {
    // Data default mata kuliah
    $_SESSION['matakuliah'] = [
        'MK01' => ['nama' => 'Pemograman Berorientasi Objek', 'sks' => 3],
        'MK02' => ['nama' => 'Desain Grafis', 'sks' => 4],
        'MK03' => ['nama' => 'Kewarganegaraan', 'sks' => 3]
    ];
}

$message = "";


if (isset($_GET['msg']) && $_GET['msg'] == 'reset') {
    $message = "Semua data berhasil di-reset ke pengaturan awal!";
}

// 3. Handle Logika Form Submit (CRUD)
if (isset($_POST['add_mhs'])) {
    $id = $_POST['nim'];
    $nama = $_POST['nama'];
    $_SESSION['mahasiswa'][$id] = ['nama' => $nama, 'nilai' => []];
    $message = "Mahasiswa $nama berhasil ditambahkan!";
}

if (isset($_POST['add_mk'])) {
    $id = strtoupper($_POST['mk_id']);
    $nama = $_POST['mk_nama'];
    $sks = (int)$_POST['mk_sks'];
    $_SESSION['matakuliah'][$id] = ['nama' => $nama, 'sks' => $sks];
    $message = "Mata Kuliah $nama berhasil ditambahkan!";
}

if (isset($_GET['del_mk'])) {
    $id = $_GET['del_mk'];
    unset($_SESSION['matakuliah'][$id]);
    $message = "Mata Kuliah berhasil dihapus!";
}

if (isset($_GET['del_mhs'])) {
    $id = $_GET['del_mhs'];
    if(isset($_SESSION['mahasiswa'][$id])) {
        unset($_SESSION['mahasiswa'][$id]);
        $message = "Data mahasiswa berhasil dihapus!";
    }
}

if (isset($_POST['add_nilai'])) {
    $nim = $_POST['nim'];
    $mkId = $_POST['mk_id'];
    $skor = $_POST['skor'];
    if (isset($_SESSION['mahasiswa'][$nim])) {
        $_SESSION['mahasiswa'][$nim]['nilai'][$mkId] = $skor;
        $message = "Nilai berhasil diupdate!";
    }
}

// 4. Sistem Routing
$page = isset($_GET['p']) ? $_GET['p'] : 'dashboard';

$allowed_pages = ['dashboard', 'mahasiswa', 'matakuliah', 'nilai', 'khs'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</head>
<body class="bg-[#f8fafc] h-screen flex overflow-hidden text-slate-800 antialiased">

    <aside class="w-64 bg-slate-950 border-r border-slate-900 flex-col hidden md:flex relative z-20 shadow-2xl">
        <div class="h-20 flex items-center px-6 border-b border-white/5">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-fuchsia-500 to-rose-500 flex items-center justify-center text-white mr-3 shadow-lg shadow-fuchsia-500/30">
                <i class="fas fa-meteor text-sm"></i>
            </div>
            <span class="text-white text-lg font-bold tracking-wide">SIAKAD<span class="text-fuchsia-400"></span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-3 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-3">Menu Utama</p>
            
            <a href="?p=dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 <?php echo $page == 'dashboard' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-500/25' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'; ?>">
                <i class="fas fa-chart-pie w-5 text-center <?php echo $page == 'dashboard' ? 'text-white' : ''; ?>"></i> 
                <span class="font-medium text-sm">Dashboard</span>
            </a>
            
            <a href="?p=mahasiswa" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 <?php echo $page == 'mahasiswa' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-500/25' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'; ?>">
                <i class="fas fa-users w-5 text-center <?php echo $page == 'mahasiswa' ? 'text-white' : ''; ?>"></i> 
                <span class="font-medium text-sm">Data Mahasiswa</span>
            </a>
            
            <a href="?p=matakuliah" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 <?php echo $page == 'matakuliah' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-500/25' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'; ?>">
                <i class="fas fa-book-open w-5 text-center <?php echo $page == 'matakuliah' ? 'text-white' : ''; ?>"></i> 
                <span class="font-medium text-sm">Mata Kuliah</span>
            </a>
            
            <p class="px-3 text-[11px] font-bold text-slate-500 uppercase tracking-widest mt-6 mb-3">Akademik</p>
            
            <a href="?p=nilai" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 <?php echo $page == 'nilai' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-500/25' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'; ?>">
                <i class="fas fa-star w-5 text-center <?php echo $page == 'nilai' ? 'text-white' : ''; ?>"></i> 
                <span class="font-medium text-sm">Input Nilai</span>
            </a>
            
            <a href="?p=khs" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 <?php echo $page == 'khs' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-lg shadow-fuchsia-500/25' : 'text-slate-400 hover:bg-white/5 hover:text-slate-100'; ?>">
                <i class="fas fa-file-invoice w-5 text-center <?php echo $page == 'khs' ? 'text-white' : ''; ?>"></i> 
                <span class="font-medium text-sm">Cetak KHS</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/5">
            <a href="?action=reset" onclick="return confirm('PENTING: Apakah Anda yakin ingin MENGHAPUS SEMUA DATA?')" class="flex items-center justify-center gap-2 w-full bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white px-4 py-2.5 rounded-xl transition-all duration-300 font-bold text-sm mb-3 group">
                <i class="fas fa-trash-arrow-up group-hover:animate-bounce"></i> Reset Data
            </a>
            
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-xl p-4 text-center border border-white/5 shadow-inner">
                <p class="text-xs font-bold text-fuchsia-400">Sistem Akademik</p>
                <p class="text-[10px] text-slate-500 mt-1">Versi 2.0 &copy; 2026</p>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 bg-[#f8fafc] relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-fuchsia-400/5 rounded-full blur-3xl -z-10 pointer-events-none"></div>
        <div class="absolute top-40 left-20 w-72 h-72 bg-violet-400/5 rounded-full blur-3xl -z-10 pointer-events-none"></div>
        
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200/60 flex items-center justify-between px-6 lg:px-10 sticky top-0 z-10 shrink-0">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-500 hover:text-violet-600 transition-colors">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div>
                    <h1 class="text-xl lg:text-2xl font-black text-slate-800 capitalize tracking-tight flex items-center gap-2">
                        <?php echo str_replace('_', ' ', $page); ?>
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="?action=reset" onclick="return confirm('Yakin ingin mereset semua data aplikasi?')" class="h-10 px-3 md:px-4 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 hover:bg-rose-500 hover:text-white transition-all font-bold text-sm shadow-sm gap-2">
                    <i class="fas fa-power-off"></i> <span class="hidden md:inline">Reset</span>
                </a>

                <div class="hidden sm:block text-right ml-2 border-l border-slate-200 pl-4">
                    <div class="text-sm font-bold text-slate-700">Administrator</div>
                    <div class="text-xs text-fuchsia-500 font-bold">ADMIN</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-fuchsia-100 to-rose-100 border border-fuchsia-200 flex items-center justify-center text-fuchsia-600 font-black shadow-sm">
                    A
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 lg:p-10 z-0">
            
            <?php if ($message): ?>
            <div class="mb-6 bg-gradient-to-r <?php echo (isset($_GET['msg']) && $_GET['msg'] == 'reset') ? 'from-amber-500 to-orange-500 shadow-orange-500/20' : 'from-emerald-500 to-teal-500 shadow-emerald-500/20'; ?> rounded-xl p-4 flex items-start sm:items-center justify-between shadow-lg text-white transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                        <i class="fas <?php echo (isset($_GET['msg']) && $_GET['msg'] == 'reset') ? 'fa-rotate-right' : 'fa-check'; ?> text-sm"></i>
                    </div>
                    <p class="text-sm font-bold"><?php echo $message; ?></p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-white/70 hover:text-white transition-colors ml-4 focus:outline-none">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php endif; ?>

            <div class="w-full">
                <?php include "views/{$page}.php"; ?>
            </div>

        </div>
    </main>

</body>
</html>