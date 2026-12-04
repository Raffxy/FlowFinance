<div x-data="savingsPage()" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">🎯 Savings Goals</h2>
            <p class="text-sm text-slate-400">Wujudkan mimpimu satu per satu!</p>
        </div>
        <button @click="showAdd=true" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Target Baru
        </button>
    </div>

    <!-- Goals Grid -->
    <?php if (empty($goals)): ?>
    <div class="glass rounded-3xl p-12 text-center">
        <div class="text-6xl mb-4">🏝️</div>
        <p class="text-slate-900 dark:text-white font-semibold text-lg">Belum ada target tabungan</p>
        <p class="text-slate-400 text-sm mt-1 max-w-sm mx-auto">Mulai rencanakan liburan, beli gadget baru, atau dana darurat sekarang.</p>
        <button @click="showAdd=true" class="mt-6 btn-primary px-6 py-2.5 rounded-xl text-white text-sm font-semibold">Buat Target Pertamamu</button>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($goals as $goal): 
            $pct = Format::percent((float)$goal['current_amount'], (float)$goal['target_amount']);
            $isDone = $goal['status'] === 'completed' || $pct >= 100;
        ?>
        <div class="glass rounded-3xl p-5 relative overflow-hidden group cursor-pointer hover:-translate-y-1 transition duration-300"
             @click="openDetail(<?= htmlspecialchars(json_encode($goal)) ?>)">
            
            <!-- Confetti / Done state background -->
            <?php if ($isDone): ?>
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-transparent z-0"></div>
            <?php endif; ?>

            <div class="relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shadow-lg"
                         style="background: linear-gradient(135deg, <?= $goal['color'] ?>, <?= $goal['color'] ?>99)">
                        <?= $goal['icon'] ?>
                    </div>
                    <?php if ($isDone): ?>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">TERCAPAI 🎉</span>
                    <?php else: ?>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block mb-0.5">Progress</span>
                        <span class="font-bold text-slate-900 dark:text-white text-lg"><?= $pct ?>%</span>
                    </div>
                    <?php endif; ?>
                </div>

                <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-1 truncate"><?= htmlspecialchars($goal['title']) ?></h3>
                <p class="text-sm text-slate-400 mb-6 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Terkumpul: <span class="text-slate-900 dark:text-white font-semibold"><?= Format::rupiah((float)$goal['current_amount'], true) ?></span>
                </p>

                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs text-slate-400 font-medium">
                        <span>Target</span>
                        <span><?= Format::rupiah((float)$goal['target_amount']) ?></span>
                    </div>
                    <div class="w-full h-2.5 bg-white/10 rounded-full overflow-hidden relative shadow-inner">
                        <div class="absolute top-0 left-0 h-full rounded-full transition-all duration-1000"
                             style="width: <?= min(100, $pct) ?>%; background: <?= $isDone ? '#10B981' : $goal['color'] ?>;">
                             <?php if (!$isDone): ?><div class="absolute inset-0 bg-white/20 w-full animate-[shimmer_2s_infinite]"></div><?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($goal['deadline']) && !$isDone): 
                    $days = Format::daysUntil($goal['deadline']);
                ?>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Deadline</span>
                    <span class="<?= $days < 7 ? 'text-red-400' : 'text-slate-300' ?> font-medium">
                        <?= $days < 0 ? 'Terlewat ' . abs($days) . ' hari' : $days . ' hari lagi' ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Modal Add/Edit Goal -->
    <div x-show="showAdd" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition style="display:none;">
        <div class="absolute inset-0 bg-black/70" @click="showAdd=false"></div>
        <div class="relative glass rounded-3xl p-6 w-full max-w-md shadow-2xl max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-slate-900 dark:text-white text-lg" x-text="editId ? '✏️ Edit Target' : '🎯 Buat Target Baru'"></h3>
                <button @click="showAdd=false" class="text-slate-400 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            
            <form @submit.prevent="submitGoal" class="space-y-4">
                <div class="flex gap-3 mb-4">
                    <div class="w-1/4">
                        <label class="block text-xs text-slate-400 mb-1.5 font-medium">Icon</label>
                        <select x-model="form.icon" class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-xl focus:border-primary-400">
                            <option value="🎯">🎯</option><option value="💻">💻</option><option value="📱">📱</option>
                            <option value="🚗">🚗</option><option value="🏠">🏠</option><option value="🏝️">🏝️</option>
                            <option value="🎓">🎓</option><option value="💍">💍</option><option value="🏍️">🏍️</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-slate-400 mb-1.5 font-medium">Warna Label</label>
                        <div class="flex gap-2 items-center h-10">
                            <template x-for="c in colors" :key="c">
                                <button type="button" @click="form.color=c" class="w-6 h-6 rounded-full border-2 transition-all"
                                        :class="form.color===c ? 'border-white scale-110' : 'border-transparent'"
                                        :style="`background-color:${c}`"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Impianmu</label>
                    <input type="text" x-model="form.title" placeholder="Contoh: Beli Macbook Pro" required
                           class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Target Terkumpul (Rp)</label>
                    <input type="number" x-model="form.target" placeholder="25000000" min="1000" required
                           class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-bold font-mono focus:border-primary-400 focus:outline-none">
                </div>

                <div x-show="!editId">
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Sudah Ada Tabungan? (opsional)</label>
                    <input type="number" x-model="form.initial" placeholder="0" min="0"
                           class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Deadline / Tenggat Waktu (opsional)</label>
                    <input type="date" x-model="form.deadline"
                           class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>

                <button type="submit" :disabled="loading" class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm mt-4">
                    <span x-text="loading ? 'Menyimpan...' : 'Simpan Target'"></span>
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Detail Goal (Add Progress) -->
    <div x-show="showDetail" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition style="display:none;">
        <div class="absolute inset-0 bg-black/70" @click="showDetail=false"></div>
        <div class="relative glass rounded-3xl p-6 w-full max-w-md shadow-2xl" @click.stop>
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl" :style="`background:${selected.color}40`">
                        <span x-text="selected.icon"></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg leading-tight" x-text="selected.title"></h3>
                        <p class="text-xs text-slate-400 mt-1">Target: <span class="text-white" x-text="formatRupiah(selected.target_amount)"></span></p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button @click="openEditFromDetail()" class="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                    <button @click="showDetail=false" class="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>

            <!-- Progress Update Form -->
            <div class="bg-dark-800/50 rounded-2xl p-4 border border-white/5 mb-6">
                <h4 class="text-sm font-semibold text-white mb-3 text-center">Update Progress Tabungan</h4>
                <div class="flex gap-2 p-1 bg-white/5 rounded-xl mb-4">
                    <button @click="progressType='deposit'" class="flex-1 py-1.5 text-xs font-medium rounded-lg transition" :class="progressType==='deposit'?'bg-emerald-500 text-white':'text-slate-400 hover:text-white'">+ Nabung</button>
                    <button @click="progressType='withdraw'" class="flex-1 py-1.5 text-xs font-medium rounded-lg transition" :class="progressType==='withdraw'?'bg-red-500 text-white':'text-slate-400 hover:text-white'">- Ambil</button>
                </div>
                <form @submit.prevent="submitProgress">
                    <div class="relative mb-3">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                        <input type="number" x-model="progressAmount" min="1" placeholder="0" required
                               class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white font-mono focus:border-primary-400 focus:outline-none">
                    </div>
                    <button type="submit" :disabled="loading" class="w-full py-2.5 rounded-xl text-white font-semibold text-sm transition"
                            :class="progressType==='deposit' ? 'bg-emerald-500 hover:bg-emerald-600' : 'bg-red-500 hover:bg-red-600'">
                        <span x-text="loading ? 'Memproses...' : (progressType==='deposit' ? 'Simpan Uang' : 'Ambil Uang')"></span>
                    </button>
                </form>
            </div>

            <!-- History List -->
            <div>
                <h4 class="text-xs font-medium text-slate-400 mb-3 uppercase tracking-wider">Riwayat Tabungan</h4>
                <div class="space-y-3 max-h-40 overflow-y-auto pr-2">
                    <template x-if="history.length===0">
                        <p class="text-xs text-center text-slate-500 italic">Belum ada riwayat</p>
                    </template>
                    <template x-for="h in history" :key="h.id">
                        <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2 last:border-0">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center text-[10px]"
                                     :class="h.type==='deposit'?'bg-emerald-500/20 text-emerald-400':'bg-red-500/20 text-red-400'"
                                     x-text="h.type==='deposit'?'+':'-'"></div>
                                <span class="text-slate-300 text-xs" x-text="h.created_at.split(' ')[0]"></span>
                            </div>
                            <span class="font-medium font-mono" :class="h.type==='deposit'?'text-emerald-400':'text-red-400'"
                                  x-text="(h.type==='deposit'?'+':'-') + formatRupiah(h.amount)"></span>
                        </div>
                    </template>
                </div>
            </div>
            
            <div class="mt-6 text-center border-t border-white/5 pt-4">
                <button @click="deleteGoal()" class="text-xs text-red-400 hover:underline">Hapus Target Ini</button>
            </div>
        </div>
    </div>
