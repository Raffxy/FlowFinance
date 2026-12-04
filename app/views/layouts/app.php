<!DOCTYPE html>
<html lang="id" x-data="appLayout()" :class="darkMode ? 'dark' : ''" class="<?= ($user['theme'] ?? 'dark') ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — FlowFinance</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Poppins','sans-serif']},colors:{primary:{400:'#38BDF8',500:'#0EA5E9',600:'#0284C7'},accent:{400:'#A855F7',500:'#8B5CF6'},dark:{900:'#0F172A',800:'#111827',700:'#1E293B',600:'#334155',500:'#475569'},light:{50:'#F8FAFC',100:'#EFF6FF'}}}}}</script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="//unpkg.com/alpinejs" defer></script>
<style>
*{box-sizing:border-box}
body{font-family:'Poppins',sans-serif}
::-webkit-scrollbar{width:6px;height:6px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:#334155;border-radius:3px}
.glass{background:rgba(255,255,255,0.7);backdrop-filter:blur(20px);border:1px solid rgba(0,0,0,0.05);box-shadow:0 4px 6px -1px rgba(0,0,0,0.05)}
.dark .glass{background:rgba(30,41,59,0.4);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.08);box-shadow:none}
.dark option{background-color:#1E293B;color:#F8FAFC}
.card-hover{transition:all .3s ease}
.card-hover:hover{transform:translateY(-4px);box-shadow:0 20px 60px rgba(0,0,0,0.3)}
.gradient-text{background:linear-gradient(135deg,#38BDF8,#8B5CF6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.btn-primary{background:linear-gradient(135deg,#0EA5E9,#8B5CF6);transition:all .3s ease}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(14,165,233,0.4)}
.nav-link{transition:all .2s ease;border-radius:12px}
.nav-link.active,.nav-link:hover{background:rgba(56,189,248,0.12);color:#38BDF8}
.nav-link.active .nav-icon,.nav-link:hover .nav-icon{color:#38BDF8}
.sidebar{transition:transform .3s ease}
@keyframes slideIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
.animate-in{animation:slideIn .4s ease forwards}
.skeleton{background:linear-gradient(90deg,#1E293B 25%,#334155 50%,#1E293B 75%);background-size:200% 100%;animation:shimmer 1.5s infinite}
.progress-bar{transition:width 1s ease}
@keyframes countUp{from{opacity:0}to{opacity:1}}
.dark body{background:#0F172A}
.light body{background:#F8FAFC}
.fab{position:fixed;bottom:5rem;right:1.5rem;z-index:50}
@media(min-width:768px){.fab{bottom:2rem}}
</style>
</head>
<body class="min-h-screen bg-dark-900 dark:bg-dark-900 bg-slate-50 text-slate-900 dark:text-white">

<!-- Mobile Overlay -->
<div x-show="sidebarOpen" @click="sidebarOpen=false"
     class="fixed inset-0 bg-black/60 z-30 md:hidden" x-transition></div>

<!-- SIDEBAR -->
<aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
       class="sidebar fixed left-0 top-0 h-full w-64 z-40 glass dark:glass border-r border-white/5 flex flex-col">

    <!-- Logo -->
    <div class="p-6 border-b border-white/5">
        <a href="<?= BASE_URL ?>/dashboard" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl btn-primary flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <span class="font-bold text-lg gradient-text">FlowFinance</span>
                <p class="text-xs text-slate-400">Smart Finance 🚀</p>
            </div>
        </a>
    </div>

    <!-- Nav -->
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <?php
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $navItems = [
            ['href'=>'/dashboard','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6','label'=>'Dashboard','match'=>'/dashboard'],
            ['href'=>'/income','icon'=>'M7 11l5-5m0 0l5 5m-5-5v12','label'=>'Pemasukan','match'=>'/income'],
            ['href'=>'/expense','icon'=>'M17 13l-5 5m0 0l-5-5m5 5V6','label'=>'Pengeluaran','match'=>'/expense'],
            ['href'=>'/savings','icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z','label'=>'Savings Goals','match'=>'/savings'],
            ['href'=>'/limits','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z','label'=>'Budget & Limit','match'=>'/limits'],
            ['href'=>'/ocr','icon'=>'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z','label'=>'Scan Struk OCR','match'=>'/ocr'],
            ['href'=>'/analytics','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z','label'=>'Analytics','match'=>'/analytics'],
            ['href'=>'/telegram','icon'=>'M12 19l9 2-9-18-9 18 9-2zm0 0v-8','label'=>'Telegram Bot','match'=>'/telegram'],
        ];
        foreach ($navItems as $item):
            $basePath = str_replace('/FlowFinance/public','', $currentPath);
            $isActive = str_starts_with($basePath, $item['match']);
        ?>
        <a href="<?= BASE_URL . $item['href'] ?>"
           class="nav-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium <?= $isActive ? 'active text-primary-400' : 'text-slate-400 dark:text-slate-400' ?>">
            <svg class="nav-icon w-5 h-5 flex-shrink-0 <?= $isActive ? 'text-primary-400' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/>
            </svg>
            <?= $item['label'] ?>
        </a>
        <?php endforeach; ?>
    </nav>

    <!-- User Section -->
    <div class="p-4 border-t border-white/5">
        <div class="flex items-center gap-3 px-3 py-2 mb-2">
            <?php $avatarUrl = !empty($user['avatar']) ? BASE_URL . '/../storage/avatars/' . $user['avatar'] : null; ?>
            <?php if ($avatarUrl): ?>
            <img src="<?= $avatarUrl ?>" class="w-8 h-8 rounded-full object-cover" alt="Avatar">
            <?php else: ?>
            <div class="w-8 h-8 rounded-full btn-primary flex items-center justify-center text-white text-xs font-bold">
                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
            </div>
            <?php endif; ?>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold truncate dark:text-white"><?= htmlspecialchars($user['name'] ?? '') ?></p>
                <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($user['email'] ?? '') ?></p>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/profile" class="nav-link flex items-center gap-2 px-3 py-2 text-sm text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil & Pengaturan
        </a>
        <a href="<?= BASE_URL ?>/logout" class="nav-link flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:bg-red-500/10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Keluar
        </a>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="md:ml-64 min-h-screen flex flex-col">

    <!-- TOP NAVBAR -->
    <header class="sticky top-0 z-20 glass border-b border-white/5 px-4 py-3 flex items-center justify-between gap-4">
        <!-- Hamburger (mobile) -->
        <button @click="sidebarOpen=!sidebarOpen" class="md:hidden p-2 rounded-xl hover:bg-white/5 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div class="flex-1">
            <h1 class="text-base font-semibold dark:text-white"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
            <p class="text-xs text-slate-400"><?= date('l, d F Y') ?></p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Dark mode toggle -->
            <button @click="toggleTheme()" class="p-2 rounded-xl hover:bg-white/5 transition text-slate-400" title="Toggle Theme">
                <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>

            <!-- Notifications -->
            <div class="relative" x-data="notifPanel()">
                <button @click="open=!open;loadNotifs()" class="p-2 rounded-xl hover:bg-white/5 transition text-slate-400 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span x-show="unread>0" x-text="unread" class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-white text-[10px] flex items-center justify-center font-bold"></span>
                </button>
                <div x-show="open" @click.outside="open=false"
                     class="absolute right-0 top-12 w-80 glass rounded-2xl shadow-2xl border border-white/10 overflow-hidden z-50"
                     x-transition>
                    <div class="flex items-center justify-between p-4 border-b border-white/5">
                        <span class="font-semibold text-sm">Notifikasi</span>
                        <button @click="markRead()" class="text-xs text-primary-400 hover:underline">Tandai semua dibaca</button>
                    </div>
                    <div class="max-h-80 overflow-y-auto">
                        <template x-if="notifs.length===0">
                            <div class="p-6 text-center text-slate-400 text-sm">Belum ada notifikasi 🔔</div>
                        </template>
                        <template x-for="n in notifs" :key="n.id">
                            <div class="p-4 border-b border-white/5 hover:bg-white/5 transition" :class="n.is_read==0?'bg-primary-500/5':''">
                                <div class="flex gap-3">
                                    <div class="text-xl" x-text="n.type==='limit_reached'?'🚨':n.type==='limit_warning'?'⚠️':n.type==='savings_completed'?'🎉':'🔔'"></div>
                                    <div>
                                        <p class="text-sm font-medium dark:text-white" x-text="n.title"></p>
                                        <p class="text-xs text-slate-400 mt-0.5" x-text="n.message"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="flex-1 p-4 md:p-6 pb-24 md:pb-6">
        <!-- Flash alerts -->
        <?php if ($msg = Session::getFlash('success')): ?>
        <div class="mb-4 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm flex items-center gap-2 animate-in">
            <span>✅</span> <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <!-- BOTTOM NAV (Mobile) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-20 glass border-t border-white/5 flex">
        <?php
        $bottomNav = [
            ['href'=>'/dashboard','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6','label'=>'Home','match'=>'/dashboard'],
            ['href'=>'/income','icon'=>'M7 11l5-5m0 0l5 5m-5-5v12','label'=>'Masuk','match'=>'/income'],
            ['href'=>'/expense','icon'=>'M17 13l-5 5m0 0l-5-5m5 5V6','label'=>'Keluar','match'=>'/expense'],
            ['href'=>'/savings','icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z','label'=>'Savings','match'=>'/savings'],
            ['href'=>'/analytics','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10','label'=>'Analitik','match'=>'/analytics'],
        ];
        foreach ($bottomNav as $item):
            $basePath = str_replace('/FlowFinance/public','', $currentPath);
            $isActive = str_starts_with($basePath, $item['match']);
        ?>
        <a href="<?= BASE_URL . $item['href'] ?>" class="flex-1 flex flex-col items-center py-3 gap-0.5 text-xs <?= $isActive ? 'text-primary-400' : 'text-slate-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"/>
            </svg>
            <?= $item['label'] ?>
        </a>
        <?php endforeach; ?>
    </nav>

</div><!-- end main wrapper -->

<!-- FAB -->
<div class="fab md:hidden">
    <a href="<?= BASE_URL ?>/ocr" class="w-12 h-12 btn-primary rounded-full flex items-center justify-center shadow-lg">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
        </svg>
    </a>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-4 right-4 z-[100] space-y-2"></div>

<script>
function appLayout() {
    return {
        darkMode: <?= ($user['theme'] ?? 'dark') === 'dark' ? 'true' : 'false' ?>,
        sidebarOpen: false,
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            fetch('<?= BASE_URL ?>/profile/toggle-theme', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded','X-CSRF-TOKEN':'<?= Session::csrfToken() ?>'},
                body: '_token=<?= Session::csrfToken() ?>&theme=' + theme
            });
        }
    }
}

function notifPanel() {
    return {
        open: false,
        notifs: [],
        unread: <?= $unreadNotif ?? 0 ?>,
        async loadNotifs() {
            if (this.notifs.length) return;
            const r = await fetch('<?= BASE_URL ?>/api/notifications');
            const d = await r.json();
            this.notifs = d.data || [];
            this.unread = d.unread || 0;
        },
        async markRead() {
            await fetch('<?= BASE_URL ?>/notifications/mark-read', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: '_token=<?= Session::csrfToken() ?>'
            });
            this.unread = 0;
            this.notifs.forEach(n => n.is_read = 1);
        }
    }
}

function showToast(msg, type='success') {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    const bg = type==='success'?'bg-emerald-500':type==='error'?'bg-red-500':'bg-blue-500';
    t.className = `${bg} text-white px-4 py-3 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-2 transition-all`;
    t.innerHTML = (type==='success'?'✅':type==='error'?'❌':'ℹ️') + ' ' + msg;
    c.appendChild(t);
    setTimeout(() => t.remove(), 3500);
}

async function apiPost(url, data) {
    data._token = '<?= Session::csrfToken() ?>';
    const body = new URLSearchParams(data);
    const r = await fetch(url, {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'}, body});
    return await r.json();
}
</script>
</body>
</html>
