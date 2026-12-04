<div class="max-w-4xl mx-auto space-y-6" x-data="{tab:'profile'}">
    
    <div class="flex gap-4 border-b border-white/5 pb-4 overflow-x-auto hide-scrollbar">
        <button @click="tab='profile'" class="px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap" :class="tab==='profile' ? 'bg-primary-500/20 text-primary-400' : 'text-slate-400 hover:bg-white/5'">Profil Saya</button>
        <button @click="tab='security'" class="px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap" :class="tab==='security' ? 'bg-primary-500/20 text-primary-400' : 'text-slate-400 hover:bg-white/5'">Keamanan</button>
        <button @click="tab='preferences'" class="px-4 py-2 rounded-xl text-sm font-semibold transition whitespace-nowrap" :class="tab==='preferences' ? 'bg-primary-500/20 text-primary-400' : 'text-slate-400 hover:bg-white/5'">Preferensi</button>
    </div>

    <!-- PROFILE TAB -->
    <div x-show="tab==='profile'" class="glass rounded-3xl p-6 md:p-8" x-transition>
        <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-6">Informasi Profil</h3>
        <form action="<?= BASE_URL ?>/profile/update" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">
            
            <!-- Avatar -->
            <div class="flex items-center gap-6">
                <div class="relative w-20 h-20 group">
                    <?php $av = !empty($userData['avatar']) ? BASE_URL . '/../storage/avatars/' . $userData['avatar'] : null; ?>
                    <?php if ($av): ?>
                    <img src="<?= $av ?>" class="w-full h-full object-cover rounded-full border-2 border-primary-500/50">
                    <?php else: ?>
                    <div class="w-full h-full rounded-full btn-primary flex items-center justify-center text-2xl font-bold text-white border-2 border-primary-500/50">
                        <?= strtoupper(substr($userData['name'], 0, 1)) ?>
                    </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer" onclick="document.getElementById('avatar-input').click()">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                    </div>
                    <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-900 dark:text-white">Foto Profil</p>
                    <p class="text-xs text-slate-400">Format JPG, PNG. Max 2MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($userData['name']) ?>" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($userData['email']) ?>" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>
            </div>
            
            <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold text-sm">Simpan Perubahan</button>
        </form>
    </div>

    <!-- SECURITY TAB -->
    <div x-show="tab==='security'" class="glass rounded-3xl p-6 md:p-8" style="display:none;" x-transition>
        <h3 class="font-bold text-slate-900 dark:text-white text-lg mb-6">Ubah Password</h3>
        <form action="<?= BASE_URL ?>/profile/change-password" method="POST" class="space-y-4 max-w-md">
            <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5 font-medium">Password Lama</label>
                <input type="password" name="current_password" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5 font-medium">Password Baru</label>
                <input type="password" name="password" minlength="8" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5 font-medium">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
            </div>
            <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold text-sm mt-2">Update Password</button>
        </form>
    </div>

    <!-- PREFERENCES TAB -->
    <div x-show="tab==='preferences'" class="glass rounded-3xl p-6 md:p-8" style="display:none;" x-transition>
        <h3 class="font-bold text-white text-lg mb-6">Preferensi Tampilan</h3>
        <div class="flex items-center justify-between p-4 rounded-xl border border-white/10 bg-white/5 max-w-md">
            <div>
                <p class="font-medium text-white text-sm">Mode Gelap (Dark Mode)</p>
                <p class="text-xs text-slate-400">Ubah tampilan menjadi gelap/terang</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" :checked="darkMode" @change="toggleTheme()" class="sr-only peer">
                <div class="w-11 h-6 bg-slate-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-500"></div>
            </label>
        </div>
    </div>

</div>
