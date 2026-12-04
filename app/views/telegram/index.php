<div x-data="telegramPage()" class="max-w-3xl mx-auto space-y-6">

    <div class="text-center space-y-2 mb-8">
        <div class="inline-flex w-16 h-16 rounded-2xl bg-blue-500/20 text-blue-400 items-center justify-center mb-2">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.223-.548.223l.188-2.85 5.18-4.68c.223-.198-.054-.31-.346-.116l-6.405 4.032-2.766-.865c-.602-.188-.614-.602.126-.893l10.82-4.17c.502-.18.948.118.804.897z"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Notifikasi Telegram 📱</h2>
        <p class="text-slate-400 text-sm max-w-md mx-auto">Dapatkan notifikasi langsung di Telegram saat budget hampir habis, target tabungan tercapai, dan laporan mingguan.</p>
    </div>

    <?php if (!$user['telegram_connected']): ?>
    <!-- Connect Step -->
    <div class="glass rounded-3xl p-8 border border-blue-500/20 shadow-[0_0_40px_rgba(59,130,246,0.1)]">
        <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-6 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-blue-500 flex items-center justify-center text-xs text-white">1</span>
            Hubungkan Bot
        </h3>
        <ol class="space-y-4 text-sm text-slate-300 ml-2 border-l border-slate-700 pl-6 relative">
            <li class="relative">
                <span class="absolute -left-[29px] top-1 w-2 h-2 rounded-full bg-slate-500"></span>
                Buka Telegram dan cari bot: <a href="<?= $botUrl ?>" target="_blank" class="text-primary-400 font-semibold hover:underline">@FlowFinanceBot</a>
            </li>
            <li class="relative">
                <span class="absolute -left-[29px] top-1 w-2 h-2 rounded-full bg-slate-500"></span>
                Klik <strong>Start</strong>, lalu kirim perintah <code class="bg-white/10 px-1.5 py-0.5 rounded text-primary-300">/myid</code> untuk mendapatkan Chat ID kamu.
            </li>
            <li class="relative">
                <span class="absolute -left-[29px] top-1 w-2 h-2 rounded-full bg-slate-500"></span>
                Masukkan Chat ID tersebut di bawah ini:
            </li>
        </ol>

        <form @submit.prevent="connectBot" class="mt-8 flex gap-3">
            <input type="text" x-model="chatId" placeholder="Contoh: 123456789" required
                   class="flex-1 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white focus:outline-none focus:border-blue-500">
            <button type="submit" :disabled="loading" class="px-6 py-3 bg-blue-500 hover:bg-blue-600 rounded-xl text-white font-semibold transition flex items-center gap-2">
                <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <span x-text="loading ? 'Memproses...' : 'Hubungkan'"></span>
            </button>
        </form>
    </div>
    <?php else: ?>
    <!-- Connected State -->
    <div class="glass rounded-3xl p-8 border border-emerald-500/20 text-center">
        <div class="w-20 h-20 mx-auto rounded-full bg-emerald-500/10 flex items-center justify-center border border-emerald-500/30 mb-4 animate-[pulse-glow_3s_infinite]">
            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white">Telegram Terhubung!</h3>
        <p class="text-sm text-slate-400 mt-2 mb-8">Bot FlowFinance sekarang aktif dan akan mengirimkan notifikasi ke Telegram kamu.</p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <button @click="testMessage" :disabled="loading" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold flex items-center justify-center gap-2">
                <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span x-text="loading ? 'Mengirim...' : 'Kirim Pesan Test'"></span>
            </button>
            <button @click="disconnectBot" class="px-6 py-3 rounded-xl bg-red-500/10 text-red-400 font-semibold hover:bg-red-500/20 transition">
                Putuskan Koneksi
            </button>
        </div>
    </div>
    <?php endif; ?>

</div>

<script>
function telegramPage() {
    return {
        chatId: '',
        loading: false,
        
        async connectBot() {
            if (!this.chatId) return;
            this.loading = true;
            const r = await apiPost('<?= BASE_URL ?>/telegram/connect', { chat_id: this.chatId });
            this.loading = false;
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),1000); }
            else showToast(r.message, 'error');
        },
        async testMessage() {
            this.loading = true;
            const r = await apiPost('<?= BASE_URL ?>/telegram/test', {});
            this.loading = false;
            if (r.success) showToast(r.message);
            else showToast(r.message, 'error');
        },
        async disconnectBot() {
            if (!confirm('Yakin ingin memutuskan koneksi bot Telegram?')) return;
            const r = await apiPost('<?= BASE_URL ?>/telegram/disconnect', {});
            if (r.success) { showToast(r.message); setTimeout(()=>location.reload(),600); }
        }
    }
}
</script>
