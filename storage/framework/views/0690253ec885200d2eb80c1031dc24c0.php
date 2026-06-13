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
     <?php $__env->slot('title', null, []); ?> فاتورة <?php echo e($sale->invoice_number); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تفاصيل الفاتورة <?php $__env->endSlot(); ?>

    <?php
        // Secure share logic and formatted phone number
        $phone = null;
        $encodedWhatsappText = '';
        if ($sale->patient && $sale->patient->phone) {
            $rawPhone = preg_replace('/[^0-9]/', '', $sale->patient->phone);
            if (str_starts_with($rawPhone, '00')) {
                $rawPhone = substr($rawPhone, 2);
            }
            if (str_starts_with($rawPhone, '0') && strlen($rawPhone) === 11) {
                $rawPhone = '2' . $rawPhone;
            } elseif (!str_starts_with($rawPhone, '2') && strlen($rawPhone) === 10) {
                $rawPhone = '20' . $rawPhone;
            }
            $phone = $rawPhone;

            // Construct invoice details text for WhatsApp
            $whatsappText = "🏥 *" . ($sale->doctor->clinic_name ?: 'عيادة الرعاية الطبية') . "*\n";
            $whatsappText .= "=============================\n\n";
            $whatsappText .= "👤 *بيانات فاتورة البيع:*\n";
            $whatsappText .= "▪️ *المريض:* " . $sale->patient->name . "\n";
            $whatsappText .= "▪️ *رقم الفاتورة:* " . $sale->invoice_number . "\n";
            $whatsappText .= "▪️ *التاريخ:* " . $sale->sold_at->format('Y-m-d H:i') . "\n\n";

            $whatsappText .= "💊 *الأدوية والمبيعات:*\n";
            $whatsappText .= "-----------------------------\n";
            foreach ($sale->items as $index => $item) {
                $whatsappText .= ($index + 1) . "️⃣ *" . ($item->medicine?->name ?? 'دواء') . "*\n";
                $whatsappText .= "   🔹 *الكمية:* " . $item->quantity . " (" . ($item->medicine?->unit ?? 'وحدة') . ")\n";
                $whatsappText .= "   🔹 *سعر الوحدة:* " . number_format($item->unit_price, 2) . " ج.م\n";
                $whatsappText .= "   🔹 *المجموع:* " . number_format($item->subtotal, 2) . " ج.م\n";
                $whatsappText .= "-----------------------------\n";
            }

            $whatsappText .= "\n💵 *تفاصيل الحساب:*\n";
            $whatsappText .= "▪️ *الإجمالي الفرعي:* " . number_format($sale->total_amount, 2) . " ج.م\n";
            if ($sale->discount > 0) {
                $whatsappText .= "▪️ *الخصم:* - " . number_format($sale->discount, 2) . " ج.م\n";
            }
            $whatsappText .= "▪️ *الصافي المستحق:* " . number_format($sale->net_amount, 2) . " ج.م\n";
            $whatsappText .= "▪️ *المبلغ المدفوع:* " . number_format($sale->paid_amount, 2) . " ج.م\n";
            if ($sale->change > 0) {
                $whatsappText .= "▪️ *الباقي للمريض:* " . number_format($sale->change, 2) . " ج.م\n";
            }

            $whatsappText .= "\n✨ *مع تمنياتنا لك بالشفاء العاجل والدوام على الصحة!* ✨\n";
            $whatsappText .= "👨‍⚕️ *دكتور / " . $sale->doctor->name . "*";

            $encodedWhatsappText = rawurlencode($whatsappText);
        }
    ?>

    <div class="max-w-3xl mx-auto space-y-6">

        
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="<?php echo e(route('clinic-sales.index')); ?>" class="hover:text-blue-600 font-semibold transition-colors">سجل المبيعات</a>
            <svg class="w-3 h-3 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-bold text-gray-700"><?php echo e($sale->invoice_number); ?></span>
        </div>

        
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl overflow-hidden" id="invoice-printable">
            
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold">فاتورة بيع</h1>
                        <p class="text-blue-200 text-sm mt-1"><?php echo e($sale->sold_at->format('d/m/Y — H:i')); ?></p>
                    </div>
                    <div class="text-left">
                        <p class="text-sm text-blue-200">رقم الفاتورة</p>
                        <p class="text-xl font-mono font-bold mt-0.5"><?php echo e($sale->invoice_number); ?></p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-blue-200 text-xs font-bold uppercase">الطبيب / العيادة</p>
                        <p class="font-bold mt-0.5"><?php echo e($sale->doctor->name); ?></p>
                        <?php if($sale->doctor->clinic_name): ?>
                            <p class="text-blue-200 text-xs"><?php echo e($sale->doctor->clinic_name); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="text-left">
                        <p class="text-blue-200 text-xs font-bold uppercase">المريض</p>
                        <?php if($sale->patient): ?>
                            <p class="font-bold mt-0.5"><?php echo e($sale->patient->name); ?></p>
                            <p class="text-blue-200 text-xs"><?php echo e($sale->patient->phone); ?></p>
                        <?php else: ?>
                            <p class="text-blue-200 mt-0.5">— بيع نقدي —</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="p-6 md:p-8">
                <table class="w-full text-right text-sm mb-6">
                    <thead>
                        <tr class="border-b-2 border-gray-100 text-xs font-bold text-gray-400 uppercase">
                            <th class="pb-3">#</th>
                            <th class="pb-3">الدواء</th>
                            <th class="pb-3 text-center">الكمية</th>
                            <th class="pb-3">سعر الوحدة</th>
                            <th class="pb-3 text-left">المجموع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__currentLoopData = $sale->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-3 text-gray-400 text-xs font-bold"><?php echo e($i + 1); ?></td>
                                <td class="py-3">
                                    <p class="font-bold text-gray-900"><?php echo e($item->medicine?->name ?? '—'); ?></p>
                                    <p class="text-xs text-gray-400"><?php echo e($item->medicine?->unit); ?></p>
                                </td>
                                <td class="py-3 text-center font-bold text-gray-700"><?php echo e($item->quantity); ?></td>
                                <td class="py-3 font-semibold text-gray-700"><?php echo e(number_format($item->unit_price, 2)); ?> ج.م</td>
                                <td class="py-3 font-bold text-gray-900 text-left"><?php echo e(number_format($item->subtotal, 2)); ?> ج.م</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>

                
                <div class="border-t border-gray-100 pt-4 space-y-2 max-w-xs mr-auto">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">الإجمالي الفرعي</span>
                        <span class="font-bold"><?php echo e(number_format($sale->total_amount, 2)); ?> ج.م</span>
                    </div>
                    <?php if($sale->discount > 0): ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-rose-500">الخصم</span>
                            <span class="font-bold text-rose-500">- <?php echo e(number_format($sale->discount, 2)); ?> ج.م</span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-2 mt-2">
                        <span class="text-gray-800">الصافي المستحق</span>
                        <span class="text-emerald-600"><?php echo e(number_format($sale->net_amount, 2)); ?> ج.م</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">المبلغ المدفوع</span>
                        <span class="font-bold"><?php echo e(number_format($sale->paid_amount, 2)); ?> ج.م</span>
                    </div>
                    <?php if($sale->change > 0): ?>
                        <div class="flex justify-between text-sm bg-blue-50 rounded-xl px-3 py-2">
                            <span class="text-blue-700 font-bold">الباقي (تسليم)</span>
                            <span class="font-bold text-blue-700"><?php echo e(number_format($sale->change, 2)); ?> ج.م</span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($sale->notes): ?>
                    <div class="mt-6 p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <p class="text-xs font-bold text-amber-700 mb-1">ملاحظات</p>
                        <p class="text-sm text-amber-900"><?php echo e($sale->notes); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="px-8 pb-6 flex justify-between items-center border-t border-gray-100 pt-4">
                <span class="text-xs text-gray-400">تاريخ الإصدار: <?php echo e($sale->created_at->format('d/m/Y H:i')); ?></span>
                <div class="flex items-center gap-2 no-print">
                    <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors" id="btn-print-invoice">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        طباعة الفاتورة
                    </button>
                    
                    <?php if($phone): ?>
                        <button type="button" onclick="shareInvoiceWhatsApp()" id="share-whatsapp-btn" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 font-bold text-sm transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.966a9.78 9.78 0 00-6.925-2.879c-5.443 0-9.866 4.372-9.87 9.802 0 1.714.452 3.393 1.312 4.869l-.98 3.58 3.663-.958zm13.016-8.228c-.31-.156-1.83-.901-2.112-1.004-.282-.103-.489-.156-.696.156-.206.312-.8.1.997-.37.282.804.834 1.102 1.134.3.3.155.602.079.804-.078.201-.156 1.004-.37 1.83-.901.826-.53 1.033-.679 1.102-.596.07.085.07.491-.103.834-.172.343-1.004.901-1.004.901a2.11 2.11 0 01-1.022.569c-.31.082-.628.082-.938-.004-.156-.041-1.393-.515-2.653-1.638-1.004-.897-1.687-2.007-1.887-2.348-.2-.343-.021-.53.15-.7.156-.156.31-.343.464-.515.156-.172.206-.292.31-.489.103-.201.051-.37-.026-.53-.078-.156-.696-1.678-.954-2.302-.25-.602-.505-.515-.696-.515h-.595c-.206 0-.543.078-.826.37-.282.31-1.077 1.051-1.077 2.562 0 1.514 1.102 2.981 1.25 3.19.15.206 2.17 3.31 5.258 4.638.734.31 1.312.502 1.761.643.734.232 1.4.201 1.93.124.59-.088 1.83-.748 2.086-1.472.257-.721.257-1.343.18-1.472-.076-.129-.283-.206-.593-.362z"/>
                            </svg>
                            ارسال بالواتساب
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap justify-between items-center w-full gap-3">
            <div class="flex gap-3">
                <a href="<?php echo e(route('clinic-sales.index')); ?>" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-colors">
                    ← العودة لسجل المبيعات
                </a>
                <a href="<?php echo e(route('clinic-sales.create', $sale->patient_id ? ['patient_id'=>$sale->patient_id] : [])); ?>"
                   class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition-colors">
                    + بيع جديد
                </a>
            </div>
            
            <div class="flex gap-2">
                <a href="<?php echo e(route('clinic-sales.edit', $sale)); ?>"
                   class="px-5 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 font-bold text-sm transition-colors"
                   id="btn-edit-sale">
                    تعديل الفاتورة
                </a>
                
                <form action="<?php echo e(route('clinic-sales.destroy', $sale)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                            onclick="openDeleteModal(this.closest('form'), 'حذف الفاتورة', 'تحذير: هل أنت متأكد من حذف الفاتورة رقم «<?php echo e($sale->invoice_number); ?>»؟ لا يمكن التراجع عن هذا الإجراء وسيتم إرجاع الأدوية المباعة للمخزون.')"
                            class="px-5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 font-bold text-sm transition-colors cursor-pointer"
                            id="btn-delete-sale">
                        حذف الفاتورة
                    </button>
                </form>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>

    <script src="<?php echo e(asset('html2canvas-pro.js')); ?>"></script>
    <script>
        async function shareInvoiceWhatsApp() {
            const shareBtn = document.getElementById('share-whatsapp-btn');
            if (!shareBtn) return;

            const originalHtml = shareBtn.innerHTML;
            shareBtn.disabled = true;
            shareBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin inline-block ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري...
            `;

            const card = document.getElementById('invoice-printable');

            try {
                const canvas = await html2canvas(card, {
                    scale: 3,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    allowTaint: true,
                    ignoreElements: function(element) {
                        return element.classList.contains('no-print');
                    }
                });

                let copiedToClipboard = false;
                try {
                    const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
                    if (blob && navigator.clipboard && window.ClipboardItem) {
                        await navigator.clipboard.write([
                            new ClipboardItem({ [blob.type]: blob })
                        ]);
                        copiedToClipboard = true;
                    }
                } catch (err) {
                    console.warn("Clipboard copy not supported or failed:", err);
                }

                const link = document.createElement('a');
                const patientName = "<?php echo e($sale->patient?->name); ?>".replace(/\s+/g, '_');
                const invoiceNum = "<?php echo e($sale->invoice_number); ?>";
                link.download = `فاتورة_${patientName}_${invoiceNum}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();

                if (copiedToClipboard) {
                    alert("تم تحميل صورة الفاتورة ونسخها للحافظة! يمكنك لصقها بالواتساب مباشرة (Ctrl+V) أو إرفاق الملف المحمل.");
                } else {
                    alert("تم تحميل صورة الفاتورة بنجاح! سيتم فتح الواتساب لإرفاقها وإرسالها للمريض.");
                }

                const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedWhatsappText); ?>";
                window.open(waUrl, '_blank');
            } catch (error) {
                console.error("Error generating image for share:", error);
                if (confirm("حدث خطأ أثناء إعداد الصورة. هل تريد إرسال تفاصيل الفاتورة كنص فقط؟")) {
                    const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedWhatsappText); ?>";
                    window.open(waUrl, '_blank');
                }
            } finally {
                shareBtn.disabled = false;
                shareBtn.innerHTML = originalHtml;
            }
        }
    </script>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-sales/show.blade.php ENDPATH**/ ?>