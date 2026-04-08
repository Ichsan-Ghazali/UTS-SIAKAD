<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow p-6 lg:col-span-1 h-fit">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center"><i class="fas fa-book-medical"></i></div>
            <h3 class="text-lg font-black text-slate-800">Tambah MK</h3>
        </div>
        <form action="?p=matakuliah" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Kode MK</label>
                <input type="text" name="mk_id" required placeholder="Contoh: MK04" class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 outline-none text-sm transition-all bg-slate-50 focus:bg-white text-slate-800 uppercase font-bold">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Nama Mata Kuliah</label>
                <input type="text" name="mk_nama" required placeholder="Contoh: Algoritma" class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 outline-none text-sm transition-all bg-slate-50 focus:bg-white text-slate-800 font-medium">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">SKS</label>
                <select name="mk_sks" required class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 outline-none text-sm transition-all bg-slate-50 focus:bg-white text-slate-800 font-medium cursor-pointer">
                    <option value="1">1 SKS</option>
                    <option value="2">2 SKS</option>
                    <option value="3" selected>3 SKS</option>
                    <option value="4">4 SKS</option>
                    <option value="6">6 SKS</option>
                </select>
            </div>
            <button type="submit" name="add_mk" class="w-full bg-gradient-to-r from-rose-500 to-fuchsia-600 hover:from-rose-600 hover:to-fuchsia-700 text-white font-bold py-3 rounded-xl transition-all transform hover:-translate-y-0.5 text-sm shadow-lg shadow-rose-500/30 mt-2">
                Simpan Mata Kuliah
            </button>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow lg:col-span-2 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-white">
            <h3 class="text-lg font-black text-slate-800">Daftar Mata Kuliah</h3>
            <span class="bg-rose-50 border border-rose-100 text-rose-500 text-xs font-black px-3 py-1 rounded-lg"><?= count($_SESSION['matakuliah']); ?> MK</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-500 uppercase tracking-wider text-[11px] font-bold">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">Kode MK</th>
                        <th class="px-6 py-4">Nama Mata Kuliah</th>
                        <th class="px-6 py-4 text-center">SKS</th>
                        <th class="px-6 py-4 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    <?php if (empty($_SESSION['matakuliah'])): ?>
                        <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400 font-medium">Belum ada data mata kuliah</td></tr>
                    <?php else: ?>
                        <?php $no=1; foreach($_SESSION['matakuliah'] as $id => $mk): ?>
                        <tr class="hover:bg-rose-50/30 transition-colors">
                            <td class="px-6 py-4 text-slate-400 font-bold"><?= $no++; ?></td>
                            <td class="px-6 py-4 font-black"><span class="bg-rose-100/50 text-rose-600 px-2 py-1 rounded-md text-xs"><?= $id; ?></span></td>
                            <td class="px-6 py-4 font-medium"><?= $mk['nama']; ?></td>
                            <td class="px-6 py-4 text-center"><span class="font-black text-slate-800"><?= $mk['sks']; ?></span></td>
                            <td class="px-6 py-4 text-center">
                                <a href="?p=matakuliah&del_mk=<?= $id; ?>" onclick="return confirm('Yakin hapus MK ini?')" class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-rose-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>