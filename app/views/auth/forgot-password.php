<div class="space-y-5">
    <div class="text-center mb-6">
        <div class="w-16 h-16 btn-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-white">Lupa Password? 🔐</h2>
        <p class="text-slate-400 text-sm mt-1">Masukkan email dan kami kirim link reset</p>
    </div>

    <form action="<?= BASE_URL ?>/forgot-password" method="POST" class="space-y-4" x-data="{loading:false}" @submit="loading=true">
        <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">
        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Email Terdaftar</label>
            <input type="email" name="email" placeholder="nama@email.com" required
                   class="input-field w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm">
        </div>
        <button type="submit" :disabled="loading"
                class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm">
            <span x-text="loading ? 'Mengirim...' : 'Kirim Link Reset'"></span>
        </button>
    </form>

    <p class="text-center text-sm text-slate-400">
        <a href="<?= BASE_URL ?>/login" class="text-primary-400 hover:underline">← Kembali ke Login</a>
    </p>
</div>
