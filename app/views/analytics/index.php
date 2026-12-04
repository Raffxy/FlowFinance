<div x-data="analyticsPage()" x-init="init()" class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">📈 Analytics & Insight</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Analisa cerdas kesehatan finansialmu</p>
        </div>
        <div class="glass px-4 py-2 rounded-xl text-xs font-semibold text-primary-500 dark:text-primary-400 border border-primary-500/20">
            Powered by AI Insight ✨
        </div>
    </div>

    <!-- Smart Insights Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="insights-container">
        <!-- Skeleton Loaders -->
        <template x-if="loading">
            <div class="contents">
                <div class="glass rounded-2xl p-5 h-28 skeleton"></div>
                <div class="glass rounded-2xl p-5 h-28 skeleton"></div>
                <div class="glass rounded-2xl p-5 h-28 skeleton"></div>
                <div class="glass rounded-2xl p-5 h-28 skeleton"></div>
            </div>
        </template>
        
        <template x-if="!loading">
            <div class="contents">
                <template x-for="insight in insights" :key="insight.title">
                    <div class="glass rounded-2xl p-5 flex gap-4 card-hover animate-in border"
                         :class="{
                             'border-red-500/30 bg-red-500/5': insight.type === 'warning',
                             'border-emerald-500/30 bg-emerald-500/5': insight.type === 'success',
                             'border-primary-500/30 bg-primary-500/5': insight.type === 'info'
                         }">
                        <div class="text-3xl flex-shrink-0" x-text="insight.icon"></div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm" x-text="insight.title"></h4>
                            <p class="text-xs text-slate-600 dark:text-slate-300 mt-1" x-html="insight.text"></p>
                        </div>
                    </div>
                </template>
                <template x-if="insights.length === 0">
                    <div class="col-span-4 glass rounded-2xl p-8 text-center text-slate-400 text-sm">
                        Belum cukup data untuk memberikan insight. Terus catat transaksi ya! 📝
                    </div>
                </template>
            </div>
        </template>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Trend -->
        <div class="glass rounded-3xl p-6">
            <div class="mb-6">
                <h3 class="font-bold text-slate-900 dark:text-white text-lg">Tren 6 Bulan Terakhir</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pemasukan vs Pengeluaran</p>
            </div>
            <div id="chart-trend" class="h-[300px]"></div>
        </div>

        <!-- Expense Composition -->
        <div class="glass rounded-3xl p-6 overflow-hidden">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-lg">Komposisi Pengeluaran</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Berdasarkan Kategori</p>
                </div>
                <input type="month" x-model="filterMonth" @change="loadCategoryData()" class="px-3 py-1.5 rounded-lg bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-xs focus:outline-none">
            </div>
            <div id="chart-composition" class="h-[300px]"></div>
        </div>
    </div>
</div>

<script>
function analyticsPage() {
    return {
        loading: true,
        insights: [],
        filterMonth: '<?= date('Y-m') ?>',
        
        async init() {
            await Promise.all([
                this.loadInsights(),
                this.loadTrendData(),
                this.loadCategoryData()
            ]);
            this.loading = false;
        },
        async loadInsights() {
            const r = await fetch('<?= BASE_URL ?>/api/analytics/insight');
            const data = await r.json();
            if (data.success) {
                this.insights = data.insights || [];
            }
        },
        async loadTrendData() {
            const r = await fetch('<?= BASE_URL ?>/api/analytics/monthly');
            const data = await r.json();
            if (data.success && data.data) {
                this.renderTrendChart(data.data);
            }
        },
        async loadCategoryData() {
            const [y, m] = this.filterMonth.split('-');
            const r = await fetch(`<?= BASE_URL ?>/api/analytics/category?month=${m}&year=${y}`);
            const data = await r.json();
            if (data.success) {
                this.renderCompositionChart(data.data || []);
            }
        },
        renderTrendChart(data) {
            const chartEl = document.querySelector("#chart-trend");
            chartEl.innerHTML = '';
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? '#334155' : '#e2e8f0';
            
            new ApexCharts(chartEl, {
                chart: { type: 'bar', height: '100%', toolbar: { show: false }, background: 'transparent' },
                series: [
                    { name: 'Pemasukan', data: data.map(d => parseFloat(d.income)) },
                    { name: 'Pengeluaran', data: data.map(d => parseFloat(d.expense)) }
                ],
                xaxis: { categories: data.map(d => d.month_label), labels: { style: { colors: textColor } } },
                yaxis: { labels: { style: { colors: textColor }, formatter: v => 'Rp ' + Math.round(v/1000) + 'k' } },
                colors: ['#10B981', '#EF4444'],
                plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' } },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                dataLabels: { enabled: false },
                tooltip: { theme: isDark ? 'dark' : 'light', y: { formatter: v => 'Rp ' + Math.round(v).toLocaleString('id-ID') } }
            }).render();
        },
        renderCompositionChart(data) {
            const chartEl = document.querySelector("#chart-composition");
            chartEl.innerHTML = '';
            if (!data.length) {
                chartEl.innerHTML = '<div class="flex h-full items-center justify-center text-slate-500 text-sm">Tidak ada data bulan ini</div>';
                return;
            }
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#f8fafc' : '#0f172a';
            const strokeColor = isDark ? '#0F172A' : '#ffffff';
            
            new ApexCharts(chartEl, {
                chart: { type: 'polarArea', height: '100%', background: 'transparent' },
                series: data.map(d => parseFloat(d.total)),
                labels: data.map(d => d.category),
                stroke: { colors: [strokeColor] },
                fill: { opacity: 0.8 },
                yaxis: { show: false },
                legend: { position: 'right', labels: { colors: textColor } },
                tooltip: { theme: isDark ? 'dark' : 'light', y: { formatter: v => 'Rp ' + Math.round(v).toLocaleString('id-ID') } }
            }).render();
        }
    }
}
</script>
