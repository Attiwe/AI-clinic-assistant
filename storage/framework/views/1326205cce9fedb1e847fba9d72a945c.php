<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> تعديل فاتورة البيع <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل فاتورة بيع <?php $__env->endSlot(); ?>

    
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('clinicSales', (config) => ({
            items: config.items || [],
            patientSearch: config.patientSearch,
            patientId: config.patientId,
            selectedPatient: config.selectedPatient,
            patientResults: [],
            showPatientDrop: false,

            medicineSearch: '',
            medicineResults: [],
            showMedicineDrop: false,
            scanMode: false,
            stream: null,

            discount: config.discount || 0,
            paidAmount: config.paidAmount || 0,

            get subtotal() {
                return this.items.reduce((s, i) => s + (i.qty * i.price), 0);
            },
            get netAmount() {
                return Math.max(0, this.subtotal - parseFloat(this.discount || 0));
            },
            get change() {
                return Math.max(0, parseFloat(this.paidAmount || 0) - this.netAmount);
            },

            searchPatients() {
                if (this.patientSearch.length < 2) { this.patientResults = []; return; }
                this.patientResults = config.patients.filter(p =>
                    p.name.toLowerCase().includes(this.patientSearch.toLowerCase()) ||
                    (p.phone && p.phone.includes(this.patientSearch))
                ).slice(0, 8);
                this.showPatientDrop = this.patientResults.length > 0;
            },

            selectPatient(p) {
                this.selectedPatient = p;
                this.patientId = p.id;
                this.patientSearch = p.name;
                this.showPatientDrop = false;
            },

            clearPatient() {
                this.selectedPatient = null;
                this.patientId = '';
                this.patientSearch = '';
            },

            async searchMedicines(term) {
                if (!term || term.length < 1) { this.medicineResults = []; return; }
                const resp = await fetch(`<?php echo e(route('clinic-medicines.search', [], false)); ?>?q=${encodeURIComponent(term)}`);
                this.medicineResults = await resp.json();
                this.showMedicineDrop = this.medicineResults.length > 0;
            },

            addMedicine(med) {
                const existing = this.items.find(i => i.medicine_id === med.id);
                if (existing) {
                    existing.qty = Math.min(existing.qty + 1, med.stock_quantity);
                } else {
                    this.items.push({
                        medicine_id: med.id,
                        name: med.name,
                        unit: med.unit,
                        price: med.selling_price,
                        qty: 1,
                        maxQty: med.stock_quantity,
                        barcode: med.barcode,
                        image_url: med.image_url,
                    });
                }
                this.medicineSearch = '';
                this.medicineResults = [];
                this.showMedicineDrop = false;
            },

            removeItem(idx) {
                this.items.splice(idx, 1);
            },

            async openCamera() {
                this.scanMode = true;
                await this.$nextTick();
                try {
                    this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    const v = document.getElementById('sale-camera-preview');
                    if (v) { v.srcObject = this.stream; v.play(); }
                    if (typeof Quagga !== 'undefined') {
                        Quagga.init({ inputStream: { type: 'LiveStream', target: v }, decoder: { readers: ['ean_reader', 'code_128_reader', 'upc_reader'] } }, err => { if (!err) Quagga.start(); });
                        Quagga.onDetected(async result => {
                            const barcode = result.codeResult.code;
                            Quagga.stop();
                            this.closeCamera();
                            const resp = await fetch(`<?php echo e(route('clinic-medicines.barcode', [], false)); ?>?barcode=${encodeURIComponent(barcode)}`);
                            const data = await resp.json();
                            if (data.found) {
                                this.addMedicine(data);
                            } else {
                                this.medicineSearch = barcode;
                                await this.searchMedicines(barcode);
                            }
                        });
                    }
                } catch (e) { alert('تعذّر الوصول للكاميرا'); this.scanMode = false; }
            },

            closeCamera() {
                if (typeof Quagga !== 'undefined') { try { Quagga.stop(); } catch(e){} }
                if (this.stream) { this.stream.getTracks().forEach(t => t.stop()); this.stream = null; }
                this.scanMode = false;
            },

            formatMoney(val) {
                return parseFloat(val || 0).toFixed(2);
            }
        }));
    });
    </script>

    <script id="clinic-sales-data" type="application/json">
    {
        "patientSearch": <?php echo json_encode(old('patient_id', $clinicSale->patient_id) ? ($clinicSale->patient?->name ?? '') : '', 512) ?>,
        "patientId": <?php echo json_encode(old('patient_id', $clinicSale->patient_id ?? ''), 512) ?>,
        "selectedPatient": <?php echo json_encode($clinicSale->patient ? ['id' => $clinicSale->patient->id, 'name' => $clinicSale->patient->name, 'phone' => $clinicSale->patient->phone] : null) ?>,
        "patients": <?php echo json_encode($patients, 15, 512) ?>,
        "items": <?php echo json_encode(old('items') ? [] : $saleItems, 15, 512) ?>,
        "discount": <?php echo json_encode(old('discount', $clinicSale->discount), 512) ?>,
        "paidAmount": <?php echo json_encode(old('paid_amount', $clinicSale->paid_amount), 512) ?>
    }
    </script>

    <div x-data="clinicSales(JSON.parse(document.getElementById('clinic-sales-data').textContent))"
         @click.outside.capture="showPatientDrop=false; showMedicineDrop=false"
         class="relative min-h-[80vh] bg-gradient-to-br from-blue-50/40 via-white to-blue-50/20 p-4 md:p-6 rounded-[2rem] shadow-sm space-y-6 max-w-6xl mx-auto text-right"
         dir="rtl">

        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
            <a href="<?php echo e(route('clinic-sales.show', $clinicSale)); ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white border border-gray-100 text-sm text-gray-500 hover:text-gray-700 font-bold transition-all duration-300 shadow-sm hover:shadow active:scale-95 self-start">
                <svg class="w-4 h-4 ml-1 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                العودة لتفاصيل الفاتورة
            </a>
            <div class="flex items-center justify-between sm:justify-end gap-3 bg-white border border-blue-50/60 rounded-2xl px-5 py-3 shadow-sm">
                <span class="text-xs text-gray-400 font-bold">تعديل فاتورة رقم:</span>
                <span class="font-mono font-bold text-blue-600 text-base"><?php echo e($clinicSale->invoice_number); ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="bg-white rounded-3xl border border-blue-50/50 shadow-md shadow-blue-900/5 p-6 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5">
                    <h3 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm shadow-inner shrink-0">👤</span>
                        المريض (اختياري)
                    </h3>

                    <template x-if="selectedPatient">
                        <div class="flex items-center justify-between p-4 bg-gradient-to-l from-blue-50/60 to-blue-50/10 rounded-2xl border border-blue-100/50">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm" x-text="selectedPatient.name.charAt(0)"></div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm" x-text="selectedPatient.name"></p>
                                    <p class="text-xs text-gray-500 mt-1 font-medium" x-text="selectedPatient.phone"></p>
                                </div>
                            </div>
                            <button @click="clearPatient()" type="button" class="w-8 h-8 rounded-lg text-gray-400 hover:bg-rose-50 hover:text-rose-500 flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>

                    <template x-if="!selectedPatient">
                        <div class="relative">
                            <input type="text" x-model="patientSearch" @input.debounce.300ms="searchPatients()" @focus="searchPatients()"
                                placeholder="ابحث باسم المريض أو رقم الهاتف..."
                                class="w-full pr-12 pl-4 py-3 text-sm rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300"
                                id="patient-search-input">
                            <svg class="absolute right-4 top-3.5 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            
                            <div x-show="showPatientDrop"
                                 class="absolute top-full mt-2 right-0 left-0 bg-white rounded-2xl border border-gray-100 shadow-xl z-30 overflow-hidden max-h-60 overflow-y-auto" style="display:none;">
                                <template x-for="p in patientResults" :key="p.id">
                                    <button type="button" @click="selectPatient(p)"
                                        class="w-full flex items-center gap-3 px-5 py-3 hover:bg-blue-50/50 text-right border-b border-gray-50 last:border-0 transition-colors">
                                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0" x-text="p.name.charAt(0)"></div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-800" x-text="p.name"></p>
                                            <p class="text-xs text-gray-400 mt-0.5 font-medium" x-text="p.phone"></p>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                
                <div class="bg-white rounded-3xl border border-blue-50/50 shadow-md shadow-blue-900/5 p-6 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shadow-inner shrink-0">💊</span>
                            الأدوية المضافة (<span x-text="items.length" class="font-bold text-emerald-600"></span>)
                        </h3>
                        <button @click="openCamera()" type="button" id="btn-scan-barcode-sale"
                            class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition-all duration-300 hover:scale-[1.02] active:scale-95 shadow-sm">
                            📸 مسح باركود بالـ الكاميرا
                        </button>
                    </div>

                    
                    <div class="relative mb-5">
                        <input type="text" x-model="medicineSearch" @input.debounce.200ms="searchMedicines($event.target.value)"
                            @focus="if(medicineSearch) searchMedicines(medicineSearch)"
                            placeholder="ابحث عن دواء بالاسم أو الباركود للإضافة للفاتورة..."
                            class="w-full pr-12 pl-4 py-3 text-sm rounded-2xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none transition-all duration-300"
                            id="medicine-search-input">
                        <svg class="absolute right-4 top-3.5 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>

                        <div x-show="showMedicineDrop" class="absolute top-full mt-2 right-0 left-0 bg-white rounded-2xl border border-gray-100 shadow-xl z-30 overflow-hidden max-h-64 overflow-y-auto" style="display:none;">
                            <template x-for="med in medicineResults" :key="med.id">
                                <button type="button" @click="addMedicine(med)"
                                    class="w-full flex items-center gap-3 px-5 py-3 hover:bg-emerald-50/50 text-right border-b border-gray-50 last:border-0 transition-colors">
                                    <template x-if="med.image_url">
                                        <img :src="med.image_url" class="w-10 h-10 rounded-xl object-cover shrink-0 border border-gray-100">
                                    </template>
                                    <template x-if="!med.image_url">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 text-emerald-600 flex items-center justify-center text-base shrink-0 border border-white shadow-inner">💊</div>
                                    </template>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-800" x-text="med.name"></p>
                                        <p class="text-xs text-gray-400 mt-1 font-medium">
                                            <span x-text="med.unit"></span> •
                                            <span class="text-emerald-600 font-bold" x-text="med.selling_price.toFixed(2) + ' ج.م'"></span> •
                                            المخزون المتاح: <span x-text="med.stock_quantity" class="font-bold"></span>
                                        </p>
                                    </div>
                                    <span class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>

                    
                    <div x-show="items.length > 0" x-cloak class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm bg-white">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                                    <th class="py-4 px-6">الدواء</th>
                                    <th class="py-4 px-6 text-center">الكمية المطلوبة</th>
                                    <th class="py-4 px-6 text-center">سعر الوحدة (ج.م)</th>
                                    <th class="py-4 px-6 text-center">الإجمالي</th>
                                    <th class="py-4 px-6"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm">
                                <template x-for="(item, idx) in items" :key="item.medicine_id">
                                    <tr class="hover:bg-blue-50/10 transition-colors">
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-3">
                                                <template x-if="item.image_url">
                                                    <img :src="item.image_url" class="w-9 h-9 rounded-lg object-cover shrink-0 border border-gray-100">
                                                </template>
                                                <template x-if="!item.image_url">
                                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0 border border-gray-55">💊</div>
                                                </template>
                                                <div>
                                                    <p class="font-bold text-gray-900" x-text="item.name"></p>
                                                    <p class="text-xs text-gray-400 mt-0.5" x-text="item.unit"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button" @click="if(item.qty>1) item.qty--"
                                                    class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold flex items-center justify-center transition-colors active:scale-90">-</button>
                                                <input type="number" x-model.number="item.qty" :min="1" :max="item.maxQty"
                                                    class="w-16 text-center rounded-xl border border-gray-200 py-1.5 text-sm font-bold focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                                                <button type="button" @click="if(item.qty < item.maxQty) item.qty++"
                                                    class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold flex items-center justify-center transition-colors active:scale-90">+</button>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <input type="number" x-model.number="item.price" min="0" step="0.01"
                                                class="w-24 text-center rounded-xl border border-gray-200 py-1.5 text-sm font-bold focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 mx-auto">
                                        </td>
                                        <td class="py-4 px-6 text-center font-bold text-emerald-600" x-text="(item.qty * item.price).toFixed(2) + ' ج.م'"></td>
                                        <td class="py-4 px-6 text-center">
                                            <button type="button" @click="removeItem(idx)" class="p-2 rounded-xl hover:bg-rose-50 text-gray-300 hover:text-rose-500 transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    
                    <div x-show="items.length === 0" x-cloak class="py-12 text-center text-gray-400">
                        <div class="text-5xl mb-3">🛒</div>
                        <p class="text-sm font-bold text-gray-500">سلة البيع فارغة حالياً</p>
                        <p class="text-xs text-gray-400 mt-1">ابحث عن دواء بالأعلى لإضافته للفاتورة</p>
                    </div>
                </div>

                
                <div class="bg-white rounded-3xl border border-blue-50/50 shadow-md shadow-blue-900/5 p-6 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5">
                    <label class="block text-sm font-bold text-gray-700 mb-2.5">ملاحظات الفاتورة (اختياري)</label>
                    <textarea id="sale-notes-textarea" name="notes" rows="2"
                        class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-none bg-gray-50/20"
                        placeholder="اكتب أي ملاحظات إضافية بخصوص هذه الفاتورة..."><?php echo e(old('notes', $clinicSale->notes)); ?></textarea>
                </div>
            </div>

            
            <div class="space-y-4">
                <div class="bg-white rounded-3xl border border-blue-50/50 shadow-md shadow-blue-900/5 p-6 sticky top-24 space-y-5">
                    <h3 class="text-sm font-bold text-gray-700 pb-3 border-b border-gray-100 flex items-center gap-2">
                        <span class="text-lg">🧾</span> ملخص وتفاصيل الحساب
                    </h3>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center py-1">
                            <span class="font-bold text-gray-500">الإجمالي الفرعي</span>
                            <span class="font-bold text-gray-800 text-base" x-text="formatMoney(subtotal) + ' ج.م'"></span>
                        </div>
                        <div class="flex justify-between items-center py-1">
                            <label class="font-bold text-gray-500" for="discount-input">الخصم الإجمالي (ج.م)</label>
                            <input type="number" id="discount-input" x-model.number="discount" min="0" step="0.01"
                                class="w-24 text-center rounded-xl border border-gray-200 py-1.5 text-sm font-bold focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        </div>
                        
                        <div class="flex justify-between items-center py-4 bg-emerald-50/80 rounded-2xl px-4 border border-emerald-100/50">
                            <span class="font-bold text-emerald-800">الصافي المطلوب</span>
                            <span class="text-xl font-bold text-emerald-800" x-text="formatMoney(netAmount) + ' ج.م'"></span>
                        </div>
                        
                        <div class="flex justify-between items-center py-1">
                            <label class="font-bold text-gray-500" for="paid-input">المبلغ المدفوع (ج.م)</label>
                            <input type="number" id="paid-input" x-model.number="paidAmount" min="0" step="0.01"
                                class="w-24 text-center rounded-xl border border-gray-200 py-1.5 text-sm font-bold focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        </div>

                        <div x-show="change > 0" class="flex justify-between items-center py-3.5 bg-blue-50/80 rounded-2xl px-4 border border-blue-100/50" style="display:none;">
                            <span class="font-bold text-blue-800">المبلغ المتبقي للعميل</span>
                            <span class="font-bold text-blue-800 text-lg" x-text="formatMoney(change) + ' ج.م'"></span>
                        </div>
                    </div>

                    
                    
                    <form id="sale-form" action="<?php echo e(route('clinic-sales.update', $clinicSale)); ?>" method="POST" class="pt-2">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="patient_id" x-bind:value="patientId">
                        <input type="hidden" name="discount" x-bind:value="discount">
                        <input type="hidden" name="paid_amount" x-bind:value="paidAmount">
                        <input type="hidden" id="notes-hidden" name="notes" value="">
                        <template x-for="(item, idx) in items" :key="item.medicine_id">
                            <div>
                                <input type="hidden" :name="`items[${idx}][medicine_id]`" :value="item.medicine_id">
                                <input type="hidden" :name="`items[${idx}][quantity]`" :value="item.qty">
                                <input type="hidden" :name="`items[${idx}][unit_price]`" :value="item.price">
                            </div>
                        </template>

                        <button type="button" id="btn-submit-sale"
                            @click="
                                if (items.length === 0) { alert('أضف دواءً واحداً على الأقل للمتابعة'); return; }
                                const notesEl = document.getElementById('sale-notes-textarea');
                                if (notesEl) document.getElementById('notes-hidden').value = notesEl.value;
                                document.getElementById('sale-form').submit();
                            "
                            class="w-full py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer active:scale-98"
                            :disabled="items.length === 0"
                            :class="items.length === 0 ? 'opacity-40 cursor-not-allowed shadow-none' : ''">
                            <svg class="w-5 h-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            حفظ وتعديل الفاتورة
                        </button>
                    </form>

                    <?php if($errors->any()): ?>
                        <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 text-right">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p class="text-xs text-rose-600 font-bold flex items-center gap-1.5">
                                    <span class="shrink-0">•</span>
                                    <span><?php echo e($err); ?></span>
                                </p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div x-show="scanMode" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none;">
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="closeCamera()"></div>
            <div class="relative bg-gray-950 w-full max-w-md rounded-3xl shadow-2xl overflow-hidden z-10 border border-white/10">
                <div class="flex items-center justify-between p-5 border-b border-white/10">
                    <button @click="closeCamera()" type="button" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">✕</button>
                    <h3 class="text-white font-bold text-sm">مسح باركود الدواء</h3>
                </div>
                <div class="relative aspect-video bg-black">
                    <video id="sale-camera-preview" autoplay muted playsinline class="w-full h-full object-cover"></video>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-52 h-32 border-2 border-emerald-400 rounded-2xl relative shadow-[0_0_20px_rgba(52,211,153,0.3)]">
                            <div class="w-full h-0.5 bg-emerald-400 absolute top-1/2 left-0 -translate-y-1/2 animate-pulse shadow-sm"></div>
                        </div>
                    </div>
                </div>
                <div class="p-5 text-center bg-gray-900">
                    <p class="text-white/60 text-xs">وجّه كاميرا الهاتف نحو الباركود ليتم التعرف على الدواء وإضافته تلقائياً</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-sales/edit.blade.php ENDPATH**/ ?>