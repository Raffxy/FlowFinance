<div x-data="dashboard()" x-init="init()" class="space-y-6">

    <!-- ===================== STAT CARDS ===================== -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Balance -->
        <div class="col-span-2 lg:col-span-1 glass rounded-2xl p-5 card-hover animate-in relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-500/20 to-accent-500/20 rounded-2xl"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs text-slate-400 font-medium uppercase tracking-wide">Total Saldo</span>
                    <div class="w-8 h-8 rounded-xl bg-primary-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 dark:text-white" x-text="formatRupiah(stats.balance)">
                    <span class="skeleton rounded-lg w-28 h-7 block"><?= Format::rupiah($balance) ?></span>
                </p>
                <p class="text-xs text-slate-400 mt-1">Saldo kumulatif</p>
            </div>
        </div>

        <!-- Income -->
        <div class="glass rounded-2xl p-5 card-hover animate-in relative overflow-hidden" style="animation-delay:.1s">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-transparent rounded-2xl"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs text-slate-400 font-medium uppercase tracking-wide">Pemasukan</span>
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                    </div>
                </div>
                <p class="text-xl font-bold text-emerald-400" x-text="formatRupiah(stats.income)"><?= Format::rupiah($summary['income']) ?></p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>
        </div>

        <!-- Expense -->
        <div class="glass rounded-2xl p-5 card-hover animate-in relative overflow-hidden" style="animation-delay:.2s">
            <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 to-transparent rounded-2xl"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs text-slate-400 font-medium uppercase tracking-wide">Pengeluaran</span>
                    <div class="w-8 h-8 rounded-xl bg-red-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                    </div>
                </div>
                <p class="text-xl font-bold text-red-400" x-text="formatRupiah(stats.expense)"><?= Format::rupiah($summary['expense']) ?></p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>
        </div>

        <!-- Net Savings -->
        <div class="glass rounded-2xl p-5 card-hover animate-in relative overflow-hidden" style="animation-delay:.3s">
            <div class="absolute inset-0 bg-gradient-to-br from-accent-500/10 to-transparent rounded-2xl"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs text-slate-400 font-medium uppercase tracking-wide">Net Bulan Ini</span>
                    <div class="w-8 h-8 rounded-xl bg-accent-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <p class="text-xl font-bold" :class="(stats.income - stats.expense)>=0?'text-accent-400':'text-red-400'"
                   x-text="formatRupiah(stats.income - stats.expense)"><?= Format::rupiah($summary['income'] - $summary['expense']) ?></p>
                <p class="text-xs text-slate-400 mt-1">Pemasukan - Pengeluaran</p>
            </div>
        </div>
    </div>

    <!-- ===================== CHARTS ROW ===================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Monthly Chart -->
        <div class="lg:col-span-2 glass rounded-2xl p-5 animate-in" style="animation-delay:.1s">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-semibold text-slate-900 dark:text-white">Arus Keuangan</h3>
                    <p class="text-xs text-slate-400">6 bulan terakhir</p>
                </div>
                <div class="flex gap-3 text-xs">
                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary-400"></span><span class="text-slate-500 dark:text-slate-400">Pemasukan</span></span>
                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-400"></span><span class="text-slate-500 dark:text-slate-400">Pengeluaran</span></span>
                </div>
            </div>
            <div id="chart-monthly" class="h-[250px]"></div>
        </div>

        <!-- Category Donut -->
        <div class="glass rounded-2xl p-5 animate-in" style="animation-delay:.2s">
            <div class="mb-4">
                <h3 class="font-semibold text-slate-900 dark:text-white">Kategori Pengeluaran</h3>
                <p class="text-xs text-slate-400">Bulan ini</p>
            </div>
            <div id="chart-category" class="h-[250px]"></div>
            <div id="chart-cat-legend" class="mt-2 space-y-1 text-xs"></div>
        </div>
    </div>

    <!-- ===================== BOTTOM ROW ===================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <!-- Recent Transactions -->
        <div class="lg:col-span-2 glass rounded-2xl p-5 animate-in" style="animation-delay:.15s">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-900 dark:text-white">Transaksi Terbaru</h3>
                <a href="<?= BASE_URL ?>/expense" class="text-xs text-primary-400 hover:underline">Lihat semua →</a>
            </div>

            <?php if (empty($recentTx)): ?>
            <div class="text-center py-10">
                <div class="text-5xl mb-3">📭</div>
                <p class="text-slate-400 text-sm font-medium">Belum ada transaksi</p>
                <p class="text-slate-500 text-xs mt-1">Yuk mulai atur keuanganmu hari ini!</p>
                <a href="<?= BASE_URL ?>/income" class="inline-block mt-4 px-4 py-2 btn-primary rounded-xl text-white text-xs font-semibold">+ Tambah Pemasukan</a>
            </div>
            <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($recentTx as $tx): ?>
                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition cursor-pointer group">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0"
                         style="background: <?= Format::categoryColor($tx['category']) ?>22">
                        <?= Format::categoryIcon($tx['category']) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 dark:text-white truncate"><?= htmlspecialchars($tx['category']) ?></p>
                        <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($tx['description'] ?: 'Tidak ada catatan') ?></p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-semibold <?= $tx['type'] === 'income' ? 'text-emerald-400' : 'text-red-400' ?>">
                            <?= $tx['type'] === 'income' ? '+' : '-' ?><?= Format::rupiah((float)$tx['amount']) ?>
                        </p>
                        <p class="text-xs text-slate-500"><?= Format::date($tx['transaction_date'], 'd M') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Savings + Budget -->
        <div class="space-y-4">
            <!-- Savings Goals -->
            <div class="glass rounded-2xl p-5 animate-in" style="animation-delay:.2s">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-slate-900 dark:text-white text-sm">🎯 Savings Goals</h3>
                    <a href="<?= BASE_URL ?>/savings" class="text-xs text-primary-400 hover:underline">Lihat →</a>
                </div>
                <?php if (empty($savingsGoals)): ?>
                <div class="text-center py-4">
                    <div class="text-3xl mb-2">🐷</div>
                    <p class="text-slate-400 text-xs">Belum ada target tabungan</p>
                    <a href="<?= BASE_URL ?>/savings" class="inline-block mt-2 text-xs text-primary-400 hover:underline">Buat sekarang →</a>
                </div>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach (array_slice($savingsGoals, 0, 3) as $goal):
                        $pct = Format::percent((float)$goal['current_amount'], (float)$goal['target_amount']);
                    ?>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-medium text-slate-900 dark:text-white truncate"><?= htmlspecialchars($goal['icon'] . ' ' . $goal['title']) ?></span>
                            <span class="text-xs text-slate-400"><?= $pct ?>%</span>
                        </div>
                        <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full progress-bar rounded-full"
                                 style="width:<?= $pct ?>%; background: linear-gradient(90deg, <?= htmlspecialchars($goal['color']) ?>, <?= htmlspecialchars($goal['color']) ?>99)"></div>
                        </div>
                        <div class="flex justify-between mt-1">
                            <span class="text-[10px] text-slate-500"><?= Format::rupiah((float)$goal['current_amount'], true) ?></span>
                            <span class="text-[10px] text-slate-500"><?= Format::rupiah((float)$goal['target_amount'], true) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Budget Alerts -->
            <div class="glass rounded-2xl p-5 animate-in" style="animation-delay:.25s">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-slate-900 dark:text-white text-sm">⚡ Budget Alert</h3>
                    <a href="<?= BASE_URL ?>/limits" class="text-xs text-primary-400 hover:underline">Lihat →</a>
                </div>
                <?php if (empty($limits)): ?>
                <div class="text-center py-4">
                    <div class="text-3xl mb-2">📊</div>
                    <p class="text-slate-400 text-xs">Belum ada limit budget</p>
                    <a href="<?= BASE_URL ?>/limits" class="inline-block mt-2 text-xs text-primary-400 hover:underline">Set limit →</a>
                </div>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach (array_slice($limits, 0, 3) as $lim):
                        $pct = $lim['percent'];
                        $color = $pct >= 100 ? '#EF4444' : ($pct >= 80 ? '#F59E0B' : '#10B981');
                    ?>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-medium text-slate-900 dark:text-white flex items-center gap-1">
                                <?= Format::categoryIcon($lim['category']) ?>
                                <?= htmlspecialchars($lim['category']) ?>
                            </span>
                            <span class="text-xs font-semibold" style="color:<?= $color ?>"><?= $pct ?>%</span>
                        </div>
                        <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full progress-bar rounded-full transition-all"
                                 style="width:<?= min(100, $pct) ?>%; background:<?= $color ?>"></div>
                        </div>
                        <?php if ($pct >= 80): ?>
                        <p class="text-[10px] mt-0.5" style="color:<?= $color ?>">
                            <?= $pct >= 100 ? '🚨 Limit tercapai!' : '⚠️ Hampir habis!' ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
