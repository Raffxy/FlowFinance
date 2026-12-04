<?php $old = Session::getFlash('old', []); $errors = Session::getFlash('errors', []); ?>

<div x-data="loginForm()" class="space-y-5">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-white">Selamat Datang! 👋</h2>
        <p class="text-slate-400 text-sm mt-1">Login ke akun FlowFinance kamu</p>
    </div>

    <form @submit.prevent="submit" class="space-y-4">
        <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">

        <!-- Email -->
        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Email</label>
            <input type="email" name="email" id="email" x-model="email"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                   placeholder="nama@email.com"
                   class="input-field w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm"
                   required>
            <?php if (!empty($errors['email'])): ?>
            <p class="mt-1 text-xs text-red-400"><?= $errors['email'][0] ?></p>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Password</label>
            <div class="relative">
                <input :type="showPass ? 'text' : 'password'" name="password" id="password"
                       placeholder="••••••••"
                       class="input-field w-full px-4 py-3 pr-12 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm"
                       required>
                <button type="button" @click="showPass=!showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition">
                    <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-primary-400">
                <span class="text-sm text-slate-400">Ingat saya</span>
            </label>
            <a href="<?= BASE_URL ?>/forgot-password" class="text-sm text-primary-400 hover:underline">Lupa password?</a>
        </div>

        <!-- Submit -->
        <button type="submit" :disabled="loading"
                class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm flex items-center justify-center gap-2">
            <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            <span x-text="loading ? 'Masuk...' : 'Masuk ke FlowFinance'"></span>
        </button>
    </form>

    <!-- Error from AJAX -->
    <div x-show="errorMsg" x-text="errorMsg" class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-red-300 text-sm text-center"></div>

    <p class="text-center text-sm text-slate-400">
        Belum punya akun?
        <a href="<?= BASE_URL ?>/register" class="text-primary-400 font-semibold hover:underline">Daftar sekarang →</a>
    </p>
</div>

<script>
function loginForm() {
    return {
        email: '<?= htmlspecialchars($old['email'] ?? '') ?>',
        showPass: false,
        loading: false,
        errorMsg: '',
        async submit(e) {
            this.loading = true;
            this.errorMsg = '';
            const form = e.target;
            const data = new FormData(form);
            try {
                const r = await fetch('<?= BASE_URL ?>/login', {method:'POST', body: new URLSearchParams(data)});
                if (r.redirected) { window.location.href = r.url; return; }
                const t = await r.text();
                if (r.url !== window.location.href) { window.location.href = r.url; return; }
                window.location.href = r.url;
            } catch(err) {
                // fallback: submit normally
                form.submit();
            }
            this.loading = false;
        }
    }
}
// Auto-submit for non-AJAX fallback
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    this.action = '<?= BASE_URL ?>/login';
    this.method = 'POST';
    this.submit();
});
</script>
