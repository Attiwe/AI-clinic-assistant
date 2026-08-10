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
     <?php $__env->slot('title', null, []); ?> زيارة تغذية رقم <?php echo e($session->session_number); ?> — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between flex-wrap gap-4 no-print">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-2xl bg-gradient-to-br from-lime-500 to-emerald-600 flex items-center justify-center text-white text-lg shadow-sm">
                    📋
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        تقرير زيارة التغذية رقم #<?php echo e($session->session_number); ?>

                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-lime-50 text-emerald-700 border border-lime-200">نشطة</span>
                    </h2>
                    <p class="text-xs text-gray-500"><?php echo e($patient->name); ?> ·
                        <?php echo e($session->session_date->format('d M Y')); ?></p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="<?php echo e(route('nutrition.sessions.index', $patient)); ?>"
                    class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50">
                    ← سجل الزيارات
                </a>
                <button onclick="window.print()"
                    class="btn btn-primary text-xs font-bold flex items-center gap-1.5 shadow-sm">
                    🖨️ طباعة النظام الغذائي
                </button>
                <?php if($patient->phone): ?>
                    <button onclick="shareNutritionPlan()" id="share-whatsapp-btn"
                        class="btn bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer transition-colors">
                        📲 إرسال بالواتساب
                    </button>
                <?php endif; ?>
                <form action="<?php echo e(route('nutrition.sessions.destroy', [$patient, $session])); ?>" method="POST"
                    class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="button"
                        onclick="openDeleteModal(this.closest('form'), 'حذف تقرير التغذية', 'هل أنت متأكد من حذف هذا التقرير الغذائي نهائياً؟ سيتم مسح قياسات المريض والدايت الخاص بهذه الجلسة.')"
                        class="btn btn-danger btn-sm py-2.5 px-4 font-bold text-xs rounded-lg cursor-pointer shadow-xs">
                        حذف
                    </button>
                </form>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <style>
        @media print {

            /* Hide sidebar, layout header, actions buttons */
            header,
            nav,
            aside,
            .no-print,
            button,
            form,
            a,
            .btn {
                display: none !important;
            }

            body,
            main,
            .py-12,
            .max-w-7xl,
            .max-w-5xl {
                background: white !important;
                color: black !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }

            .print-full {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }

            .print-header {
                display: flex !important;
                justify-content: space-between;
                align-items: center;
                border-bottom: 2px solid #10b981;
                padding-bottom: 15px;
                margin-bottom: 30px;
            }

            .print-card {
                border: 1px solid #e5e7eb !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                margin-bottom: 20px !important;
            }
        }
    </style>

    <div id="nutrition-report-card"
        class="max-w-5xl mx-auto space-y-6 print-full bg-slate-50/50 p-4 sm:p-6 rounded-3xl border border-gray-100 shadow-sm relative">

        
        <div
            class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col md:flex-row justify-between items-center gap-6 relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.02] pointer-events-none"
                style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;"></div>

            <div class="flex items-center gap-4 text-center md:text-right relative z-10">
                <?php if(auth()->user()->clinic_logo): ?>
                    <img src="<?php echo e(asset(auth()->user()->clinic_logo)); ?>"
                        class="w-16 h-16 rounded-2xl object-cover shadow-sm border border-gray-100" alt="Logo">
                <?php else: ?>
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-lime-500 to-emerald-600 text-white rounded-2xl flex items-center justify-center text-3xl shadow-md">
                        🥗
                    </div>
                <?php endif; ?>
                <div>
                    <h1 class="text-xl font-black text-gray-900">
                        <?php echo e(auth()->user()->clinic_name ?: 'عيادة التغذية العلاجية'); ?></h1>
                    <p class="text-xs text-emerald-600 font-bold mt-1">دكتور / <?php echo e(auth()->user()->name); ?></p>
                    <p class="text-[10px] text-gray-450 mt-0.5">
                        <?php echo e(auth()->user()->specialty ?: 'تغذية علاجية وتنسيق القوام'); ?></p>
                </div>
            </div>

            <div
                class="text-center md:text-left border-t md:border-t-0 md:border-r border-gray-100 pt-4 md:pt-0 md:pr-6 relative z-10 flex flex-col items-center md:items-end">
                <span
                    class="text-[10px] font-black bg-lime-50 text-emerald-700 border border-lime-200 px-3 py-1 rounded-full mb-2">تقرير
                    متابعة التغذية</span>
                <h2 class="text-sm font-bold text-gray-800">المريض: <span
                        class="text-emerald-700"><?php echo e($patient->name); ?></span></h2>
                <p class="text-xs text-gray-550 font-medium mt-1">تاريخ الزيارة:
                    <?php echo e($session->session_date->format('Y-m-d')); ?></p>
                <p class="text-[11px] text-gray-450 mt-0.5">رقم الزيارة: #<?php echo e($session->session_number); ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">

                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden relative print-card">
                    <div class="absolute inset-0 opacity-2 pointer-events-none"
                        style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;">
                    </div>

                    <div
                        class="bg-gradient-to-r from-lime-600 to-emerald-700 px-6 py-5 flex items-center justify-between text-white relative z-10">
                        <h3 class="font-bold flex items-center gap-2 text-sm">
                            <span class="p-1 bg-white/20 rounded-lg">🍽️</span>
                            النظام الغذائي اليومي الموصى به
                        </h3>
                        <span
                            class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10">البروتوكول
                            الغذائي</span>
                    </div>

                    <div class="p-6 space-y-5 relative z-10">
                        <?php
                            $meals = [
                                ['label' => 'وجبة الإفطار', 'content' => $session->meal_breakfast, 'icon' => '🍳', 'color' => 'from-amber-500 to-orange-600'],
                                ['label' => 'وجبة خفيفة أولى (Snack 1)', 'content' => $session->meal_snack1, 'icon' => '🍎', 'color' => 'from-rose-500 to-red-600'],
                                ['label' => 'وجبة الغداء', 'content' => $session->meal_lunch, 'icon' => '🍲', 'color' => 'from-emerald-500 to-teal-600'],
                                ['label' => 'وجبة خفيفة ثانية (Snack 2)', 'content' => $session->meal_snack2, 'icon' => '🥛', 'color' => 'from-sky-500 to-blue-600'],
                                ['label' => 'وجبة العشاء', 'content' => $session->meal_dinner, 'icon' => '🥣', 'color' => 'from-purple-500 to-indigo-600'],
                            ];
                        ?>

                        <div class="space-y-4">
                            <?php $__currentLoopData = $meals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($meal['content']): ?>
                                    <div class="border border-gray-100 rounded-2xl p-4 bg-gray-50/30">
                                        <h4 class="font-bold text-gray-900 text-xs flex items-center gap-2 mb-2">
                                            <span
                                                class="w-6 h-6 rounded-lg bg-gradient-to-br <?php echo e($meal['color']); ?> text-white flex items-center justify-center text-xs shadow-xs"><?php echo e($meal['icon']); ?></span>
                                            <?php echo e($meal['label']); ?>

                                        </h4>
                                        <p class="text-sm text-gray-750 whitespace-pre-line leading-relaxed pl-8">
                                            <?php echo e($meal['content']); ?></p>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <?php if($session->diet_notes): ?>
                            <div class="border-t border-gray-100 pt-4 mt-2">
                                <span class="block text-xs font-bold text-gray-450 uppercase tracking-wider mb-2">تعليمات
                                    وإرشادات إضافية</span>
                                <div
                                    class="bg-lime-50/40 rounded-2xl p-4 border border-lime-100/60 text-sm text-gray-800 whitespace-pre-line leading-relaxed">
                                    <?php echo e($session->diet_notes); ?>

                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <?php if($session->progress_notes || $session->goals): ?>
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-4 print-card">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php if($session->progress_notes): ?>
                                <div>
                                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">التقدم
                                        والالتزام بالبرنامج</span>
                                    <div
                                        class="bg-gray-50 rounded-2xl p-4 border border-gray-150 text-sm text-gray-800 min-h-[5rem] whitespace-pre-line leading-relaxed">
                                        <?php echo e($session->progress_notes); ?>

                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if($session->goals): ?>
                                <div>
                                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">الهدف
                                        للزيارة القادمة</span>
                                    <div
                                        class="bg-gray-50 rounded-2xl p-4 border border-gray-150 text-sm text-gray-800 min-h-[5rem] whitespace-pre-line leading-relaxed">
                                        <?php echo e($session->goals); ?>

                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="lg:col-span-1 space-y-6">

                
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden print-card">
                    <div
                        class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-5 flex items-center justify-between text-white">
                        <h3 class="font-bold flex items-center gap-2 text-sm">
                            <span class="p-1 bg-white/20 rounded-lg">📊</span>
                            القياسات الحيوية والجسدية
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                                <span class="block text-[9px] font-bold text-gray-400">الوزن</span>
                                <span
                                    class="text-base font-black text-gray-800"><?php echo e($session->weight ? $session->weight . ' كجم' : '—'); ?></span>
                            </div>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                                <span class="block text-[9px] font-bold text-gray-400">الطول</span>
                                <span
                                    class="text-base font-black text-gray-800"><?php echo e($session->height ? $session->height . ' سم' : '—'); ?></span>
                            </div>
                        </div>

                        <?php if($session->bmi): ?>
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                                <span class="block text-[9px] font-bold text-gray-400">مؤشر كتلة الجسم (BMI)</span>
                                <span
                                    class="text-lg font-black block <?php echo e($session->bmi_color); ?>"><?php echo e(number_format($session->bmi, 1)); ?></span>
                                <span
                                    class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-white border border-gray-100 mt-1 inline-block <?php echo e($session->bmi_color); ?>">
                                    <?php echo e($session->bmi_status); ?>

                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-2 pt-2 border-t border-gray-50 text-xs">
                            <?php if($session->body_fat_percentage): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">نسبة الدهون في الجسم:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->body_fat_percentage); ?> %</span>
                                </div>
                            <?php endif; ?>
                            <?php if($session->muscle_mass): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">الكتلة العضلية:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->muscle_mass); ?> كجم</span>
                                </div>
                            <?php endif; ?>
                            <?php if($session->water_percentage): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">نسبة الماء في الجسم:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->water_percentage); ?> %</span>
                                </div>
                            <?php endif; ?>
                            <?php if($session->visceral_fat): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">مستوى الدهون الحشوية:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->visceral_fat); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if($session->waist_circumference): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">محيط الخصر:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->waist_circumference); ?> سم</span>
                                </div>
                            <?php endif; ?>
                            <?php if($session->hip_circumference): ?>
                                <div class="flex justify-between items-center py-1">
                                    <span class="text-gray-400 font-medium">محيط الورك:</span>
                                    <span class="font-black text-gray-850"><?php echo e($session->hip_circumference); ?> سم</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <?php if($session->calories || $session->carbs_grams || $session->protein_grams || $session->fat_grams): ?>
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden print-card">
                        <div
                            class="bg-gradient-to-r from-lime-600 to-emerald-600 px-6 py-5 flex items-center justify-between text-white">
                            <h3 class="font-bold flex items-center gap-2 text-sm">
                                <span class="p-1 bg-white/20 rounded-lg">🔥</span>
                                السعرات والماكروز اليومية
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <?php if($session->calories): ?>
                                <div class="text-center bg-slate-50 border border-slate-100 rounded-xl p-3">
                                    <span class="block text-[9px] font-bold text-gray-400">السعرات الحرارية المستهدفة</span>
                                    <span class="text-xl font-black text-emerald-700"><?php echo e($session->calories); ?> kcal</span>
                                </div>
                            <?php endif; ?>

                            <div class="space-y-3 pt-2 text-xs">
                                <?php if($session->carbs_grams): ?>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-gray-400 font-medium">الكربوهيدرات:</span>
                                            <span class="font-bold text-gray-800"><?php echo e($session->carbs_grams); ?> جرام</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-amber-400" style="width: 45%"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if($session->protein_grams): ?>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-gray-400 font-medium">البروتين:</span>
                                            <span class="font-bold text-gray-800"><?php echo e($session->protein_grams); ?> جرام</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-rose-500" style="width: 35%"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if($session->fat_grams): ?>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-gray-400 font-medium">الدهون الصحّية:</span>
                                            <span class="font-bold text-gray-800"><?php echo e($session->fat_grams); ?> جرام</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-sky-550 bg-sky-500" style="width: 20%"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Include local html2canvas-pro library (supports Tailwind v4 oklch colors and works offline) -->
    <script src="<?php echo e(asset('html2canvas-pro.js')); ?>"></script>

    <?php
        $phone = preg_replace('/[^0-9]/', '', $patient->phone);
        if (strlen($phone) === 11 && str_starts_with($phone, '0')) {
            $phone = '2' . $phone;
        }

        $shareText = "🏥 *تقرير زيارة التغذية العلاجية*\n";
        $shareText .= "=============================\n\n";
        $shareText .= "👤 *المريض:* " . $patient->name . "\n";
        $shareText .= "📅 *تاريخ الزيارة:* " . $session->session_date->format('Y-m-d') . "\n";
        $shareText .= "📋 *رقم الزيارة:* " . $session->session_number . "\n\n";

        if ($session->weight) {
            $shareText .= "⚖️ *الوزن:* " . $session->weight . " كجم\n";
        }
        if ($session->bmi) {
            $shareText .= "📊 *مؤشر كتلة الجسم (BMI):* " . number_format($session->bmi, 1) . " (" . $session->bmi_status . ")\n";
        }
        if ($session->calories) {
            $shareText .= "🔥 *السعرات المستهدفة:* " . $session->calories . " سعرة\n";
        }

        $shareText .= "\n📥 *تم إرسال صورة النظام الغذائي المرفقة.*";
        $encodedText = rawurlencode($shareText);
    ?>

    <script>
        async function shareNutritionPlan() {
            const shareBtn = document.getElementById('share-whatsapp-btn');
            if (!shareBtn) return;

            const originalHtml = shareBtn.innerHTML;
            shareBtn.disabled = true;
            shareBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin inline-block ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري التحضير...
            `;

            const card = document.getElementById('nutrition-report-card');

            try {
                // Render card to canvas with onclone to fix CSS compatibility
                const canvas = await html2canvas(card, {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#f8fafc',
                    logging: false,
                    allowTaint: true,
                    onclone: function (clonedDoc) {
                        const clonedWindow = clonedDoc.defaultView || window;

                        // Helper: convert any color string to hex via canvas 2D context
                        const ctx = document.createElement('canvas').getContext('2d');
                        function toHex(color) {
                            try {
                                ctx.fillStyle = '#000';  // reset
                                ctx.fillStyle = color;
                                return ctx.fillStyle;     // returns #rrggbb
                            } catch (e) {
                                return null;
                            }
                        }

                        // Remove decorative radial-gradient overlays that crash html2canvas
                        clonedDoc.querySelectorAll('[style*="radial-gradient"]').forEach(el => {
                            el.style.backgroundImage = 'none';
                        });

                        // Also remove very low opacity decorative elements entirely
                        clonedDoc.querySelectorAll('.pointer-events-none').forEach(el => {
                            try {
                                const computed = clonedWindow.getComputedStyle(el);
                                if (parseFloat(computed.opacity) < 0.05) {
                                    el.remove();
                                }
                            } catch (e) { /* ignore */ }
                        });

                        // Convert oklch computed colors to hex on all elements
                        const colorProps = ['color', 'backgroundColor', 'borderColor', 'borderTopColor', 'borderRightColor', 'borderBottomColor', 'borderLeftColor'];
                        clonedDoc.querySelectorAll('*').forEach(el => {
                            try {
                                const computed = clonedWindow.getComputedStyle(el);
                                colorProps.forEach(prop => {
                                    const val = computed[prop];
                                    if (val && val.includes('oklch')) {
                                        const hex = toHex(val);
                                        if (hex) {
                                            el.style[prop] = hex;
                                        }
                                    }
                                });
                            } catch (e) { /* ignore elements that can't be computed */ }
                        });
                    }
                });

                // Bypass navigator.share to directly send to WhatsApp contact (even if unsaved)
                await triggerWhatsAppFallback(canvas);
            } catch (error) {
                console.error("Error generating image for share:", error);
                // Fallback: open WhatsApp with text only if image fails
                if (confirm("حدث خطأ أثناء إعداد الصورة. هل تريد إرسال النص فقط عبر الواتساب؟")) {
                    const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedText); ?>";
                    window.open(waUrl, '_blank');
                }
            } finally {
                shareBtn.disabled = false;
                shareBtn.innerHTML = originalHtml;
            }
        }

        async function triggerWhatsAppFallback(canvas) {
            // 1. Try to copy the image to clipboard for easy pasting (Ctrl+V)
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

            // 2. Download the image automatically
            const link = document.createElement('a');
            const patientName = "<?php echo e($patient->name); ?>".replace(/\s+/g, '_');
            const dateStr = "<?php echo e($session->session_date->format('Y-m-d')); ?>";
            link.download = `تقرير_تغذية_${patientName}_${dateStr}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();

            // 3. Open WhatsApp Web/App with the patient's number and prefilled text
            if (copiedToClipboard) {
                alert("تم تحميل صورة التقرير ونسخها إلى الحافظة بنجاح! سيتم فتح محادثة الواتساب للمريض مباشرة. يمكنك لصق الصورة مباشرة (Ctrl+V) أو إرفاق الملف المحمل.");
            } else {
                alert("تم تحميل صورة التقرير بنجاح على جهازك! سيتم فتح محادثة الواتساب للمريض مباشرة، يرجى إرفاق الصورة المحملة.");
            }

            const waUrl = "https://wa.me/<?php echo e($phone); ?>?text=<?php echo e($encodedText); ?>";
            window.open(waUrl, '_blank');
        }

        function showToast(type, message) {
            const container = document.getElementById('doctor-toast-container');
            if (!container) {
                alert(message);
                return;
            }

            const toast = document.createElement('div');
            toast.className = `bg-white border border-gray-150 shadow-xl rounded-2xl p-4 flex gap-3 text-right pointer-events-auto transition-all duration-300 transform translate-y-2 opacity-0 hover:shadow-2xl`;
            toast.style.direction = 'rtl';

            const icon = type === 'success' ? '✅' : '❌';
            const iconBg = type === 'success' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-650 text-red-600';
            const title = type === 'success' ? 'نجاح العملية' : 'تنبيه خطأ';

            toast.innerHTML = `
                <div class="w-10 h-10 rounded-xl ${iconBg} flex items-center justify-center shrink-0 text-lg">${icon}</div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-gray-900">${title}</h4>
                    <p class="text-[11px] text-gray-650 mt-1">${message}</p>
                </div>
                <button type="button" onclick="this.closest('.transition-all').remove()" class="text-gray-400 hover:text-gray-650 self-start shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            `;

            container.appendChild(toast);

            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 50);

            // Auto-dismiss after 6 seconds
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 6000);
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/nutrition/sessions/show.blade.php ENDPATH**/ ?>