
<div class="card bg-gradient-to-br from-slate-900 via-slate-850 to-slate-900 text-white shadow-xl rounded-2xl p-6 border border-slate-700/80 mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-700/80 pb-4 mb-6">
        <div>
            <h3 class="font-bold text-lg text-white flex items-center gap-2">
                <span class="p-1.5 bg-amber-500/20 text-amber-400 rounded-lg border border-amber-500/30">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </span>
                رصد عوامل الخطر الصحية (Clinical Decision Support)
            </h3>
            <p class="text-xs text-slate-400 mt-1">أداة مساعدة سريرية لدعم القرار الطبي — تُعرض للدكتور فقط ولا يتم إرسال أي نص تلقائياً.</p>
        </div>

        <form action="<?php echo e(route('health-risk.analyze', $patient)); ?>" method="POST" class="w-full sm:w-auto" onsubmit="const b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerText='⏳ جاري التحليل...'; }">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="btn bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-amber-500/10 transition-all cursor-pointer w-full sm:w-auto">
                ⚡ طلب تحليل AI للمخاطر
            </button>
        </form>
    </div>

    <?php if($latestRiskReport): ?>
        <?php
            $statusEnum = $latestRiskReport->status;
            $rawFindings = (array) ($latestRiskReport->raw_findings ?? []);
            $displayMessage = $latestRiskReport->edited_message_ar ?? $latestRiskReport->formatted_message_ar;
        ?>

        <!-- Latest Report Container -->
        <div class="bg-slate-800/80 rounded-xl border border-slate-700 p-5 space-y-5">

            <!-- Report Status & Meta Info -->
            <div class="flex flex-wrap justify-between items-center gap-3 border-b border-slate-700/60 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-400">حالة التقرير:</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-<?php echo e($statusEnum->color()); ?>-500/20 text-<?php echo e($statusEnum->color()); ?>-400 border border-<?php echo e($statusEnum->color()); ?>-500/30">
                        <span><?php echo e($statusEnum->icon()); ?></span>
                        <span><?php echo e($statusEnum->label()); ?></span>
                    </span>
                    <?php if($latestRiskReport->content_safety_flagged): ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-500/20 text-red-400 border border-red-500/40" title="تحذير: النص يحتوي مصطلحات تقتضي صياغة يدوية أدق">
                            ⚠️ تنبيه صياغة
                        </span>
                    <?php endif; ?>
                </div>

                <div class="text-[11px] text-slate-400 flex items-center gap-3">
                    <span>تاريخ التحليل: <?php echo e($latestRiskReport->created_at->format('Y-m-d H:i')); ?></span>
                    <?php if($latestRiskReport->reviewedBy): ?>
                        <span>راجعها: د. <?php echo e($latestRiskReport->reviewedBy->name); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Content Safety Warning Callout if flagged -->
            <?php if($latestRiskReport->content_safety_flagged): ?>
                <div class="bg-red-950/40 border border-red-500/40 rounded-xl p-3 text-red-300 text-xs flex items-start gap-2.5">
                    <span class="text-base shrink-0">🚨</span>
                    <div>
                        <strong class="font-bold block mb-0.5 text-red-200">ملاحظة حماية المحتوى:</strong>
                        النص المولد بواسطة الذكاء الاصطناعي يحتمل استخدامه لمصطلحات تشخيصية. يرجى مراجعة الصياغة في حقل التعديل أدناه قبل اعتماد الرسالة.
                    </div>
                </div>
            <?php endif; ?>

            <!-- Raw Findings Cards -->
            <?php if(!empty($rawFindings)): ?>
                <div>
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3">نتائج القواعد الطبية (Structured Findings):</h4>
                    <div class="grid grid-cols-1 gap-3">
                        <?php $__currentLoopData = $rawFindings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $severity = \App\Enums\RiskSeverityLevel::tryFrom($finding['severity_level'] ?? 'medium') ?? \App\Enums\RiskSeverityLevel::Medium;
                            ?>
                            <div class="bg-slate-900/90 rounded-lg p-3.5 border border-slate-700/80 space-y-2">
                                <div class="flex justify-between items-start gap-2">
                                    <span class="text-xs font-bold text-amber-300 flex items-center gap-1.5">
                                        <code>[<?php echo e($finding['rule_code'] ?? 'RULE'); ?>]</code>
                                        <span><?php echo e($finding['finding_text_ar'] ?? ''); ?></span>
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border shrink-0 <?php echo e($severity->badgeClasses()); ?>">
                                        <?php echo e($severity->label()); ?>

                                    </span>
                                </div>

                                <?php if(!empty($finding['recommended_action_ar'])): ?>
                                    <p class="text-xs text-slate-300 bg-slate-800/60 p-2 rounded border border-slate-700/50">
                                        <strong class="text-amber-400">💡 الإجراء الاحترازي المقترح:</strong> <?php echo e($finding['recommended_action_ar']); ?>

                                    </p>
                                <?php endif; ?>

                                <?php if(!empty($finding['source_reference'])): ?>
                                    <div class="text-[10px] text-slate-400 font-mono pt-1">
                                        📚 المرجع الطبي: <?php echo e($finding['source_reference']); ?>

                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php else: ?>
                <?php
                    $isNoDataCase = str_contains($displayMessage ?? '', 'لا توجد بيانات طبية كافية');
                ?>
                <?php if($isNoDataCase): ?>
                    <div class="bg-amber-900/30 rounded-lg p-4 text-center border border-amber-500/30 space-y-2">
                        <p class="text-xs font-bold text-amber-300">⚠️ لا توجد بيانات طبية كافية مسجلة لهذا المريض</p>
                        <p class="text-[11px] text-amber-200/70">لم يتم تسجيل أمراض مزمنة أو أدوية حالية أو حساسيات — يُرجى استكمال الملف الطبي أولاً ثم إعادة التحليل.</p>
                    </div>
                <?php else: ?>
                    <div class="bg-slate-900/50 rounded-lg p-4 text-center text-xs text-slate-400 border border-slate-700/50">
                        ✅ لم يتم رصد أي عوامل خطر صحية مسجلة وفق القواعد المعتمدة لهذه الحالة.
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Formatted Message / Editor Section -->
            <div class="space-y-3 pt-2">
                <label class="text-xs font-bold text-slate-300 block">النص النهائي للتقرير (قابل للتعديل قبل الإرسال):</label>
                
                <form action="<?php echo e(route('health-risk.edit', [$patient, $latestRiskReport])); ?>" method="POST" id="editReportForm">
                    <?php echo csrf_field(); ?>
                    <textarea name="edited_message_ar" rows="5"
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-xs text-slate-100 font-sans leading-relaxed focus:border-amber-500 focus:ring-1 focus:ring-amber-500 dir-rtl"
                        placeholder="أدخل النص النهائي هنا..."><?php echo e(old('edited_message_ar', $displayMessage)); ?></textarea>

                    <div class="flex flex-wrap items-center justify-between gap-3 mt-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Approve Button -->
                            <button type="submit" form="approveForm"
                                class="btn bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs py-2 px-3.5 rounded-lg flex items-center gap-1.5 shadow-sm transition-all cursor-pointer">
                                ✅ اعتماد التقرير
                            </button>

                            <!-- Save Edit Button -->
                            <button type="submit"
                                class="btn bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs py-2 px-3.5 rounded-lg flex items-center gap-1.5 shadow-sm transition-all cursor-pointer">
                                ✏️ حفظ التعديلات
                            </button>

                            <!-- Reject Button -->
                            <button type="submit" form="rejectForm"
                                class="btn bg-red-600/80 hover:bg-red-600 text-white font-bold text-xs py-2 px-3.5 rounded-lg flex items-center gap-1.5 shadow-sm transition-all cursor-pointer"
                                onclick="return confirm('هل أنت متأكد من رفض هذا التحليل؟ سيتم حفظه كـ مرفوض.');">
                                ❌ رفض
                            </button>
                        </div>
                    </div>
                </form>

                
                <form action="<?php echo e(route('health-risk.approve', [$patient, $latestRiskReport])); ?>" method="POST" id="approveForm" class="hidden"><?php echo csrf_field(); ?></form>
                <form action="<?php echo e(route('health-risk.reject', [$patient, $latestRiskReport])); ?>" method="POST" id="rejectForm" class="hidden"><?php echo csrf_field(); ?></form>
            </div>

            <!-- Send Option Section (Visible after review approval or edit) -->
            <?php if(in_array($latestRiskReport->status, [\App\Enums\RiskReportStatus::ReviewedApproved, \App\Enums\RiskReportStatus::ReviewedEdited, \App\Enums\RiskReportStatus::Sent])): ?>
                <div class="bg-amber-950/30 border border-amber-500/30 rounded-xl p-4 mt-4 space-y-3">
                    <h5 class="text-xs font-bold text-amber-300 flex items-center gap-2">
                        <span>🚀</span>
                        <span>إرسال التقرير للمريض (يتطلب اختيار القناة):</span>
                    </h5>

                    <form action="<?php echo e(route('health-risk.send', [$patient, $latestRiskReport])); ?>" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <?php echo csrf_field(); ?>
                        <select name="sent_channel" class="bg-slate-900 border border-slate-700 text-xs text-slate-200 rounded-lg p-2.5 focus:border-amber-500">
                            <option value="portal">🌐 البوابة الرقمية للمريض (نص كامل)</option>
                            <option value="whatsapp">💬 واتساب (تنبيه مقتضب فقط)</option>
                            <option value="both" selected>📲 البوابة + واتساب معاُ</option>
                        </select>

                        <button type="submit" class="btn bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs py-2.5 px-4 rounded-lg flex items-center justify-center gap-1.5 shadow-md cursor-pointer whitespace-nowrap">
                            إرسال الآن 📤
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    <?php else: ?>
        <div class="bg-slate-800/40 rounded-xl border border-slate-700/60 p-6 text-center text-slate-400 space-y-2">
            <p class="text-sm font-semibold">لا يوجد تحليل مخاطر صحية مُجرى سابقاً لهذا المريض.</p>
            <p class="text-xs text-slate-500">اضغط على زر «طلب تحليل AI للمخاطر» بالأعلى لمطابقة بيانات المريض مع القواعد السريرية المعتمدة.</p>
        </div>
    <?php endif; ?>

    <!-- Audit History Log -->
    <?php if($patient->riskReports->count() > 1 || ($patient->riskReports->count() === 1 && $latestRiskReport)): ?>
        <div class="mt-6 border-t border-slate-700/80 pt-4">
            <h4 class="text-xs font-bold text-slate-300 mb-3 flex items-center gap-2">
                <span>📜</span>
                <span>سجل التاريخ السريري لجميع التحاليل السابقة (Audit Log):</span>
            </h4>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs text-slate-300">
                    <thead class="bg-slate-800/80 text-slate-400 uppercase text-[10px] border-b border-slate-700">
                        <tr>
                            <th class="p-2">#</th>
                            <th class="p-2">التاريخ</th>
                            <th class="p-2">الحالة</th>
                            <th class="p-2">بواسطة</th>
                            <th class="p-2">المُراجِع</th>
                            <th class="p-2">قناة الإرسال</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <?php $__currentLoopData = $patient->riskReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pastReport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-slate-800/50">
                                <td class="p-2 font-mono">#<?php echo e($pastReport->id); ?></td>
                                <td class="p-2 text-[11px]"><?php echo e($pastReport->created_at->format('Y-m-d H:i')); ?></td>
                                <td class="p-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-<?php echo e($pastReport->status->color()); ?>-500/20 text-<?php echo e($pastReport->status->color()); ?>-400 border border-<?php echo e($pastReport->status->color()); ?>-500/30">
                                        <?php echo e($pastReport->status->label()); ?>

                                    </span>
                                </td>
                                <td class="p-2 text-[11px]"><?php echo e($pastReport->generatedBy->name ?? '-'); ?></td>
                                <td class="p-2 text-[11px]"><?php echo e($pastReport->reviewedBy->name ?? '-'); ?></td>
                                <td class="p-2 text-[11px]"><?php echo e($pastReport->sent_channel?->label() ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/partials/_health-risk-analysis.blade.php ENDPATH**/ ?>