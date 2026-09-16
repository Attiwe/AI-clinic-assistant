<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>روشتة علاجية رقمية - <?php echo e($appointment->patient?->name ?? 'مريض غير معروف'); ?></title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        cairo: ['Cairo', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }

        /* Print media styles */
        @media print {
            body {
                background-color: #ffffff;
                color: #000000;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .print-box {
                border: 4px solid #2563eb !important;
                border-radius: 1.5rem !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 2.5rem !important;
            }

            .rx-glow {
                text-shadow: none !important;
            }
        }
    </style>
</head>

<body class="font-cairo text-slate-800 min-h-screen flex flex-col justify-between py-6 px-4 md:py-12">

    <!-- Main Container -->
    <div id="prescription-card"
        class="max-w-3xl w-full mx-auto bg-white rounded-3xl shadow-xl border-4 border-blue-600 overflow-hidden relative print-box flex-1 flex flex-col justify-between">

        <!-- Background Decorative Watermark (Rx) -->
        <div
            class="absolute inset-0 flex items-center justify-center pointer-events-none select-none opacity-[0.03] overflow-hidden">
            <span class="text-[320px] font-black tracking-tighter text-blue-600 rx-glow">R𝘹</span>
        </div>

        <div class="relative z-10 p-6 md:p-10 space-y-8 flex-1">

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-6 border-b-2 border-slate-100 pb-6">
                <div class="flex items-center gap-4 text-center sm:text-right">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl flex items-center justify-center text-3xl shadow-md shadow-blue-500/20">
                        🏥
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-black text-slate-900">عيادة الطبية </h1>
                        <p class="text-xs text-slate-500 font-bold mt-0.5">صحتكم ورعايتكم هي أولويتنا القصوى</p>
                    </div>
                </div>
                <div class="text-center sm:text-left">
                    <h2 class="text-lg font-extrabold text-blue-900">دكتور / <?php echo e($appointment->doctor->name); ?></h2>
                    <p class="text-xs text-slate-500 font-semibold mt-0.5">
                        تخصص / <?php echo e($appointment->doctor->specialtyType()?->label() ?? $appointment->doctor->specialty); ?>

                    </p>
                    <p class="text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2 border border-blue-100 font-bold font-mono"
                        dir="ltr">Reg ID: #DOC-<?php echo e($appointment->doctor->id); ?></p>
                </div>
            </div>

            <!-- Patient Information Card -->
            <div
                class="bg-gradient-to-br from-blue-50/50 to-indigo-50/30 border border-blue-100 rounded-2xl p-5 md:p-6 shadow-sm">
                <h3 class="text-xs font-black text-blue-800 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                    <span>👤</span> معلومات المريض الطبية:
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">اسم المريض:</span>
                        <span class="text-slate-900 font-bold"><?php echo e($appointment->patient?->name ?? 'مريض غير معروف'); ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">تاريخ الزيارة:</span>
                        <span class="text-slate-900 font-mono"
                            dir="ltr"><?php echo e($appointment->appointment_date->format('Y-m-d')); ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">العمر:</span>
                        <span class="text-slate-900"><?php echo e($appointment->patient?->age ?? '-'); ?> سنة</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400">الجنس:</span>
                        <span
                            class="text-slate-900"><?php echo e(($appointment->patient?->gender === 'male') ? 'ذكر' : ($appointment->patient?->gender === 'female' ? 'أنثى' : '-')); ?></span>
                    </div>
                </div>
            </div>

            <!-- Diagnosis Section (If Completed) -->
            <?php if($appointment->diagnosis): ?>
                <div class="bg-emerald-50/40 border border-emerald-100 rounded-2xl p-5 md:p-6 shadow-sm">
                    <h3 class="text-xs font-black text-emerald-800 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                        <span>📋</span> التشخيص الطبي المعتمد:
                    </h3>
                    <p class="text-slate-900 text-sm font-bold leading-relaxed"><?php echo e($appointment->diagnosis); ?></p>
                </div>
            <?php endif; ?>

            <!-- E-Prescription & Medications List -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                    <span class="text-3xl font-black text-blue-600 select-none">←</span>
                    <span class="text-sm font-black text-slate-900">الروشتة الدوائية الموصوفة:</span>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <?php $__empty_1 = true; $__currentLoopData = $appointment->prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div
                            class="flex justify-between items-center p-4 bg-slate-50/50 hover:bg-slate-50 border border-slate-200/80 rounded-2xl transition-colors shadow-sm">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center text-xl font-bold font-mono">
                                    <?php echo e($index + 1); ?>

                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900 text-base font-sans tracking-tight">
                                        <?php echo e($prescription->medication_name); ?>

                                    </div>
                                    <div class="text-xs text-slate-500 font-bold mt-1 flex items-center gap-1.5">
                                        <span>🥄 الجرعة:</span>
                                        <span
                                            class="text-slate-700 bg-white border border-slate-100 px-2 py-0.5 rounded-md"><?php echo e($prescription->dosage); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-emerald-50 text-emerald-800 border border-emerald-100/80 px-4 py-2 rounded-xl text-xs font-black shadow-sm">
                               ← <?php echo e($prescription->frequency); ?> مرات
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p
                            class="text-sm text-slate-400 italic text-center py-6 bg-slate-50/30 rounded-2xl border border-dashed border-slate-200">
                            لم يتم تسجيل أدوية في هذه الروشتة.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Doctor Notes & Instructions -->
            <?php if($appointment->doctor_notes): ?>
                <div class="bg-amber-50/30 border border-amber-100 rounded-2xl p-5 md:p-6 shadow-sm">
                    <h3 class="text-xs font-black text-amber-800 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                        <span>📝</span> تعليمات وإرشادات الطبيب للمريض:
                    </h3>
                    <p class="text-slate-800 text-xs md:text-sm font-semibold leading-relaxed whitespace-pre-line">
                        <?php echo e($appointment->doctor_notes); ?>

                    </p>
                </div>
            <?php endif; ?>

        </div>

        <!-- Footer / Signature & Print Metadata Section -->
        <div class="p-6 md:p-10 bg-slate-50 border-t border-slate-100 relative">
            <div class="flex flex-col sm:flex-row justify-between items-end gap-6">
                <div class="text-slate-400 text-[10px] font-bold text-center sm:text-right space-y-1">
                    <p>🏥 عيادة الرعاية الطبية الذكية — القاهرة، مصر</p>
                    <p>📞 هاتف التواصل والدعم: <?php echo e($appointment->doctor->doctor_phone ?? '01012345678'); ?></p>
                    <p>🕒 تم الإنشاء تلقائياً عبر نظام المساعد الطبي الذكي بتاريخ <?php echo e(now()->format('Y-m-d H:i')); ?></p>
                </div>
                <div class="flex flex-col items-center sm:items-end w-full sm:w-auto">
                    <!-- AI Digital Signature Integration -->
                    <?php $prescription = $appointment->prescriptions->first(); ?>
                    <?php if($prescription): ?>
                        <div class="no-print mb-4">
                            <?php if (isset($component)) { $__componentOriginal45a9988de91e78e5751e72dbd4ca0ba4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45a9988de91e78e5751e72dbd4ca0ba4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.digital-signature-stamp','data' => ['prescription' => $prescription]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('digital-signature-stamp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['prescription' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($prescription)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45a9988de91e78e5751e72dbd4ca0ba4)): ?>
