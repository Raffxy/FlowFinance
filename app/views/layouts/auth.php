<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'FlowFinance') ?> — FlowFinance</title>
    <meta name="description" content="FlowFinance - Aplikasi pencatatan keuangan pribadi modern untuk Gen Z">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'Inter', 'sans-serif'] },
                    colors: {
                        primary: { 400:'#38BDF8', 500:'#0EA5E9', 600:'#0284C7' },
                        accent:  { 400:'#A855F7', 500:'#8B5CF6', 600:'#7C3AED' },
                        dark:    { 900:'#0F172A', 800:'#111827', 700:'#1E293B', 600:'#334155' },
                        light:   { 50:'#F8FAFC', 100:'#EFF6FF' },
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .glass-light { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.6); }
        .gradient-text { background: linear-gradient(135deg, #38BDF8, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .btn-primary { background: linear-gradient(135deg, #0EA5E9, #8B5CF6); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(14,165,233,0.4); }
        .input-field { transition: all 0.3s ease; }
        .input-field:focus { box-shadow: 0 0 0 3px rgba(56,189,248,0.2); }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        @keyframes pulse-glow { 0%,100%{box-shadow:0 0 20px rgba(56,189,248,0.3)} 50%{box-shadow:0 0 40px rgba(56,189,248,0.6)} }
        @keyframes gradient-shift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
        .float-anim { animation: float 4s ease-in-out infinite; }
        .orb { position:absolute; border-radius:50%; filter:blur(80px); opacity:0.15; pointer-events:none; }
    </style>
</head>
<body class="min-h-screen bg-dark-900 text-white overflow-hidden">

<!-- Animated Background Orbs -->
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="orb w-96 h-96 bg-primary-500 top-[-10%] left-[-5%]"></div>
    <div class="orb w-80 h-80 bg-accent-500 bottom-[-10%] right-[-5%]"></div>
    <div class="orb w-64 h-64 bg-cyan-400 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></div>
</div>

<div class="relative z-10 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8 float-anim">
            <a href="<?= BASE_URL ?>" class="inline-flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl btn-primary flex items-center justify-center shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-2xl font-bold gradient-text">FlowFinance</span>
            </a>
            <p class="text-slate-400 text-sm mt-2">Smart Personal Finance for Gen Z 🚀</p>
        </div>

        <!-- Flash Messages -->
        <?php if ($msg = Session::getFlash('success')): ?>
        <div class="mb-4 p-4 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <?php if ($msg = Session::getFlash('error')): ?>
        <div class="mb-4 p-4 rounded-2xl bg-red-500/20 border border-red-500/40 text-red-300 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <!-- Auth Card -->
        <div class="glass rounded-3xl p-8 shadow-2xl">
            <?= $content ?>
        </div>

        <!-- Debug reset link (development) -->
        <?php if ($link = Session::getFlash('reset_link')): ?>
        <div class="mt-4 p-4 rounded-2xl bg-yellow-500/20 border border-yellow-500/40 text-yellow-300 text-xs">
            <strong>Dev Mode:</strong> <a href="<?= $link ?>" class="underline"><?= $link ?></a>
        </div>
        <?php endif; ?>

    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
