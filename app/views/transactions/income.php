<div x-data="incomePage()" x-init="init()" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">💰 Pemasukan</h2>
            <p class="text-sm text-slate-400">Total: <span class="text-emerald-400 font-semibold"><?= Format::rupiah(array_sum(array_column($transactions, 'amount'))) ?></span> (<?= $total ?> transaksi)</p>
        </div>
        <button @click="showModal=true" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pemasukan
        </button>
    </div>

    <!-- Filters -->
    <form method="GET" class="glass rounded-2xl p-4 flex flex-wrap gap-3">
        <select name="category" class="flex-1 min-w-[140px] px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat ?>" <?= ($filters['category']==$cat)?'selected':'' ?>><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']) ?>"
               class="flex-1 min-w-[140px] px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
        <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']) ?>"
               class="flex-1 min-w-[140px] px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
        <button type="submit" class="btn-primary px-4 py-2 rounded-xl text-white text-sm font-semibold">Filter</button>
        <a href="<?= BASE_URL ?>/income" class="px-4 py-2 rounded-xl bg-white/5 text-slate-400 text-sm hover:bg-white/10 transition">Reset</a>
    </form>

    <!-- Transactions List -->
    <?php if (empty($transactions)): ?>
    <div class="glass rounded-2xl p-12 text-center">
        <div class="text-6xl mb-4">📭</div>
        <p class="text-slate-900 dark:text-white font-semibold text-lg">Belum ada pemasukan</p>
        <p class="text-slate-400 text-sm mt-1">Yuk catat pemasukan pertamamu! 💰</p>
        <button @click="showModal=true" class="mt-4 btn-primary px-6 py-2.5 rounded-xl text-white text-sm font-semibold">+ Tambah Sekarang</button>
    </div>
    <?php else: ?>
    <div class="glass rounded-2xl overflow-hidden">
        <div class="hidden md:grid grid-cols-5 px-5 py-3 border-b border-white/5 text-xs text-slate-500 uppercase tracking-wide font-medium">
            <div>Kategori</div><div>Catatan</div><div>Tanggal</div><div class="text-right">Nominal</div><div class="text-right">Aksi</div>
        </div>
        <div class="divide-y divide-white/5">
            <?php foreach ($transactions as $tx): ?>
            <div class="flex flex-col md:grid md:grid-cols-5 items-start md:items-center px-5 py-4 hover:bg-white/5 transition gap-2 md:gap-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-base flex-shrink-0"
                         style="background:<?= Format::categoryColor($tx['category']) ?>22">
                        <?= Format::categoryIcon($tx['category']) ?>
                    </div>
                    <span class="text-sm font-medium text-slate-900 dark:text-white"><?= htmlspecialchars($tx['category']) ?></span>
                </div>
                <div class="text-sm text-slate-400 truncate md:px-2"><?= htmlspecialchars($tx['description'] ?: '—') ?></div>
                <div class="text-xs text-slate-400"><?= Format::date($tx['transaction_date']) ?></div>
                <div class="text-right font-semibold text-emerald-400 text-sm">+<?= Format::rupiah((float)$tx['amount']) ?></div>
                <div class="flex justify-end gap-2">
                    <button @click="openEdit(<?= htmlspecialchars(json_encode($tx)) ?>)"
                            class="text-xs px-3 py-1.5 rounded-lg bg-primary-500/10 text-primary-400 hover:bg-primary-500/20 transition">Edit</button>
                    <button @click="deleteItem(<?= $tx['id'] ?>)"
                            class="text-xs px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition">Hapus</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="flex justify-center gap-2">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&category=<?= urlencode($filters['category']) ?>&date_from=<?= urlencode($filters['date_from']) ?>&date_to=<?= urlencode($filters['date_to']) ?>"
           class="w-9 h-9 flex items-center justify-center rounded-xl text-sm <?= $i==$page ? 'btn-primary text-white font-bold' : 'glass text-slate-400 hover:text-white' ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Add Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
        <div class="absolute inset-0 bg-black/70" @click="showModal=false"></div>
        <div class="relative glass rounded-2xl p-6 w-full max-w-md shadow-2xl" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-slate-900 dark:text-white text-lg">💰 Tambah Pemasukan</h3>
                <button @click="showModal=false" class="text-slate-400 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <form @submit.prevent="submitAdd" class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Kategori</label>
                    <select x-model="form.category" class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400" required>
                        <?php foreach ($categories as $cat): ?><option value="<?= $cat ?>"><?= Format::categoryIcon($cat) ?> <?= $cat ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Nominal (Rp)</label>
                    <input type="number" x-model="form.amount" placeholder="0" min="1" required
                           class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Tanggal</label>
                    <input type="date" x-model="form.date" required
                           class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Catatan (opsional)</label>
                    <input type="text" x-model="form.description" placeholder="Keterangan..."
                           class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <button type="submit" :disabled="loading" class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm">
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan Pemasukan'"></span>
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="showEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition>
        <div class="absolute inset-0 bg-black/70" @click="showEdit=false"></div>
        <div class="relative glass rounded-2xl p-6 w-full max-w-md shadow-2xl" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-slate-900 dark:text-white text-lg">✏️ Edit Pemasukan</h3>
                <button @click="showEdit=false" class="text-slate-400 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <form @submit.prevent="submitEdit" class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Kategori</label>
                    <select x-model="editForm.category" class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                        <?php foreach ($categories as $cat): ?><option value="<?= $cat ?>"><?= $cat ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Nominal</label>
                    <input type="number" x-model="editForm.amount" min="1" required class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Tanggal</label>
                    <input type="date" x-model="editForm.date" required class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Catatan</label>
                    <input type="text" x-model="editForm.description" class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:outline-none focus:border-primary-400">
                </div>
                <button type="submit" :disabled="loading" class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm">
                    <span x-text="loading ? 'Menyimpan...' : 'Update Pemasukan'"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function incomePage() {
    return {
        showModal: false, showEdit: false, loading: false,
        form: { category: '<?= $categories[0] ?? 'Gaji' ?>', amount: '', date: '<?= date('Y-m-d') ?>', description: '' },
        editForm: { id:'', category:'', amount:'', date:'', description:'' },
        init() {},
        openEdit(tx) {
            this.editForm = { id:tx.id, category:tx.category, amount:tx.amount, date:tx.transaction_date, description:tx.description||'' };
            this.showEdit = true;
        },
        async submitAdd() {
            this.loading = true;
            const r = await apiPost('<?= BASE_URL ?>/income/store', {
                category: this.form.category, amount: this.form.amount,
                transaction_date: this.form.date, description: this.form.description
            });
            this.loading = false;
            if (r.success) { showToast(r.message); this.showModal=false; setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        },
        async submitEdit() {
            this.loading = true;
            const r = await apiPost('<?= BASE_URL ?>/income/update', {
                id: this.editForm.id, category: this.editForm.category,
                amount: this.editForm.amount, transaction_date: this.editForm.date,
                description: this.editForm.description
            });
            this.loading = false;
            if (r.success) { showToast(r.message); this.showEdit=false; setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        },
        async deleteItem(id) {
            if (!confirm('Hapus transaksi ini?')) return;
            const r = await apiPost('<?= BASE_URL ?>/income/delete', { id });
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        }
    }
}
</script>
