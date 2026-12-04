<div class="glass rounded-xl border border-white/5" x-data="usersPage()">
    <div class="p-4 border-b border-white/5 flex justify-between items-center">
        <h3 class="font-semibold text-white">Users List (<?= $total ?>)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead class="bg-white/5 text-slate-400 text-xs">
                <tr>
                    <th class="p-4 font-medium">ID</th>
                    <th class="p-4 font-medium">Name</th>
                    <th class="p-4 font-medium">Email</th>
                    <th class="p-4 font-medium">Role</th>
                    <th class="p-4 font-medium">Status</th>
                    <th class="p-4 font-medium">Joined</th>
                    <th class="p-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php foreach($users as $u): ?>
                <tr>
                    <td class="p-4 text-slate-400">#<?= $u['id'] ?></td>
                    <td class="p-4 text-white font-medium"><?= htmlspecialchars($u['name']) ?></td>
                    <td class="p-4 text-slate-400"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-[10px] uppercase <?= $u['role']==='admin'?'bg-primary/20 text-primary':'bg-slate-500/20 text-slate-300' ?>">
                            <?= $u['role'] ?>
                        </span>
                    </td>
                    <td class="p-4">
                        <button @click="toggleStatus(<?= $u['id'] ?>)" class="px-2 py-1 rounded text-[10px] uppercase <?= $u['is_active']?'bg-emerald-500/20 text-emerald-400':'bg-red-500/20 text-red-400' ?>">
                            <?= $u['is_active'] ? 'Active' : 'Banned' ?>
                        </button>
                    </td>
                    <td class="p-4 text-slate-400 text-xs"><?= date('Y-m-d H:i', strtotime($u['created_at'])) ?></td>
                    <td class="p-4 text-right">
                        <button class="text-xs text-primary hover:underline">Edit</button>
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

<script>
function usersPage() {
    return {
        async toggleStatus(id) {
            if(!confirm('Change user status?')) return;
            const r = await apiPost('<?= BASE_URL ?>/admin/user/toggle', {id});
            if(r.success) location.reload();
            else alert(r.message);
        }
    }
}
</script>
