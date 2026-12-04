<div x-data="ocrPage()" class="max-w-4xl mx-auto space-y-6">

    <div class="text-center space-y-2">
        <div class="inline-flex w-16 h-16 rounded-2xl bg-primary-500/20 text-primary-400 items-center justify-center mb-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900 dark:text-white">📸 Scan Struk OCR</h2>
        <p class="text-slate-400 text-sm max-w-md mx-auto">Upload foto struk belanjamu dan sistem kami akan membaca nominalnya secara otomatis menggunakan AI Tesseract OCR.</p>
    </div>

    <!-- Step 1: Upload -->
    <div x-show="step === 1" class="glass rounded-3xl p-8 text-center" x-transition>
        <div class="border-2 border-dashed border-white/20 rounded-2xl p-10 hover:bg-white/5 transition group cursor-pointer relative"
             @dragover.prevent="$el.classList.add('border-primary-400')"
             @dragleave.prevent="$el.classList.remove('border-primary-400')"
             @drop.prevent="$el.classList.remove('border-primary-400'); handleDrop($event)">
            
            <input type="file" x-ref="fileInput" @change="handleFile" accept="image/jpeg, image/png, image/webp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            
            <svg class="w-12 h-12 text-slate-400 mx-auto mb-4 group-hover:text-primary-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            <p class="text-slate-900 dark:text-white font-medium mb-1">Klik atau Tarik foto ke sini</p>
            <p class="text-slate-400 text-xs">Mendukung JPG, PNG, WEBP (Max 10MB)</p>
        </div>
    </div>

    <!-- Step 2: Scanning (Loading) -->
    <div x-show="step === 2" class="glass rounded-3xl p-12 text-center" style="display:none;" x-transition>
        <div class="relative w-32 h-32 mx-auto mb-6">
            <div class="absolute inset-0 rounded-2xl border-4 border-white/10"></div>
            <div class="absolute inset-0 rounded-2xl border-4 border-primary-500 border-t-transparent animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center text-3xl">🤖</div>
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2" x-text="scanStatus">Membaca gambar...</h3>
        <p class="text-slate-400 text-sm">Harap tunggu, AI sedang mengekstrak data dari struk kamu.</p>
        
        <!-- Progress bar -->
        <div class="w-full max-w-sm mx-auto h-2 bg-white/10 rounded-full mt-6 overflow-hidden">
            <div class="h-full bg-primary-500 transition-all duration-300" :style="`width: ${scanProgress}%`"></div>
        </div>
    </div>

    <!-- Step 3: Result & Edit -->
    <div x-show="step === 3" class="grid grid-cols-1 md:grid-cols-2 gap-6" style="display:none;" x-transition>
        <!-- Image Preview -->
        <div class="glass rounded-2xl p-4 flex flex-col">
            <h3 class="font-semibold text-slate-900 dark:text-white mb-3 text-sm">Preview Gambar</h3>
            <div class="flex-1 rounded-xl overflow-hidden bg-black/30 flex items-center justify-center relative min-h-[300px]">
                <img :src="previewUrl" class="max-w-full max-h-[500px] object-contain">
                <!-- Scanning effect overlay -->
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary-500/20 to-transparent h-1/4 animate-[float_3s_ease-in-out_infinite] opacity-50 mix-blend-overlay pointer-events-none"></div>
            </div>
        </div>

        <!-- Form Result -->
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-slate-900 dark:text-white text-lg">Pindai Struk Belanja</h3>
                <div class="px-2.5 py-1 rounded-full text-[10px] font-bold"
                     :class="result.confidence > 70 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-yellow-500/20 text-yellow-400'">
                    Akurasi: <span x-text="result.confidence"></span>%
                </div>
            </div>

            <div x-show="result.confidence < 50" class="mb-4 p-3 rounded-xl bg-yellow-500/10 border border-yellow-500/30 text-yellow-300 text-xs flex gap-2">
                ⚠️ <p>Akurasi rendah. Mohon periksa kembali hasil bacaan dan edit jika perlu.</p>
            </div>

            <form @submit.prevent="saveTransaction" class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1.5 font-medium">Nama Toko / Catatan</label>
                    <input type="text" x-model="formData.description" placeholder="Nama toko..." required
                           class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1.5 font-medium">Kategori</label>
                        <select x-model="formData.category" required class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white text-sm focus:border-primary-400 focus:outline-none">
                            <option value="Makanan">🍔 Makanan</option>
                            <option value="Belanja">🛒 Belanja</option>
                            <option value="Kesehatan">❤️ Kesehatan</option>
                            <option value="Lainnya">📦 Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5 font-medium">Tanggal</label>
                        <input type="date" x-model="formData.date" required
                               class="w-full px-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white text-sm focus:border-primary-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5 font-medium">Total Nominal (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-medium text-sm">Rp</span>
                        <input type="number" x-model="formData.amount" min="1" required
                               class="w-full pl-12 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-lg font-bold focus:border-primary-400 focus:outline-none text-right font-mono">
                    </div>
                </div>

                <!-- Items list (collapsible) -->
                <div x-show="result.items && result.items.length > 0" class="mt-4" x-data="{show:false}">
                    <button type="button" @click="show=!show" class="text-xs text-primary-400 flex items-center gap-1 hover:underline">
                        <svg class="w-4 h-4 transition-transform" :class="show?'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        Lihat detail item dibaca (<span x-text="result.items.length"></span>)
                    </button>
                    <div x-show="show" class="mt-2 space-y-1 max-h-40 overflow-y-auto pr-2" x-transition>
                        <template x-for="item in result.items" :key="item.name">
                            <div class="flex justify-between text-xs py-1.5 border-b border-white/5 last:border-0">
                                <span class="text-slate-300 truncate pr-2" x-text="item.name"></span>
                                <span class="text-slate-400 whitespace-nowrap" x-text="'Rp ' + Math.round(item.price).toLocaleString('id-ID')"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" @click="reset()" class="flex-1 px-4 py-3 rounded-xl bg-white/5 text-white text-sm font-semibold hover:bg-white/10 transition">
                        Batal
                    </button>
                    <button type="submit" :disabled="saving" class="flex-1 btn-primary py-3 rounded-xl text-white text-sm font-semibold flex items-center justify-center gap-2">
                        <svg x-show="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Transaksi'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function ocrPage() {
    return {
        step: 1, // 1: upload, 2: scanning, 3: result
        file: null,
        previewUrl: '',
        scanStatus: 'Mengupload...',
        scanProgress: 0,
        result: {
            receipt_id: null,
            confidence: 0,
            items: []
        },
        formData: {
            description: '', category: 'Makanan', date: '', amount: ''
        },
        saving: false,

        handleFile(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                this.processFile(files[0]);
            }
        },
        handleDrop(e) {
            const files = e.dataTransfer.files;
            if (files && files.length > 0) {
                this.processFile(files[0]);
            }
        },
        reset() {
            this.step = 1; this.file = null; this.previewUrl = '';
            this.$refs.fileInput.value = '';
        },
        async processFile(file) {
            if (!file.type.match('image.*')) { showToast('Hanya format gambar yang didukung.', 'error'); return; }
            if (file.size > 10*1024*1024) { showToast('Ukuran file maksimal 10MB.', 'error'); return; }

            this.file = file;
            this.previewUrl = URL.createObjectURL(file);
            this.step = 2;
            this.scanProgress = 20;
            this.scanStatus = 'Mengirim gambar...';

            const formData = new FormData();
            formData.append('receipt', file);
            formData.append('_token', '<?= Session::csrfToken() ?>');

            try {
                // Simulate progress
                const interval = setInterval(() => {
                    if (this.scanProgress < 90) this.scanProgress += 5;
                    if (this.scanProgress > 50) this.scanStatus = 'Menganalisa teks (OCR)...';
                }, 300);

                const response = await fetch('<?= BASE_URL ?>/ocr/upload', {
                    method: 'POST', body: formData, headers: {'X-Requested-With':'XMLHttpRequest'}
                });
                
                clearInterval(interval);
                this.scanProgress = 100;
                
                const data = await response.json();
                
                if (data.success) {
                    setTimeout(() => {
                        this.result.receipt_id = data.receipt_id;
                        this.result.confidence = data.confidence || 0;
                        this.result.items = data.parsed.items || [];
                        
                        this.formData.description = data.parsed.store_name || 'Struk Belanja';
                        this.formData.date = data.parsed.date || '<?= date('Y-m-d') ?>';
                        this.formData.amount = data.parsed.total || '';
                        
                        // Smart categorize based on store name
                        const descLower = this.formData.description.toLowerCase();
                        if (descLower.includes('indomaret') || descLower.includes('alfamart') || descLower.includes('superindo')) {
                            this.formData.category = 'Belanja';
                        } else if (descLower.includes('apotek') || descLower.includes('k24')) {
                            this.formData.category = 'Kesehatan';
                        }
                        
                        this.step = 3;
                    }, 500);
                } else {
                    showToast(data.message, 'error');
                    this.reset();
                }
            } catch (err) {
                showToast('Gagal terhubung ke server.', 'error');
                this.reset();
            }
        },
        async saveTransaction() {
            this.saving = true;
            const r = await apiPost('<?= BASE_URL ?>/ocr/save', {
                receipt_id: this.result.receipt_id,
                amount: this.formData.amount,
                category: this.formData.category,
                date: this.formData.date,
                description: this.formData.description
            });
            this.saving = false;
            
            if (r.success) {
                showToast(r.message);
                setTimeout(() => window.location.href = '<?= BASE_URL ?>/expense', 1000);
            } else {
                showToast(r.message, 'error');
            }
        }
    }
}
</script>