function dashboard() {
    return {
        stats: {
            balance: <?= $balance ?>,
            income:  <?= $summary['income'] ?>,
            expense: <?= $summary['expense'] ?>
        },
        formatRupiah(n) {
            if (n === undefined || n === null) return '...';
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        },
        async init() {
            await this.loadChart();
        },
        async loadChart() {
            const r    = await fetch('<?= BASE_URL ?>/api/dashboard/chart');
            const data = await r.json();
            this.renderMonthlyChart(data.monthly || []);
            this.renderCategoryChart(data.categories || []);
        },
        renderMonthlyChart(data) {
            const chartEl = document.getElementById('chart-monthly');
            chartEl.innerHTML = '';
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? '#1e293b' : '#e2e8f0';
            new ApexCharts(chartEl, {
                chart: { type:'area', height:200, toolbar:{show:false}, background:'transparent', sparkline:{enabled:false} },
                series: [
                    { name:'Pemasukan', data: data.map(d => parseFloat(d.income)||0) },
                    { name:'Pengeluaran', data: data.map(d => parseFloat(d.expense)||0) }
                ],
                xaxis: { categories: data.map(d => d.month_label||''), labels:{style:{colors:textColor,fontSize:'11px'}} },
                yaxis: { labels:{style:{colors:textColor,fontSize:'11px'}, formatter:v=>'Rp '+Math.round(v/1000)+'rb'} },
                colors: ['#38BDF8','#EF4444'],
                fill: { type:'gradient', gradient:{opacityFrom:.4, opacityTo:.05} },
                stroke: { curve:'smooth', width:2 },
                markers: { size: 4, strokeWidth: 0, hover: { size: 6 } },
                grid: { borderColor:gridColor, strokeDashArray:4 },
                tooltip: { theme:'dark', y:{formatter:v=>'Rp '+Math.round(v).toLocaleString('id-ID')} },
                legend: { show:false }
            }).render();
        },
        renderCategoryChart(data) {
            const chartEl = document.getElementById('chart-category');
            chartEl.innerHTML = '';
            if (!data.length) {
                chartEl.innerHTML = '<div class="flex h-full items-center justify-center text-slate-400 text-xs text-center">Belum ada<br>data pengeluaran 📊</div>';
                return;
            }
            const colors = ['#38BDF8','#8B5CF6','#EF4444','#F59E0B','#10B981','#EC4899','#06B6D4','#6B7280'];
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#94a3b8' : '#64748b';
            
            new ApexCharts(chartEl, {
                chart: { type:'donut', height:250, background:'transparent' },
                series: data.map(d => parseFloat(d.total)),
                labels: data.map(d => d.category),
                colors,
                plotOptions: { pie:{ donut:{ size:'65%', labels:{ show:true, total:{ show:true, label:'Total', fontSize:'11px', color:'#94a3b8', formatter:w=>'Rp '+Math.round(w.globals.seriesTotals.reduce((a,b)=>a+b,0)/1000)+'rb' } } } } },
                legend: { show:false },
                dataLabels: { enabled:false },
                tooltip: { theme:'dark', y:{formatter:v=>'Rp '+Math.round(v).toLocaleString('id-ID')} }
            }).render();

            // Legend
            const legend = document.getElementById('chart-cat-legend');
            legend.innerHTML = data.slice(0,4).map((d,i) =>
                `<div class="flex items-center justify-between">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full" style="background:${colors[i%colors.length]}"></span><span class="text-slate-500 dark:text-slate-400">${d.category}</span></span>
                    <span class="text-slate-900 dark:text-white font-medium">Rp ${Math.round(d.total/1000)}rb</span>
                </div>`
            ).join('');
        }
    }
}
</script>
