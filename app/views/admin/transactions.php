<div class="glass rounded-xl border border-white/5">
    <div class="p-4 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold text-white">Semua Transaksi (<?= $total ?>)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white/5 text-slate-400 text-xs">
                <tr>
                    <th class="p-4 font-medium">ID</th>
                    <th class="p-4 font-medium">Date</th>
                    <th class="p-4 font-medium">User</th>
                    <th class="p-4 font-medium">Type</th>
                    <th class="p-4 font-medium">Category</th>
                    <th class="p-4 font-medium text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-sm">
                <?php foreach($transactions as $t): ?>
                <tr>
                    <td class="p-4 text-slate-500">#<?= $t['id'] ?></td>
                    <td class="p-4 text-slate-400"><?= $t['transaction_date'] ?></td>
                    <td class="p-4 text-white"><?= htmlspecialchars($t['user_name']) ?><br><span class="text-[10px] text-slate-500"><?= htmlspecialchars($t['user_email']) ?></span></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-[10px] <?= $t['type']==='income'?'bg-emerald-500/20 text-emerald-400':'bg-red-500/20 text-red-400' ?> uppercase">
                            <?= $t['type'] ?>
                        </span>
                    </td>
                    <td class="p-4 text-slate-300"><?= htmlspecialchars($t['category']) ?></td>
                    <td class="p-4 text-right font-medium <?= $t['type']==='income'?'text-emerald-400':'text-red-400' ?>">
                        Rp <?= number_format($t['amount']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="p-4 border-t border-white/5 flex gap-2 justify-center">
        <?php for($i=1; $i<=$totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="w-8 h-8 flex items-center justify-center rounded bg-white/5 <?= $i==$page?'text-white border border-primary':'text-slate-400 hover:bg-white/10' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