<?php $attributes = $__attributesOriginal45a9988de91e78e5751e72dbd4ca0ba4; ?>
<?php unset($__attributesOriginal45a9988de91e78e5751e72dbd4ca0ba4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45a9988de91e78e5751e72dbd4ca0ba4)): ?>
<?php $component = $__componentOriginal45a9988de91e78e5751e72dbd4ca0ba4; ?>
<?php unset($__componentOriginal45a9988de91e78e5751e72dbd4ca0ba4); ?>
<?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="w-48 text-center border-t border-dashed border-slate-300 pt-3">
                        <div class="h-10 text-xs text-slate-300 italic flex items-center justify-center">
                            <?php if($prescription && isset($prescription->extra_data['digital_signature'])): ?>
                                <span class="text-green-600 font-bold">✅ موثق رقمياً</span>
                            <?php else: ?>
                                توقيع معتمد إلكترونياً
                            <?php endif; ?>
                        </div>
                        <p class="text-xs font-black text-slate-700">توقيع دكتور / <?php echo e($appointment->doctor->name); ?></p>
                    </div>
                </div>
            </div>
        </div>

    </div>



    <!-- Include local html2canvas-pro library (supports Tailwind v4 oklch colors and works offline) -->
    <script src="<?php echo e(asset('html2canvas-pro.js')); ?>"></script>

    <!-- Page Scripts -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('print') === '1') {
                setTimeout(() => {
                    window.print();
                }, 500);
            }
        });




        function downloadPrescriptionImage() {
            // Show loading state
            const downloadBtn = event.currentTarget || document.activeElement;
            const originalHtml = downloadBtn.innerHTML;
            downloadBtn.disabled = true;
            downloadBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري تحميل الصورة...
            `;

            const card = document.getElementById('prescription-card');

            // Execute html2canvas capture
            html2canvas(card, {
                scale: 3, // Ultra-high resolution quality
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false,
                allowTaint: true
            }).then(canvas => {
                const link = document.createElement('a');
                const patientName = "<?php echo e($appointment->patient?->name ?? 'مريض'); ?>".replace(/\s+/g, '_');
                const dateStr = "<?php echo e($appointment->appointment_date->format('Y-m-d')); ?>";
                link.download = `روشتة_${patientName}_${dateStr}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            }).catch(error => {
                console.error("Error generating image:", error);
                alert("حدث خطأ أثناء تحميل الصورة. يرجى تجربة طباعة الروشتة كـ PDF.");
            }).finally(() => {
                // Restore button state
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = originalHtml;
            });
        }
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/prescriptions/share.blade.php ENDPATH**/ ?>