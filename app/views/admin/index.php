<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="glass rounded-xl p-6 border-l-4 border-primary">
        <h3 class="text-slate-400 mb-1">Total Users</h3>
        <p class="text-3xl font-bold text-white"><?= number_format($stats['users']) ?></p>
    </div>
    <div class="glass rounded-xl p-6 border-l-4 border-emerald-500">
        <h3 class="text-slate-400 mb-1">Total Transactions</h3>
        <p class="text-3xl font-bold text-white"><?= number_format($stats['transactions']) ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass rounded-xl border border-white/5">
        <div class="p-4 border-b border-white/5 flex justify-between">
            <h3 class="font-semibold text-white">Recent Users</h3>
            <a href="<?= BASE_URL ?>/admin/users" class="text-primary text-xs hover:underline">View All</a>
        </div>
        <div class="p-0">
            <table class="w-full text-left">
                <thead class="bg-white/5 text-slate-400 text-xs">
                    <tr><th class="p-3 font-medium">Name</th><th class="p-3 font-medium">Email</th><th class="p-3 font-medium">Joined</th></tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php foreach($recentUsers as $u): ?>
                    <tr>
                        <td class="p-3 text-white"><?= htmlspecialchars($u['name']) ?></td>
                        <td class="p-3 text-slate-400"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="p-3 text-slate-400"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass rounded-xl border border-white/5">
        <div class="p-4 border-b border-white/5 flex justify-between">
            <h3 class="font-semibold text-white">Recent Transactions</h3>
            <a href="<?= BASE_URL ?>/admin/transactions" class="text-primary text-xs hover:underline">View All</a>
        </div>
        <div class="p-0">
            <table class="w-full text-left">
                <thead class="bg-white/5 text-slate-400 text-xs">
                    <tr><th class="p-3 font-medium">User</th><th class="p-3 font-medium">Type</th><th class="p-3 font-medium text-right">Amount</th></tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php foreach($recentTx as $t): ?>
                    <tr>
                        <td class="p-3 text-white truncate max-w-[100px]"><?= htmlspecialchars($t['user_name']) ?></td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-[10px] <?= $t['type']==='income'?'bg-emerald-500/20 text-emerald-400':'bg-red-500/20 text-red-400' ?> uppercase">
                                <?= $t['type'] ?>
                            </span>
                        </td>
                        <td class="p-3 text-right text-white">Rp <?= number_format($t['amount']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