</div>

<script>
function savingsPage() {
    return {
        showAdd: false, showDetail: false, loading: false,
        colors: ['#38BDF8','#8B5CF6','#EF4444','#F59E0B','#10B981','#EC4899'],
        form: { title:'', target:'', initial:'', deadline:'', color:'#38BDF8', icon:'🎯' },
        editId: null,
        selected: {}, history: [],
        progressType: 'deposit', progressAmount: '',
        
        formatRupiah(n) { return 'Rp ' + Math.round(n||0).toLocaleString('id-ID'); },
        
        async openDetail(goal) {
            this.selected = goal;
            this.showDetail = true;
            this.progressAmount = '';
            this.progressType = 'deposit';
            // load history
            const r = await fetch('<?= BASE_URL ?>/api/savings/' + goal.id);
            const d = await r.json();
            if (d.success) this.history = d.history;
        },
        openEditFromDetail() {
            this.showDetail = false;
            this.editId = this.selected.id;
            this.form = {
                title: this.selected.title, target: this.selected.target_amount,
                deadline: this.selected.deadline || '', color: this.selected.color, icon: this.selected.icon
            };
            this.showAdd = true;
        },
        async submitGoal() {
            this.loading = true;
            const url = this.editId ? '<?= BASE_URL ?>/savings/update' : '<?= BASE_URL ?>/savings/store';
            const data = { ...this.form };
            data.target_amount = this.form.target;
            if (this.editId) data.id = this.editId;
            else data.initial_amount = this.form.initial;

            const r = await apiPost(url, data);
            this.loading = false;
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        },
        async submitProgress() {
            if (!this.progressAmount) return;
            this.loading = true;
            const r = await apiPost('<?= BASE_URL ?>/savings/add-progress', {
                goal_id: this.selected.id, amount: this.progressAmount, type: this.progressType
            });
            this.loading = false;
            if (r.success) { 
                if(r.data && r.data.completed) {
                    showToast('🎉 WAAAH TARGET TERCAPAI! SELAMAT!', 'success');
                } else {
                    showToast(r.message);
                }
                setTimeout(()=>location.reload(),600); 
            }
            else showToast(r.message, 'error');
        },
        async deleteGoal() {
            if (!confirm('Yakin ingin menghapus target ini beserta riwayat tabungannya?')) return;
            const r = await apiPost('<?= BASE_URL ?>/savings/delete', { id: this.selected.id });
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
            else showToast(r.message, 'error');
        }
    }
}
</script>
