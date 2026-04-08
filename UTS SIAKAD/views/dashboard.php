<?php
$jml_mhs = count($_SESSION['mahasiswa']);
$jml_mk = count($_SESSION['matakuliah']);
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow p-6 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl bg-violet-50 flex items-center justify-center text-violet-600 shrink-0">
            <i class="fas fa-users text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Mahasiswa</p>
            <p class="text-3xl font-black text-slate-800 mt-1"><?= $jml_mhs; ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow p-6 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl bg-fuchsia-50 flex items-center justify-center text-fuchsia-500 shrink-0">
            <i class="fas fa-book-open text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">Mata Kuliah</p>
            <p class="text-3xl font-black text-slate-800 mt-1"><?= $jml_mk; ?></p>
        </div>
    </div>

    <div class="bg-gradient-to-br from-violet-600 via-fuchsia-600 to-rose-500 rounded-2xl shadow-xl shadow-fuchsia-500/20 p-6 flex flex-col justify-center relative overflow-hidden text-white md:col-span-2 lg:col-span-1">
        <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -left-6 -bottom-6 w-32 h-32 bg-black/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10">
            <span class="px-2.5 py-1 bg-white/20 rounded-md text-[10px] font-bold tracking-widest uppercase mb-3 inline-block backdrop-blur-sm">System Ready</span>
            <h3 class="text-xl font-black mb-1">Selamat Datang! 👋</h3>
            <p class="text-white/80 text-sm font-medium">Sistem Informasi Akademik dengan performa optimal siap digunakan.</p>
        </div>
        <i class="fas fa-rocket absolute -right-2 -bottom-2 text-7xl text-white/10 rotate-12"></i>
    </div>
</div>