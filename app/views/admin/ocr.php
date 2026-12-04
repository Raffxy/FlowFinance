<div class="glass rounded-xl border border-white/5">
    <div class="p-4 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold text-white">OCR Logs</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white/5 text-slate-400 text-xs">
                <tr>
                    <th class="p-4 font-medium">ID</th>
                    <th class="p-4 font-medium">Date</th>
                    <th class="p-4 font-medium">User</th>
                    <th class="p-4 font-medium">Image</th>
                    <th class="p-4 font-medium">Store</th>
                    <th class="p-4 font-medium">Score</th>
                    <th class="p-4 font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-sm">
                <?php foreach($receipts as $r): ?>
                <tr>
                    <td class="p-4 text-slate-500">#<?= $r['id'] ?></td>
                    <td class="p-4 text-slate-400"><?= $r['created_at'] ?></td>
                    <td class="p-4 text-white"><?= htmlspecialchars($r['user_name']) ?></td>
                    <td class="p-4">
                        <a href="<?= BASE_URL ?>/../storage/receipts/<?= $r['image_path'] ?>" target="_blank" class="text-primary hover:underline text-xs">View Image</a>
                    </td>
                    <td class="p-4 text-slate-300"><?= htmlspecialchars($r['store_name'] ?: '-') ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-[10px] <?= $r['confidence_score']>70?'bg-emerald-500/20 text-emerald-400':'bg-yellow-500/20 text-yellow-400' ?>">
                            <?= $r['confidence_score'] ?>%
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-[10px] uppercase bg-white/10 text-slate-300"><?= $r['status'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
