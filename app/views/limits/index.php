<div x-data="limitsPage()" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">🚧 Budget & Limit</h2>
            <p class="text-sm text-slate-400">Atur batas pengeluaran bulan <?= Format::date("$year-$month-01", 'F Y') ?></p>
        </div>
        <button @click="showAdd=true" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Set Limit Baru
        </button>
    </div>

    <!-- Limits Grid -->
    <?php if (empty($limits)): ?>
    <div class="glass rounded-3xl p-12 text-center">
        <div class="text-6xl mb-4">🛡️</div>
        <p class="text-slate-900 dark:text-white font-semibold text-lg">Belum ada limit budget</p>
        <p class="text-slate-400 text-sm mt-1 max-w-sm mx-auto">Cegah boros dengan membatasi pengeluaran per kategori. Kami akan ingatkan jika limit hampir habis.</p>
        <button @click="showAdd=true" class="mt-6 btn-primary px-6 py-2.5 rounded-xl text-white text-sm font-semibold">Mulai Atur Budget</button>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($limits as $limit): 
            $pct = $limit['percent'];
            $color = $pct >= 100 ? '#EF4444' : ($pct >= 80 ? '#F59E0B' : '#10B981');
            $icon = Format::categoryIcon($limit['category']);
        ?>
        <div class="glass rounded-3xl p-5 relative overflow-hidden group">
            <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                <button @click="openEdit(<?= htmlspecialchars(json_encode($limit)) ?>)" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-slate-900 dark:text-white hover:bg-primary-500 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                <button @click="deleteLimit(<?= $limit['id'] ?>)" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-slate-900 dark:text-white hover:bg-red-500 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl bg-white/5 border border-white/10">
                    <?= $icon ?>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg"><?= htmlspecialchars($limit['category']) ?></h3>
                    <p class="text-xs text-slate-400">Limit Bulanan</p>
                </div>
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex justify-between items-end">
                    <span class="text-2xl font-bold font-mono" style="color:<?= $color ?>"><?= $pct ?>%</span>
                    <span class="text-xs text-slate-400">Digunakan</span>
                </div>
                <div class="w-full h-3 bg-white/10 rounded-full overflow-hidden shadow-inner">
                    <div class="h-full rounded-full transition-all duration-1000"
                         style="width: <?= min(100, $pct) ?>%; background: <?= $color ?>"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-white/5">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider mb-1">Terpakai</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white"><?= Format::rupiah((float)$limit['spent'], true) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider mb-1">Limit Total</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white"><?= Format::rupiah((float)$limit['limit_amount'], true) ?></p>
                </div>
            </div>

            <?php if ($pct >= 100): ?>
            <div class="mt-4 p-2 bg-red-500/20 rounded-lg border border-red-500/30 text-center">
                <p class="text-xs font-semibold text-red-400">🚨 Limit Terlampaui!</p>
            </div>
            <?php elseif ($pct >= 80): ?>
            <div class="mt-4 p-2 bg-yellow-500/20 rounded-lg border border-yellow-500/30 text-center">
                <p class="text-xs font-semibold text-yellow-400">⚠️ Anggaran hampir habis</p>
            </div>
            <?php else: ?>
            <div class="mt-4 p-2 bg-emerald-500/10 rounded-lg border border-emerald-500/20 text-center">
                <p class="text-xs font-semibold text-emerald-400">✅ Pengeluaran aman</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Modal Form -->
    <div x-show="showAdd" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition style="display:none;">
        <div class="absolute inset-0 bg-black/70" @click="showAdd=false"></div>
        <div class="relative glass rounded-3xl p-6 w-full max-w-md shadow-2xl" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-slate-900 dark:text-white text-lg" x-text="editId ? '✏️ Edit Limit' : '🚧 Set Limit Baru'"></h3>
                <button @click="showAdd=false" class="text-slate-400 hover:text-slate-900 dark:hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            
            <form @submit.prevent="submitLimit" class="space-y-4">
                <div x-show="!editId">
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Kategori</label>
                    <select x-model="form.category" class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400" required>
                        <?php foreach ($categories as $cat): ?><option value="<?= $cat ?>"><?= Format::categoryIcon($cat) ?> <?= $cat ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div x-show="editId" class="mb-4">
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Kategori</label>
                    <div class="px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-slate-500 dark:text-slate-300 text-sm font-medium" x-text="form.category"></div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Limit Maksimal (Rp)</label>
                    <input type="number" x-model="form.limit_amount" placeholder="Contoh: 1000000" min="1000" required
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white font-bold font-mono text-lg focus:border-primary-400 focus:outline-none">
                    <p class="text-[10px] text-slate-500 mt-1">Kami akan memberi peringatan jika penggunaan mencapai 80%</p>
                </div>

                <button type="submit" :disabled="loading" class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm mt-4">
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan Limit'"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function limitsPage() {
    return {
        showAdd: false, loading: false, editId: null,
        form: { category: 'Makanan', limit_amount: '' },
        
        openEdit(limit) {
            this.editId = limit.id;
            this.form.category = limit.category;
            this.form.limit_amount = limit.limit_amount;
            this.showAdd = true;
        },
        async submitLimit() {
            this.loading = true;
            const url = this.editId ? '<?= BASE_URL ?>/limits/update' : '<?= BASE_URL ?>/limits/store';
            const data = { category: this.form.category, limit_amount: this.form.limit_amount };
            if (this.editId) data.id = this.editId;

            const r = await apiPost(url, data);
            this.loading = false;
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        },
        async deleteLimit(id) {
            if (!confirm('Hapus limit untuk kategori ini?')) return;
            const r = await apiPost('<?= BASE_URL ?>/limits/delete', { id });
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        }
    }
}
</script>
