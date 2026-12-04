<!DOCTYPE html>
<html lang="id" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - FlowFinance</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','sans-serif']},colors:{primary:'#38BDF8',dark:'#0F172A',darker:'#0B1120'}}}}</script>
<style>
body{background:#0B1120;color:#F8FAFC}
.glass{background:rgba(30,41,59,0.5);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.05)}
</style>
<script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="flex h-screen overflow-hidden text-sm">

<!-- Sidebar -->
<aside class="w-64 glass border-r border-white/5 flex flex-col hidden md:flex flex-shrink-0">
    <div class="h-16 flex items-center px-6 border-b border-white/5">
        <span class="text-primary font-bold text-lg">FF Admin Panel</span>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 space-y-1 px-3">
        <?php
        $nav = [
            ['href'=>'/admin','icon'=>'🏠','label'=>'Dashboard'],
            ['href'=>'/admin/users','icon'=>'👥','label'=>'Users'],
            ['href'=>'/admin/transactions','icon'=>'💸','label'=>'Transactions'],
            ['href'=>'/admin/ocr','icon'=>'🧾','label'=>'OCR Logs'],
            ['href'=>'/admin/settings','icon'=>'⚙️','label'=>'Settings'],
        ];
        $curr = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        foreach($nav as $n):
            $active = str_ends_with($curr, $n['href']) ? 'bg-primary/10 text-primary' : 'text-slate-400 hover:bg-white/5 hover:text-white';
        ?>
        <a href="<?= BASE_URL . $n['href'] ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg <?= $active ?> transition">
            <span><?= $n['icon'] ?></span> <?= $n['label'] ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="p-4 border-t border-white/5">
        <a href="<?= BASE_URL ?>/dashboard" class="flex items-center gap-2 text-slate-400 hover:text-white">
            <span>⬅️</span> Back to App
        </a>
    </div>
</aside>

<!-- Main -->
<main class="flex-1 flex flex-col min-w-0 overflow-hidden">
    <header class="h-16 glass border-b border-white/5 flex items-center justify-between px-6 z-10 flex-shrink-0">
        <h1 class="font-semibold text-lg"><?= $pageTitle ?? 'Admin' ?></h1>
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-bold border border-red-500/20">ADMIN MODE</span>
        </div>
    </header>
    
    <div class="flex-1 overflow-y-auto p-6 relative">
        <?php if ($msg = Session::getFlash('success')): ?>
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-sm">✅ <?= $msg ?></div>
        <?php endif; ?>
        <?php if ($msg = Session::getFlash('error')): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 text-sm">❌ <?= $msg ?></div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</main>

<div id="toast" class="fixed bottom-4 right-4 z-50"></div>
<script>
async function apiPost(url, data) {
    data._token = '<?= Session::csrfToken() ?>';
    const body = new URLSearchParams(data);
    const r = await fetch(url, {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'}, body});
    return await r.json();
}
function showToast(msg) {
    const t = document.createElement('div');
    t.className = 'bg-emerald-500 text-white px-4 py-2 rounded shadow mb-2 text-sm';
    t.innerText = msg;
    document.getElementById('toast').appendChild(t);
    setTimeout(()=>t.remove(), 3000);
}
</script>
</body>
</html>
