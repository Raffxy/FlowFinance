<div class="glass rounded-xl border border-white/5 p-6 max-w-xl">
    <h3 class="font-bold text-white text-lg mb-6">System Settings</h3>
    
    <form action="<?= BASE_URL ?>/admin/settings/save" method="POST" class="space-y-4">
        <input type="hidden" name="_token" value="<?= Session::csrfToken() ?>">
        
        <div>
            <label class="block text-xs text-slate-400 mb-1.5 font-medium">App Name</label>
            <input type="text" value="FlowFinance" class="w-full px-4 py-2 rounded bg-white/5 border border-white/10 text-white text-sm focus:border-primary focus:outline-none">
        </div>
        
        <div>
            <label class="block text-xs text-slate-400 mb-1.5 font-medium">Tesseract OCR Path</label>
            <input type="text" value="tesseract" class="w-full px-4 py-2 rounded bg-white/5 border border-white/10 text-white text-sm focus:border-primary focus:outline-none" placeholder="/usr/bin/tesseract">
        </div>
        
        <div>
            <label class="block text-xs text-slate-400 mb-1.5 font-medium">Telegram Bot Token</label>
            <input type="password" value="****************" class="w-full px-4 py-2 rounded bg-white/5 border border-white/10 text-white text-sm focus:border-primary focus:outline-none">
        </div>

        <button type="submit" class="bg-primary text-white px-6 py-2 rounded mt-4 font-medium hover:bg-primary/80 transition">Save Settings</button>
    </form>
</div>
