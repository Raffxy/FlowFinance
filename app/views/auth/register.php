<?php $old = Session::getFlash('old', []); $errors = Session::getFlash('errors', []); ?>

<div class="space-y-5">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-white">Buat Akun Baru ✨</h2>
        <p class="text-slate-400 text-sm mt-1">Mulai perjalanan finansialmu sekarang!</p>
    </div>

    <form action="<?= BASE_URL ?>/register" method="POST" class="space-y-4" x-data="{showPass:false,loading:false}" @submit="loading=true">
        <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">

        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Nama Lengkap</label>
            <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                   placeholder="Nama kamu" required
                   class="input-field w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm">
            <?php if (!empty($errors['name'])): ?><p class="mt-1 text-xs text-red-400"><?= $errors['name'][0] ?></p><?php endif; ?>
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                   placeholder="nama@email.com" required
                   class="input-field w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm">
            <?php if (!empty($errors['email'])): ?><p class="mt-1 text-xs text-red-400"><?= $errors['email'][0] ?></p><?php endif; ?>
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Password</label>
            <div class="relative">
                <input :type="showPass?'text':'password'" name="password" placeholder="Min. 8 karakter" required minlength="8"
                       class="input-field w-full px-4 py-3 pr-12 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm">
                <button type="button" @click="showPass=!showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
            </div>
            <?php if (!empty($errors['password'])): ?><p class="mt-1 text-xs text-red-400"><?= $errors['password'][0] ?></p><?php endif; ?>
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-1.5 font-medium">Konfirmasi Password</label>
            <input :type="showPass?'text':'password'" name="password_confirmation" placeholder="Ulangi password" required
                   class="input-field w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-400 text-sm">
        </div>

        <button type="submit" :disabled="loading"
                class="btn-primary w-full py-3 rounded-xl text-white font-semibold text-sm flex items-center justify-center gap-2">
            <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            <span x-text="loading ? 'Mendaftar...' : 'Buat Akun Gratis 🚀'"></span>
        </button>
    </form>

    <p class="text-center text-sm text-slate-400">
        Sudah punya akun?
        <a href="<?= BASE_URL ?>/login" class="text-primary-400 font-semibold hover:underline">Login sekarang →</a>
    </p>
</div>
