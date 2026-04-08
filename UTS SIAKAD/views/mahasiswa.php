<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow p-6 lg:col-span-1 h-fit">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center"><i class="fas fa-user-plus"></i></div>
            <h3 class="text-lg font-black text-slate-800">Tambah Mhs</h3>
        </div>
        <form action="?p=mahasiswa" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">NIM</label>
                <input type="text" name="nim" required placeholder="Contoh: 10123001" class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-violet-500/20 focus:border-violet-500 outline-none text-sm transition-all bg-slate-50 focus:bg-white text-slate-800 font-medium">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama..." class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:ring-4 focus:ring-violet-500/20 focus:border-violet-500 outline-none text-sm transition-all bg-slate-50 focus:bg-white text-slate-800 font-medium">
            </div>
            <button type="submit" name="add_mhs" class="w-full bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white font-bold py-3 rounded-xl transition-all transform hover:-translate-y-0.5 text-sm shadow-lg shadow-fuchsia-500/30 mt-2">
                Simpan Mahasiswa
            </button>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow lg:col-span-2 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-white">
            <h3 class="text-lg font-black text-slate-800">Database Mahasiswa</h3>
            <span class="bg-violet-50 border border-violet-100 text-violet-600 text-xs font-black px-3 py-1 rounded-lg"><?= count($_SESSION['mahasiswa']); ?> Data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-500 uppercase tracking-wider text-[11px] font-bold">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">NIM</th>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-slate-700">
                    <?php if (empty($_SESSION['mahasiswa'])): ?>
                        <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 font-medium">Data mahasiswa masih kosong</td></tr>
                    <?php else: ?>
                        <?php $no=1; foreach($_SESSION['mahasiswa'] as $nim => $mhs): ?>
                        <tr class="hover:bg-violet-50/30 transition-colors">
                            <td class="px-6 py-4 text-slate-400 font-bold"><?= $no++; ?></td>
                            <td class="px-6 py-4 font-black text-violet-600"><?= $nim; ?></td>
                            <td class="px-6 py-4 font-medium"><?= $mhs['nama']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="?p=mahasiswa&del_mhs=<?= $nim; ?>" onclick="return confirm('Yakin hapus data ini?')" class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-rose-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Hapus">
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