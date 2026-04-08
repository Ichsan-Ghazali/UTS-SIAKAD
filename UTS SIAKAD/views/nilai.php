<div class="max-w-xl mx-auto bg-white border border-slate-100 rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden transform transition-all">
    <div class="bg-gradient-to-r from-violet-600 via-fuchsia-600 to-rose-500 p-8 text-white flex justify-between items-center relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/20 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            <h3 class="text-2xl font-black tracking-tight">Input Nilai</h3>
            <p class="text-white/80 text-sm font-medium mt-1">Berikan penilaian objektif untuk mahasiswa.</p>
        </div>
        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center relative z-10 shadow-inner">
            <i class="fas fa-star text-2xl"></i>
        </div>
    </div>
    
    <div class="p-8">
        <form action="?p=nilai" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Pilih Mahasiswa</label>
                <select name="nim" required class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-violet-500/20 focus:border-violet-500 outline-none text-sm bg-slate-50 focus:bg-white text-slate-800 font-medium cursor-pointer">
                    <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                    <?php foreach($_SESSION['mahasiswa'] as $nim => $mhs): ?>
                        <option value="<?= $nim; ?>"><?= $nim; ?> - <?= $mhs['nama']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Pilih Mata Kuliah</label>
                <select name="mk_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-violet-500/20 focus:border-violet-500 outline-none text-sm bg-slate-50 focus:bg-white text-slate-800 font-medium cursor-pointer">
                    <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
                    <?php foreach($_SESSION['matakuliah'] as $id => $mk): ?>
                        <option value="<?= $id; ?>"><?= $id; ?> - <?= $mk['nama']; ?> (<?= $mk['sks']; ?> SKS)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Nilai Akhir (Angka / Huruf)</label>
                <input type="text" name="skor" required placeholder="A, B+, 85, dll..." class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-violet-500/20 focus:border-violet-500 outline-none text-sm bg-slate-50 focus:bg-white text-slate-800 uppercase font-black text-lg">
            </div>

            <div class="pt-4">
                <button type="submit" name="add_nilai" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-3.5 rounded-xl transition-all transform hover:-translate-y-0.5 text-sm shadow-xl shadow-slate-900/20 flex items-center justify-center gap-2">
                    <i class="fas fa-save text-violet-400"></i> Publikasikan Nilai
                </button>
            </div>
        </form>
    </div>
</div>