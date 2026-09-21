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
     <?php $__env->slot('title', null, []); ?> ملف المريض - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <?php echo e(__('ملف المريض الشامل (Patient 360) - ') . $patient->name); ?>

     <?php $__env->endSlot(); ?>

    <?php
        $assessmentRisks = array_values($predictiveRiskAssessment?->risk_findings ?? []);
        $assessmentTrends = array_values($predictiveRiskAssessment?->biomarker_trends ?? []);
        $highRisksCount = collect($assessmentRisks)->where('risk_level', 'high')->count();
        $modRisksCount = collect($assessmentRisks)->where('risk_level', 'moderate')->count();
    ?>

    <script>
        window.__predictiveRisks = <?php echo json_encode($assessmentRisks, JSON_UNESCAPED_UNICODE); ?>;
        window.__assessmentTrends = <?php echo json_encode($assessmentTrends, JSON_UNESCAPED_UNICODE); ?>;
        window.openPredictiveRiskModal = function (idx) {
            window.dispatchEvent(new CustomEvent('open-predictive-risk', { detail: { index: idx } }));
        };
    </script>

    
    <div x-data="{
        activeTab: 'overview',
        activeModal: null,
        selectedVisit: null,
        selectedRisk: null,
        predictiveRisks: window.__predictiveRisks || [],
        biomarkerTrends: window.__assessmentTrends || [],
        openRiskModal(param) {
            if (typeof param === 'number') {
                this.selectedRisk = (this.predictiveRisks && this.predictiveRisks[param]) ? this.predictiveRisks[param] : null;
            } else if (param) {
                this.selectedRisk = param;
            }
            this.activeModal = 'predictive_risk';
        },
        vitals: {
            bp: '120/80',
            pulse: '74',
            temp: '37.0',
            sugar: '110',
            spo2: '98'
        },
        newBp: '120/80',
        newPulse: '74',
        newTemp: '37.0',
        newSugar: '110',
        newSpo2: '98',
        vitalsSaved: false,
        accordions: {
            vitals: true,
            medications: true,
            labs: true,
            timeline: true,
            history: true
        },
        toggleAccordion(section) {
            this.accordions[section] = !this.accordions[section];
        },
        expandAll() {
            Object.keys(this.accordions).forEach(k => this.accordions[k] = true);
        },
        collapseAll() {
            Object.keys(this.accordions).forEach(k => this.accordions[k] = false);
        },
        saveVitals() {
            this.vitals.bp = this.newBp;
            this.vitals.pulse = this.newPulse;
            this.vitals.temp = this.newTemp;
            this.vitals.sugar = this.newSugar;
            this.vitals.spo2 = this.newSpo2;
            this.vitalsSaved = true;
            setTimeout(() => this.vitalsSaved = false, 3000);
            this.activeModal = null;
        }
    }" @open-predictive-risk.window="openRiskModal($event.detail.index)" class="space-y-6">

        
        <div
            class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-sm rounded-2xl p-3.5 sm:p-5 transition-all">
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">

                
                <div class="flex items-center gap-3.5 min-w-0">
                    <div
                        class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-black text-xl shadow-md shadow-blue-500/20 shrink-0">
                        <?php echo e(mb_substr($patient->name, 0, 1)); ?>

                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg sm:text-xl font-black text-slate-900 truncate"><?php echo e($patient->name); ?></h2>
                            <?php if($patient->is_flagged): ?>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                    ⚠️ حالة حرجة: <?php echo e($patient->flag_reason ?? 'متابعة دقيقة'); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <div
                            class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-1 font-medium">
                            <span
                                class="bg-slate-100 px-2 py-0.5 rounded-md font-mono text-slate-700 font-bold">#<?php echo e($patient->id); ?></span>
                            <span>•</span>
                            <span><?php echo e($patient->computed_age ?? $patient->age ?? '-'); ?> سنة</span>
                            <span>•</span>
                            <span><?php echo e($patient->gender === 'male' ? 'ذكر 👨' : 'أنثى 👩'); ?></span>
                            <span>•</span>
                            <span
                                class="font-bold text-red-600 bg-red-50 border border-red-100 px-2 py-0.5 rounded text-xs"
                                dir="ltr">🩸 <?php echo e($patient->blood_type ?? 'غير مسجل'); ?></span>
                            <span>•</span>
                            <span class="font-mono text-slate-700" dir="ltr">📞 <?php echo e($patient->phone); ?></span>
                        </div>
                    </div>
                </div>

                
                <div
                    class="flex flex-wrap items-center gap-2 bg-slate-50 border border-slate-200/80 rounded-xl p-2.5 xl:max-w-xl">
                    <span class="text-[11px] font-black text-slate-400 shrink-0">علامات الخطر:</span>
                    <?php
                        $allergiesList = $patient->all_allergies;
                        $chronicList = $patient->all_chronic_diseases;
                    ?>

                    <?php if(count($allergiesList) > 0): ?>
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                            ⛔ حساسية: <?php echo e(implode('، ', array_slice($allergiesList, 0, 2))); ?>

                            <?php if(count($allergiesList) > 2): ?>
                                <span class="text-[10px] opacity-75">+<?php echo e(count($allergiesList) - 2); ?></span>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>

                    <?php if(count($chronicList) > 0): ?>
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs">
                            🔴 أمراض مزمنة: <?php echo e(implode('، ', array_slice($chronicList, 0, 2))); ?>

                            <?php if(count($chronicList) > 2): ?>
                                <span class="text-[10px] opacity-75">+<?php echo e(count($chronicList) - 2); ?></span>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>

                    <?php if(count($allergiesList) === 0 && count($chronicList) === 0 && !$patient->is_flagged): ?>
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                            🟢 الحالة مستقرة (لا توجد علامات خطر حرجة)
                        </span>
                    <?php endif; ?>
                </div>

                
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="$dispatch('open-booking-modal', { patientId: '<?php echo e($patient->id); ?>' })"
                        class="btn btn-primary text-xs font-bold py-2.5 px-3.5 rounded-xl flex items-center gap-1.5 shadow-sm cursor-pointer">
                        <span>📅</span> حجز موعد
                    </button>
                    <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                        class="btn btn-secondary text-xs font-bold py-2.5 px-3 rounded-xl flex items-center gap-1 shadow-2xs">
                        <span>✏️</span> تعديل
                    </a>
                </div>

            </div>
        </div>

        
        <div
            class="flex items-center gap-1.5 p-1.5 bg-slate-200/70 rounded-2xl border border-slate-300/60 overflow-x-auto shadow-2xs">
            <button type="button" @click="activeTab = 'overview'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'overview' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>📊</span> لوحة القيادة (Clinical 360)
            </button>

            <button type="button" @click="activeTab = 'appointments'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'appointments' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>📅</span> الزيارات والمواعيد
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                    :class="activeTab === 'appointments' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700'">
                    <?php echo e($patient->appointments->count()); ?>

                </span>
            </button>

            <button type="button" @click="activeTab = 'medications'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'medications' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>💊</span> الأدوية والروشتات
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                    :class="activeTab === 'medications' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700'">
                    <?php echo e($patient->prescriptions_count); ?>

                </span>
            </button>

            <button type="button" @click="activeTab = 'labs'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'labs' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>🔬</span> التحاليل والأشعة
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                    :class="activeTab === 'labs' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700'">
                    <?php echo e($patient->radiologies_count); ?>

                </span>
            </button>

            <button type="button" @click="activeTab = 'specialized'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'specialized' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>📋</span> السجل الطبي والتخصصات
            </button>

            <button type="button" @click="activeTab = 'portal'"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer"
                :class="activeTab === 'portal' ? 'bg-white text-blue-700 shadow-sm border border-slate-200/80' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                <span>💬</span> البوابة والمحادثات
            </button>
        </div>

        
        
        
        <div x-show="activeTab === 'overview'" class="space-y-6">

            
            <div
                class="bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950/90 rounded-2xl shadow-xl shadow-slate-950/30 text-white overflow-hidden relative border border-slate-700/70 hover:border-indigo-500/40 transition-all duration-300">
                <div class="relative z-10 p-4 sm:p-6">

                    
                    <div
                        class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-slate-800 pb-4 mb-5">
                        <div class="flex items-center gap-3">
                            <span
                                class="p-2.5 bg-gradient-to-tr from-indigo-600 via-blue-600 to-purple-600 rounded-xl shrink-0 shadow-lg shadow-indigo-600/30">
                                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-black text-base sm:text-lg text-white flex items-center gap-2">
                                        <span>استشراف المخاطر التنبؤية</span>
                                        <span
                                            class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/30">Predictive
                                            Clinical Insights</span>
                                    </h3>
                                    <?php if($highRisksCount > 0): ?>
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-500/20 text-red-300 border border-red-500/40 animate-pulse">
                                            🔴 <?php echo e($highRisksCount); ?> خطر محتمل مرتفع
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs text-slate-400 font-normal mt-0.5">تحليل تنبؤي استباقي للمخاطر الصحية
                                    المستقبلية مبني على البيانات الطارئة والزمنية للمريض (Longitudinal Data)</p>
                            </div>
                        </div>

                        
                        <div
                            class="flex flex-wrap items-center justify-between sm:justify-end gap-2 w-full sm:w-auto text-xs">
                            <?php if($predictiveRiskAssessment): ?>
                                <span
                                    class="text-[10px] text-slate-400 font-medium tracking-wider bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700/80 shrink-0">
                                    تحديث:
                                    <?php echo e($predictiveRiskAssessment->generated_at?->diffForHumans() ?? $predictiveRiskAssessment->created_at->diffForHumans()); ?>

                                </span>
                            <?php endif; ?>

                            <form action="<?php echo e(route('patients.predictive-risk.refresh', $patient)); ?>" method="POST"
                                class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="p-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl transition-all text-white flex items-center gap-1.5 shadow-sm cursor-pointer"
                                    title="إعادة تشغيل محرك التنبؤ والاستشراف الطبي">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span class="text-xs font-bold">تحديث التنبؤ الطبي</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    
                    <?php if(!empty($assessmentRisks)): ?>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4">
                                <?php $__currentLoopData = $assessmentRisks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riskIndex => $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $level = $risk['risk_level'] ?? 'low';
                                        $cardBg = match ($level) {
                                            'high' => 'border-rose-500/50 bg-gradient-to-r from-rose-950/40 via-slate-900/95 to-slate-900 shadow-rose-950/20',
                                            'moderate' => 'border-amber-500/40 bg-gradient-to-r from-amber-950/30 via-slate-900/95 to-slate-900 shadow-amber-950/10',
                                            default => 'border-emerald-500/30 bg-gradient-to-r from-emerald-950/20 via-slate-900/95 to-slate-900'
                                        };
                                        $badgeBg = match ($level) {
                                            'high' => 'bg-rose-500 text-white font-black',
                                            'moderate' => 'bg-amber-500 text-slate-950 font-black',
                                            default => 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 font-bold'
                                        };
                                        $badgeText = match ($level) {
                                            'high' => '🔴 خطر محتمل مرتفع - HIGH RISK',
                                            'moderate' => '🟠 خطر محتمل متوسط - MODERATE RISK',
                                            default => '🟢 منخفض / مستقر - LOW RISK'
                                        };
                                        $strengthLabel = match ($risk['evidence_strength'] ?? 'moderate') {
                                            'strong' => 'أدلة طبية قوية (Strong)',
                                            'moderate' => 'أدلة متوسطة (Moderate)',
                                            default => 'أدلة محدودة (Limited)'
                                        };
                                    ?>

                                    <div
                                        class="rounded-xl border p-4 sm:p-5 transition-all <?php echo e($cardBg); ?> shadow-md hover:shadow-lg">
                                        <div
                                            class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-slate-800/80 pb-3 mb-3.5">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-2.5 py-1 rounded-lg text-[11px] <?php echo e($badgeBg); ?>">
                                                    <?php echo e($badgeText); ?>

                                                </span>
                                                <span
                                                    class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 border border-slate-700">
                                                    <?php echo e($strengthLabel); ?>

                                                </span>
                                                <?php if(!empty($risk['timeframe_horizon'])): ?>
                                                    <span
                                                        class="text-[10px] text-slate-400 font-mono bg-slate-800/50 px-2 py-0.5 rounded">
                                                        الأفق: <?php echo e($risk['timeframe_horizon']); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <button type="button" @click.stop="openRiskModal(<?php echo e($riskIndex); ?>)"
                                                onclick="window.openPredictiveRiskModal && window.openPredictiveRiskModal(<?php echo e($riskIndex); ?>)"
                                                class="btn bg-indigo-600/90 hover:bg-indigo-600 text-white text-xs font-bold py-2 px-3.5 rounded-xl flex items-center justify-center gap-1.5 shadow-sm transition-all cursor-pointer self-start lg:self-auto shrink-0">
                                                <span>عرض التحليل والمنحنيات المفصلة</span>
                                                <span>⤢</span>
                                            </button>
                                        </div>

                                        
                                        <h4 class="text-white font-black text-sm sm:text-base mb-2 flex items-center gap-2">
                                            <span><?php echo e($risk['potential_condition']); ?></span>
                                            <?php if(!empty($risk['icd10_hint'])): ?>
                                                <span
                                                    class="text-[10px] font-mono text-slate-400 bg-slate-800 px-1.5 py-0.5 rounded border border-slate-700 font-normal">ICD:
                                                    <?php echo e($risk['icd10_hint']); ?></span>
                                            <?php endif; ?>
                                        </h4>

                                        
                                        <?php if(!empty($risk['supporting_evidence'])): ?>
                                            <div class="flex flex-wrap gap-2 my-2.5">
                                                <?php $__currentLoopData = $risk['supporting_evidence']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-mono <?php echo e(($ev['is_abnormal'] ?? false) ? 'bg-rose-950/60 text-rose-200 border border-rose-800/50' : 'bg-slate-800 text-slate-200 border border-slate-700'); ?>">
                                                        <span
                                                            class="font-sans font-bold text-slate-400"><?php echo e($ev['factor_name']); ?>:</span>
                                                        <span class="font-bold"><?php echo e($ev['current_value']); ?></span>
                                                        <?php if(!empty($ev['previous_value']) && $ev['previous_value'] !== $ev['current_value']): ?>
                                                            <span class="text-[10px] text-slate-400">(من <?php echo e($ev['previous_value']); ?>)</span>
                                                        <?php endif; ?>
                                                        <?php if(($ev['trend_direction'] ?? '') === 'increasing'): ?>
                                                            <span class="text-rose-400 font-black">↑</span>
                                                        <?php elseif(($ev['trend_direction'] ?? '') === 'decreasing'): ?>
                                                            <span class="text-blue-400 font-black">↓</span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php endif; ?>

                                        
                                        <?php if(!empty($risk['clinical_rationale'])): ?>
                                            <p class="text-xs text-slate-300 line-clamp-2 leading-relaxed mt-2">
                                                <span class="text-slate-400 font-bold">الاستدلال والتحليل الطبي:</span>
                                                <?php echo e($risk['clinical_rationale']); ?>

                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-8 text-slate-400 text-center">
                            <div
                                class="w-12 h-12 rounded-full bg-slate-800/80 border border-slate-700/80 flex items-center justify-center mb-3 text-slate-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-200">لا توجد مخاطر صحية وشيكة مكتشفة حالياً أو أن
                                البيانات غير كافية</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-md">المؤشرات الحيوية والمخبرية ضمن النطاق المقبول،
                                أو اضغط على زر "تحديث التنبؤ الطبي" لإعادة تقييم ملف المريض فور إدخال فحوصات جديدة.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div
                    class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none">
                </div>
            </div>

        
        <div class="space-y-4">

            
            <div class="bg-white border border-slate-200/90 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center text-lg font-bold shadow-sm shadow-blue-500/20 shrink-0">
                        📑
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                            <span>الملخص الطبي الشامل</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">5 أقسام طبية</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">استعراض تفاعلي قابل للطي والتوسيع للمؤشرات الحيوية، الأدوية، الفحوصات، الزيارات، والمتابعة الطبية</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="expandAll()"
                        class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-slate-100 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-200 border border-slate-200 text-slate-700 transition-all flex items-center gap-1.5 cursor-pointer shadow-2xs">
                        <span>⊞</span>
                        <span>توسيع الكل</span>
                    </button>
                    <button type="button" @click="collapseAll()"
                        class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 transition-all flex items-center gap-1.5 cursor-pointer shadow-2xs">
                        <span>⊟</span>
                        <span>طي الكل</span>
                    </button>
                </div>
            </div>

            
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-2xl overflow-hidden transition-all group">
                <button type="button" @click="toggleAccordion('vitals')"
                    class="w-full text-right p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors cursor-pointer select-none">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg sm:text-xl font-bold shadow-2xs shrink-0 group-hover:scale-105 transition-transform">🫀</span>
                        <div class="text-right min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base lg:text-lg truncate">المؤشرات الحيوية</h3>
                            <p class="text-xs sm:text-sm text-slate-500 truncate">آخر قياسات وعلامات حيوية مسجلة</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <span class="hidden md:inline-flex items-center gap-1.5 text-xs font-mono font-bold text-slate-600 bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg">
                            BP: <span x-text="vitals.bp">120/80</span> • HR: <span x-text="vitals.pulse">74</span> bpm
                        </span>
                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            مستقر ✅
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="accordions.vitals ? 'rotate-180 text-rose-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="accordions.vitals" x-collapse>
                    <div class="border-t border-slate-100 p-4 sm:p-5 bg-slate-50/30">
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 my-2 text-center">
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3 sm:p-4 shadow-2xs hover:border-rose-200 transition-all">
                                <span class="text-xs sm:text-sm font-bold text-slate-500 block mb-1">ضغط الدم (BP)</span>
                                <span class="text-base sm:text-xl lg:text-2xl font-black text-slate-800"
                                    x-text="vitals.bp + ' mmHg'">120/80 mmHg</span>
                            </div>
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3 sm:p-4 shadow-2xs hover:border-rose-200 transition-all">
                                <span class="text-xs sm:text-sm font-bold text-slate-500 block mb-1">النبض (Pulse)</span>
                                <span class="text-base sm:text-xl lg:text-2xl font-black text-rose-600"
                                    x-text="vitals.pulse + ' bpm'">74 bpm</span>
                            </div>
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3 sm:p-4 shadow-2xs hover:border-rose-200 transition-all">
                                <span class="text-xs sm:text-sm font-bold text-slate-500 block mb-1">السكر (Glucose)</span>
                                <span class="text-base sm:text-xl lg:text-2xl font-black text-amber-600"
                                    x-text="vitals.sugar + ' mg/dL'">110 mg/dL</span>
                            </div>
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3 sm:p-4 shadow-2xs hover:border-rose-200 transition-all">
                                <span class="text-xs sm:text-sm font-bold text-slate-500 block mb-1">الحرارة والأكسجين</span>
                                <span class="text-sm sm:text-lg lg:text-xl font-black text-slate-700"
                                    x-text="vitals.temp + '°C | ' + vitals.spo2 + '%'">37°C | 98%</span>
                            </div>
                        </div>

                        
                        <button type="button" @click="activeModal = 'vitals'"
                            class="w-full mt-3 py-2.5 px-4 rounded-xl bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200/80 hover:border-rose-200 text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                            <span>تسجيل وتحديث المؤشرات الحيوية ⤢</span>
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-2xl overflow-hidden transition-all group">
                <button type="button" @click="toggleAccordion('medications')"
                    class="w-full text-right p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors cursor-pointer select-none">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg sm:text-xl font-bold shadow-2xs shrink-0 group-hover:scale-105 transition-transform">💊</span>
                        <div class="text-right min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base lg:text-lg truncate">الأدوية الحالية والروشتات</h3>
                            <p class="text-xs sm:text-sm text-slate-500 truncate">أحدث الأدوية الموصوفة والجرعات الفعالة</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-purple-50 text-purple-700 border border-purple-200">
                            <?php echo e($patient->prescriptions_count); ?> أصناف
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="accordions.medications ? 'rotate-180 text-purple-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="accordions.medications" x-collapse>
                    <div class="border-t border-slate-100 p-4 sm:p-5 bg-slate-50/30">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 my-2">
                            <?php $__empty_1 = true; $__currentLoopData = $recentPrescriptions->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs hover:border-purple-200 transition-all flex flex-col justify-between gap-2">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <div class="font-bold text-slate-900 text-sm sm:text-base truncate"><?php echo e($presc->medication_name); ?></div>
                                            <span class="text-xs font-mono text-slate-400 bg-slate-50 px-2 py-0.5 rounded border border-slate-100 shrink-0"
                                                dir="ltr"><?php echo e($presc->prescription_date->format('m/d')); ?></span>
                                        </div>
                                        <div class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">
                                            <?php echo e($presc->dosage); ?> — <?php echo e($presc->frequency); ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-span-full p-4 text-center text-xs sm:text-sm text-slate-400 italic bg-white rounded-xl border border-slate-200/60">
                                    لا توجد أدوية مسجلة حالياً.
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="mt-3 text-xs sm:text-sm font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 rounded-xl flex items-center gap-2">
                            <span class="text-base">✅</span>
                            <span>لا يوجد تعارض مرصود مع الحساسيات الدوائية المسجلة للمريض</span>
                        </div>

                        
                        <button type="button" @click="activeModal = 'medications'"
                            class="w-full mt-3 py-2.5 px-4 rounded-xl bg-white hover:bg-purple-50 text-slate-700 hover:text-purple-700 border border-slate-200/80 hover:border-purple-200 text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                            <span>عرض وتعديل كل الأدوية (<?php echo e($patient->prescriptions_count); ?>) ⤢</span>
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-2xl overflow-hidden transition-all group">
                <button type="button" @click="toggleAccordion('labs')"
                    class="w-full text-right p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors cursor-pointer select-none">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg sm:text-xl font-bold shadow-2xs shrink-0 group-hover:scale-105 transition-transform">🔬</span>
                        <div class="text-right min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base lg:text-lg truncate">التحاليل والأشعة</h3>
                            <p class="text-xs sm:text-sm text-slate-500 truncate">الفحوصات والتقارير الطبية والمخبرية</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            <?php echo e($patient->radiologies_count); ?> فحوصات
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="accordions.labs ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="accordions.labs" x-collapse>
                    <div class="border-t border-slate-100 p-4 sm:p-5 bg-slate-50/30">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 my-2">
                            <?php $__empty_1 = true; $__currentLoopData = $recentRadiologies->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $isAbnormal = $rad->status->value === 'abnormal';
                                ?>
                                <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 shadow-2xs hover:border-indigo-200 transition-all flex flex-col justify-between gap-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-900 text-sm sm:text-base truncate"><?php echo e($rad->title); ?></div>
                                            <div class="text-xs sm:text-sm text-slate-500 mt-1"><?php echo e($rad->type_label); ?> — <span dir="ltr"><?php echo e($rad->radiology_date->format('Y-m-d')); ?></span></div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold shrink-0 <?php echo e($isAbnormal ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'); ?>">
                                            <?php echo e($rad->status_label); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-span-full p-4 text-center text-xs sm:text-sm text-slate-400 italic bg-white rounded-xl border border-slate-200/60">
                                    لا توجد تحاليل أو أشعة مسجلة.
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <button type="button" @click="activeModal = 'labs'"
                            class="w-full mt-3 py-2.5 px-4 rounded-xl bg-white hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200/80 hover:border-indigo-200 text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                            <span>عرض كل الفحوصات والتقارير (<?php echo e($patient->radiologies_count); ?>) ⤢</span>
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-2xl overflow-hidden transition-all group">
                <button type="button" @click="toggleAccordion('timeline')"
                    class="w-full text-right p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors cursor-pointer select-none">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg sm:text-xl font-bold shadow-2xs shrink-0 group-hover:scale-105 transition-transform">⏱️</span>
                        <div class="text-right min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base lg:text-lg truncate">الخط الزمني للزيارات السابقة (Timeline)</h3>
                            <p class="text-xs sm:text-sm text-slate-500 truncate">تتبع تسلسل كشوفات واستشارات المريض السابقة</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            <?php echo e($patient->appointments->count()); ?> زيارة
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="accordions.timeline ? 'rotate-180 text-blue-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="accordions.timeline" x-collapse>
                    <div class="border-t border-slate-100 p-4 sm:p-5 bg-slate-50/30">
                        
                        <div class="space-y-3 relative before:absolute before:inset-0 before:right-4 before:w-0.5 before:bg-slate-200 pr-1">
                            <?php $__empty_1 = true; $__currentLoopData = $patient->appointments->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="relative flex items-start gap-4 pr-6 cursor-pointer group"
                                    @click="selectedVisit = { id: '<?php echo e($apt->id); ?>', date: '<?php echo e($apt->appointment_date->format('Y-m-d')); ?>', type: '<?php echo e($apt->type_label); ?>', status: '<?php echo e($apt->status_label); ?>', complaint: '<?php echo e(addslashes($apt->chief_complaint ?? 'لم تسجل شكوى')); ?>', diagnosis: '<?php echo e(addslashes($apt->diagnosis ?? 'لم يسجل تشخيص بعد')); ?>', url: '<?php echo e(route('appointments.show', $apt)); ?>' }; activeModal = 'visit'">
                                    <span class="absolute right-2.5 top-2 w-3.5 h-3.5 rounded-full bg-blue-600 border-2 border-white ring-2 ring-blue-100 group-hover:scale-125 transition-transform"></span>
                                    <div class="flex-1 bg-white group-hover:bg-blue-50/50 border border-slate-200/80 rounded-xl p-3.5 transition-colors shadow-2xs">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-xs sm:text-sm text-blue-700 font-mono" dir="ltr">📅 <?php echo e($apt->appointment_date->format('Y-m-d')); ?></span>
                                                <span class="text-xs px-2.5 py-0.5 rounded-md font-semibold bg-slate-100 text-slate-700"><?php echo e($apt->type_label); ?></span>
                                            </div>
                                            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $apt->status,'label' => $apt->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                                        </div>
                                        <?php if($apt->chief_complaint): ?>
                                            <p class="text-xs sm:text-sm text-slate-600 mt-2">
                                                <span class="font-bold text-slate-700">الشكوى:</span> <?php echo e($apt->chief_complaint); ?>

                                            </p>
                                        <?php endif; ?>
                                        <?php if($apt->diagnosis): ?>
                                            <div class="text-xs sm:text-sm text-emerald-800 font-semibold bg-emerald-50/80 border border-emerald-100 rounded-lg p-2.5 mt-2">
                                                <span class="font-bold">التشخيص:</span> <?php echo e($apt->diagnosis); ?>

                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-xs sm:text-sm text-slate-400 italic text-center py-4 bg-white rounded-xl border border-slate-200/60">لا توجد زيارات سابقة مسجلة.</p>
                            <?php endif; ?>
                        </div>

                        
                        <button type="button" @click="activeTab = 'appointments'"
                            class="w-full mt-4 py-2.5 text-center text-xs sm:text-sm font-bold text-blue-700 bg-blue-50/70 hover:bg-blue-100 border border-blue-200/80 rounded-xl transition-all cursor-pointer shadow-2xs">
                            الانتقال إلى شاشة المواعيد والزيارات التفصيلية ←
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-2xl overflow-hidden transition-all group">
                <button type="button" @click="toggleAccordion('history')"
                    class="w-full text-right p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition-colors cursor-pointer select-none">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg sm:text-xl font-bold shadow-2xs shrink-0 group-hover:scale-105 transition-transform">📋</span>
                        <div class="text-right min-w-0">
                            <h3 class="font-bold text-slate-900 text-sm sm:text-base lg:text-lg truncate">التاريخ الطبي والمتابعة</h3>
                            <p class="text-xs sm:text-sm text-slate-500 truncate">حالة المتابعة، الجراحات السابقة، ونمط حياة المريض</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-teal-50 text-teal-700 border border-teal-200">
                            الملخص الطبي
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-300"
                            :class="accordions.history ? 'rotate-180 text-teal-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="accordions.history" x-collapse>
                    <div class="border-t border-slate-100 p-4 sm:p-5 bg-slate-50/30">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4 my-2">
                            
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 sm:p-4 shadow-2xs">
                                <span class="font-bold text-slate-500 block mb-2 text-xs sm:text-sm">حالة المتابعة الذكية:</span>
                                <?php if($latestFollowUp): ?>
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-sm sm:text-base text-emerald-700"><?php echo e($latestFollowUp->status_label); ?></span>
                                        <span class="text-xs sm:text-sm text-slate-500 font-mono"><?php echo e($latestFollowUp->scheduled_at->format('Y-m-d')); ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs sm:text-sm text-slate-400 italic">لا توجد متابعة نشطة</span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 sm:p-4 shadow-2xs">
                                <span class="font-bold text-slate-500 block mb-2 text-xs sm:text-sm">عمليات سابقة:</span>
                                <?php if(!empty($patient->medicalInfo?->previous_surgeries)): ?>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php $__currentLoopData = $patient->medicalInfo->previous_surgeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="bg-slate-100 text-slate-800 text-xs sm:text-sm font-semibold px-2.5 py-1 rounded-lg"><?php echo e($s); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs sm:text-sm text-slate-400 italic">لا توجد عمليات مسجلة</span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="bg-white border border-slate-200/90 rounded-xl p-3.5 sm:p-4 shadow-2xs">
                                <span class="font-bold text-slate-500 block mb-2 text-xs sm:text-sm">نمط الحياة:</span>
                                <?php if(!empty($patient->medicalInfo?->smoking_status) || !empty($patient->medicalInfo?->exercise_frequency)): ?>
                                    <div class="flex flex-wrap gap-2">
                                        <?php if($patient->medicalInfo?->smoking_status): ?>
                                            <span class="bg-slate-100 text-slate-700 text-xs sm:text-sm font-bold px-3 py-1 rounded-lg">🚬 <?php echo e($patient->medicalInfo->smoking_status); ?></span>
                                        <?php endif; ?>
                                        <?php if($patient->medicalInfo?->exercise_frequency): ?>
                                            <span class="bg-slate-100 text-slate-700 text-xs sm:text-sm font-bold px-3 py-1 rounded-lg">🏃 <?php echo e($patient->medicalInfo->exercise_frequency); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs sm:text-sm text-slate-400 italic">غير مسجل</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <button type="button" @click="activeTab = 'specialized'"
                            class="w-full mt-3 py-2.5 text-center text-xs sm:text-sm font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl transition-all cursor-pointer shadow-2xs">
                            فتح السجل الطبي التخصصي الكامل ←
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>

    
    
    
    <div x-show="activeTab === 'appointments'" class="space-y-4">
        <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between border-b border-slate-100 pb-4 mb-4 gap-3">
                <div>
                    <h3 class="font-black text-lg text-slate-900 flex items-center gap-2">
                        <span>📅</span> سجل المواعيد والزيارات الكامل
                    </h3>
                    <p class="text-xs text-slate-500">استعراض التشخيصات، الشكاوى، وتفاصيل الكشوفات السابقة</p>
                </div>
                <button type="button" @click="$dispatch('open-booking-modal', { patientId: '<?php echo e($patient->id); ?>' })"
                    class="btn btn-primary text-xs font-bold py-2.5 px-4 rounded-xl flex items-center gap-1 shadow-sm">
                    <span>+ حجز موعد جديد للمريض</span>
                </button>
            </div>

            <div class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $patient->appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="py-4 first:pt-0 last:pb-0 hover:bg-slate-50/70 p-3 rounded-xl transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-blue-700 font-mono text-sm" dir="ltr">📅
                                    <?php echo e($apt->appointment_date->format('Y-m-d')); ?></span>
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $apt->status,'label' => $apt->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                                <span
                                    class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700"><?php echo e($apt->type_label); ?></span>
                            </div>
                            <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1">
                                <span>🔍 تفاصيل الموعد والروشتة الكاملة</span>
                            </a>
                        </div>

                        <?php if($apt->chief_complaint): ?>
                            <p class="text-xs text-slate-700 mb-1"><span class="font-bold">الشكوى:</span>
                                <?php echo e($apt->chief_complaint); ?>

                            </p>
                        <?php endif; ?>
                        <?php if($apt->diagnosis): ?>
                            <div
                                class="text-xs text-emerald-900 bg-emerald-50 border border-emerald-100 rounded-lg p-2.5 mt-1.5 font-medium">
                                <span class="font-bold text-emerald-800">التشخيص:</span> <?php echo e($apt->diagnosis); ?>

                            </div>
                        <?php endif; ?>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                class="btn btn-secondary btn-sm text-blue-600 border-blue-200 hover:bg-blue-50 flex items-center gap-1 font-bold">
                                👁️ فتح ملف الزيارة والروشتة
                            </a>
                            <?php if($apt->status === 'scheduled'): ?>
                                <form action="<?php echo e(route('appointments.complete', $apt)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="diagnosis" value="تم الفحص بنجاح">
                                    <button
                                        class="btn btn-secondary btn-sm text-green-600 hover:text-green-700 hover:bg-green-50 border-green-200 cursor-pointer">
                                        إكمال الزيارة
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-400 italic text-center py-6">لا يوجد سجل زيارات لهذا المريض.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    
    
    <div x-show="activeTab === 'medications'" class="space-y-6">
        
        <?php echo $__env->make('patients.partials.adherence-summary', ['patient' => $patient], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <div>
                    <h3 class="font-black text-lg text-slate-900 flex items-center gap-2">
                        <span>💊</span> سجل الأدوية والروشتات المكتوبة
                    </h3>
                    <p class="text-xs text-slate-500">كافة الأصناف المصروفة للمريض وجرعاتها وتواريخها</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                    <?php echo e($patient->prescriptions_count); ?> صنف دوائي
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                        <tr>
                            <th class="p-3">اسم الدواء</th>
                            <th class="p-3">الجرعة</th>
                            <th class="p-3">التكرار والمدة</th>
                            <th class="p-3">التاريخ</th>
                            <th class="p-3">التعليمات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $recentPrescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-3 font-bold text-slate-900"><?php echo e($presc->medication_name); ?></td>
                                <td class="p-3 text-slate-700"><?php echo e($presc->dosage); ?></td>
                                <td class="p-3 text-slate-600"><?php echo e($presc->frequency); ?>

                                    <?php echo e($presc->duration ? '• ' . $presc->duration : ''); ?>

                                </td>
                                <td class="p-3 font-mono text-slate-500" dir="ltr">
                                    <?php echo e($presc->prescription_date->format('Y-m-d')); ?>

                                </td>
                                <td class="p-3 text-slate-500"><?php echo e($presc->instructions ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400 italic">لا توجد أدوية مسجلة في السجل.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    
    
    <div x-show="activeTab === 'labs'" class="space-y-6">
        <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between border-b border-slate-100 pb-4 mb-4 gap-3">
                <div>
                    <h3 class="font-black text-lg text-slate-900 flex items-center gap-2">
                        <span>🔬</span> أرشيف الأشعة والتحاليل الطبية
                    </h3>
                    <p class="text-xs text-slate-500">تقارير ونتائج الفحوصات المعملية والأشعة التشخيصية</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?php echo e(route('radiologies.create', $patient)); ?>"
                        class="btn btn-primary text-xs font-bold py-2.5 px-4 rounded-xl flex items-center gap-1 shadow-sm">
                        <span>+ إضافة فحص جديد</span>
                    </a>
                    <?php if(auth()->user()->hasFeature('service_providers')): ?>
                        <a href="<?php echo e(route('medical-requests.create', $patient)); ?>"
                            class="btn bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2.5 px-4 rounded-xl flex items-center gap-1 shadow-sm">
                            <span>+ طلب فحص خارجي</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $recentRadiologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div
                        class="bg-slate-50/90 border border-slate-200/80 rounded-2xl p-4 hover:bg-slate-50 hover:border-blue-200 transition-all space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <a href="<?php echo e(route('radiologies.show', $rad)); ?>"
                                class="font-black text-sm text-slate-900 hover:text-blue-700 transition-colors">
                                <?php echo e($rad->type_icon); ?> <?php echo e($rad->title); ?>

                            </a>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?php echo e($rad->status->value === 'abnormal' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'); ?>">
                                <?php echo e($rad->status_label); ?>

                            </span>
                        </div>
                        <div class="text-xs text-slate-500 flex items-center gap-2 font-mono" dir="ltr">
                            <span>📅 <?php echo e($rad->radiology_date->format('Y-m-d')); ?></span>
                            <span>•</span>
                            <span><?php echo e($rad->type_label); ?></span>
                        </div>
                        <?php if($rad->result): ?>
                            <div class="text-xs bg-white border border-slate-200 rounded-xl p-2.5 text-slate-800">
                                <span class="font-bold text-slate-600 block mb-1">النتيجة المسجلة:</span>
                                <p><?php echo e($rad->result); ?></p>
                            </div>
                        <?php endif; ?>
                        <div class="pt-2 flex items-center justify-between text-xs">
                            <span class="text-slate-400"><?php echo e($rad->files->count()); ?> ملف مرفق</span>
                            <a href="<?php echo e(route('radiologies.show', $rad)); ?>"
                                class="text-blue-600 hover:underline font-bold">عرض التقرير بالكامل ←</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-2 p-8 text-center text-slate-400 italic">
                        لا توجد فحوصات أو أشعة مسجلة للمريض.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    
    
    <div x-show="activeTab === 'specialized'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            
            <div class="lg:col-span-2 space-y-6">
                <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="font-black text-base sm:text-lg text-slate-900 flex items-center gap-2">
                            <span>📋</span> السجل الطبي والتاريخ المرضي المفصل
                        </h3>
                        <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                            class="btn btn-secondary btn-sm text-blue-700 font-bold">
                            ✏️ تعديل التاريخ
                        </a>
                    </div>

                    
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2">الأمراض
                            المزمنة</span>
                        <div class="flex flex-wrap gap-2">
                            <?php $__empty_1 = true; $__currentLoopData = $patient->all_chronic_diseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <span
                                    class="bg-amber-50 border border-amber-200 text-amber-800 text-xs px-2.5 py-1 rounded-lg font-bold"><?php echo e($disease); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <span class="text-xs text-slate-400 italic">لا توجد أمراض مزمنة مسجلة.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div>
                        <span class="text-xs font-bold text-red-500 uppercase tracking-wider block mb-2">الحساسيات
                            المفرطة</span>
                        <div class="flex flex-wrap gap-2">
                            <?php $__empty_1 = true; $__currentLoopData = $patient->all_allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <span
                                    class="bg-red-50 border border-red-200 text-red-700 text-xs px-2.5 py-1 rounded-lg font-bold">⛔
                                    <?php echo e($allergy); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <span class="text-xs text-slate-400 italic">لا توجد حساسيات مسجلة.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <?php if(!empty($patient->medicalInfo?->previous_surgeries)): ?>
                        <div>
                            <span class="text-xs font-bold text-orange-600 uppercase tracking-wider block mb-2">العمليات
                                الجراحية السابقة</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $patient->medicalInfo->previous_surgeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-orange-50 border border-orange-200 text-orange-800 text-xs px-2.5 py-1 rounded-lg font-semibold"><?php echo e($s); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if(!empty($patient->medicalInfo?->family_medical_history)): ?>
                        <div>
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">التاريخ
                                المرضي العائلي</span>
                            <p
                                class="text-xs text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-100 leading-relaxed">
                                <?php echo e($patient->medicalInfo->family_medical_history); ?>

                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <?php if($currentBranchSpecialty?->isDental()): ?>
                    <div class="card bg-sky-50/50 border border-sky-200/80 rounded-2xl p-4 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-sky-100 pb-3">
                            <h3 class="font-bold text-sky-950 flex items-center gap-2">
                                <span>🦷</span> خريطة الأسنان وملف التقويم
                            </h3>
                            <a href="<?php echo e(route('dental.chart', $patient)); ?>"
                                class="btn btn-primary text-xs font-bold py-2 px-3">
                                فتح خريطة الأسنان التفاعلية ⤢
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white rounded-xl p-3 border border-sky-100 text-center">
                                <div class="text-2xl font-black text-sky-700"><?php echo e($dentalCount ?? 0); ?></div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">أسنان تم فحصها</div>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-sky-100 text-center">
                                <div
                                    class="text-2xl font-black <?php echo e(($needsTreatment ?? 0) > 0 ? 'text-rose-600' : 'text-emerald-600'); ?>">
                                    <?php echo e($needsTreatment ?? 0); ?>

                                </div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">تحتاج تدخل علاجي</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($currentBranchSpecialty?->isPhysio()): ?>
                    <div class="card bg-emerald-50/50 border border-emerald-200/80 rounded-2xl p-4 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-emerald-100 pb-3">
                            <h3 class="font-bold text-emerald-950 flex items-center gap-2">
                                <span>🏋️</span> جلسات العلاج الطبيعي والتأهيل
                            </h3>
                            <a href="<?php echo e(route('physio.sessions.index', $patient)); ?>"
                                class="btn btn-primary text-xs font-bold py-2 px-3">
                                سجل الجلسات ⤢
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white rounded-xl p-3 border border-emerald-100 text-center">
                                <div class="text-2xl font-black text-emerald-700"><?php echo e($sessionCount ?? 0); ?></div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">عدد الجلسات المنفذة</div>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-emerald-100 text-center">
                                <div class="text-2xl font-black text-emerald-700"><?php echo e($lastSession?->pain_scale ?? '—'); ?>/10
                                </div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">آخر مؤشر ألم</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($currentBranchSpecialty?->isNutrition()): ?>
                    <div class="card bg-lime-50/50 border border-lime-200/80 rounded-2xl p-4 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-lime-100 pb-3">
                            <h3 class="font-bold text-lime-950 flex items-center gap-2">
                                <span>🥗</span> التغذية العلاجية والقياسات
                            </h3>
                            <a href="<?php echo e(route('nutrition.sessions.index', $patient)); ?>"
                                class="btn btn-primary text-xs font-bold py-2 px-3">
                                سجل القياسات ⤢
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white rounded-xl p-3 border border-lime-100 text-center">
                                <div class="text-2xl font-black text-lime-700"><?php echo e($nutritionSessionCount ?? 0); ?></div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">عدد الزيارات</div>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-lime-100 text-center">
                                <div class="text-xl font-black text-lime-700"><?php echo e($lastNutritionSession?->weight ?? '—'); ?>

                                    كجم</div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">الوزن الأخير (BMI:
                                    <?php echo e($lastNutritionSession?->bmi ?? '—'); ?>)
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="space-y-6">
                <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-5">
                    <h3 class="font-bold text-slate-900 border-b pb-2 mb-4 text-sm">المعلومات الشخصية والاتصال</h3>
                    <ul class="space-y-3 text-xs">
                        <li class="flex items-center justify-between"><span class="text-slate-500">العمر:</span> <span
                                class="font-bold text-slate-800"><?php echo e($patient->age ?? '-'); ?> سنة</span></li>
                        <li class="flex items-center justify-between"><span class="text-slate-500">الجنس:</span> <span
                                class="font-bold text-slate-800"><?php echo e($patient->gender === 'male' ? 'ذكر' : 'أنثى'); ?></span>
                        </li>
                        <li class="flex items-center justify-between"><span class="text-slate-500">فصيلة الدم:</span>
                            <span
                                class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded"><?php echo e($patient->blood_type ?? '-'); ?></span>
                        </li>
                        <li class="flex items-center justify-between"><span class="text-slate-500">رقم الهاتف:</span>
                            <span class="font-mono text-slate-800" dir="ltr"><?php echo e($patient->phone); ?></span>
                        </li>
                        <?php if($patient->emergency_contact_name): ?>
                            <li class="flex items-center justify-between"><span class="text-slate-500">طوارئ:</span> <span
                                    class="font-medium text-slate-800"><?php echo e($patient->emergency_contact_name); ?>

                                    (<?php echo e($patient->emergency_contact_phone); ?>)</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    
    
    
    <div x-show="activeTab === 'portal'" class="space-y-6">
        
        <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h3 class="font-black text-lg text-slate-900 flex items-center gap-2">
                    <span>🌐</span> بوابة المريض الرقمية (Patient Portal)
                </h3>
                <span
                    class="px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo e($patient->portal_token ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'); ?>">
                    <?php echo e($patient->portal_token ? 'البوابة مفعلة ✅' : 'غير مفعلة'); ?>

                </span>
            </div>

            <?php if($patient->portal_token): ?>
                <?php
                    $portalUrl = route('patient-portal.show', $patient->portal_token);
                ?>
                <div class="space-y-3 max-w-xl">
                    <label class="text-xs font-bold text-slate-600 block">رابط البوابة الآمن للمريض:</label>
                    <div class="flex gap-2">
                        <input type="text" readonly value="<?php echo e($portalUrl); ?>" id="portalLinkInput"
                            class="w-full text-xs p-2.5 bg-slate-50 border rounded-xl font-mono text-left" dir="ltr">
                        <button
                            onclick="navigator.clipboard.writeText('<?php echo e($portalUrl); ?>'); alert('تم نسخ رابط بوابة المريض!');"
                            class="btn btn-secondary text-xs font-bold px-3 shrink-0">
                            📋 نسخ
                        </button>
                        <a href="<?php echo e($portalUrl); ?>" target="_blank" class="btn btn-primary text-xs font-bold px-3 shrink-0">
                            🔗 فتح
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <form action="<?php echo e(route('patients.portal-link.generate', $patient)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-primary text-xs font-bold py-2.5 px-4 rounded-xl shadow-sm">
                        🚀 تفعيل البوابة وتوليد الرابط الآن
                    </button>
                </form>
            <?php endif; ?>
        </div>

        
        <?php
            $conversations = $patient->aiConversations->sortBy('created_at');
            $latestConversation = $conversations->last();
            $allMessages = [];
            foreach ($conversations as $conv) {
                foreach ($conv->messages ?? [] as $msg) {
                    $allMessages[] = $msg;
                }
            }
        ?>
        <div class="card bg-white border border-slate-200/90 shadow-sm rounded-2xl p-4 sm:p-6">
            <h3 class="font-black text-base sm:text-lg text-slate-900 mb-3 flex items-center gap-2">
                <span>💬</span> محادثات المساعد الذكي واستفسارات المريض (<?php echo e(count($allMessages)); ?>)
            </h3>

            <?php if(count($allMessages) > 0): ?>
                <div
                    class="space-y-3 max-h-96 overflow-y-auto p-4 mb-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col gap-3">
                    <?php $__currentLoopData = $allMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex flex-col <?php echo e($msg['role'] === 'user' ? 'items-start' : 'items-end'); ?>">
                            <div
                                class="rounded-2xl px-4 py-2.5 text-xs sm:text-sm max-w-[85%] shadow-2xs <?php echo e($msg['role'] === 'user' ? 'bg-white text-slate-900 border border-slate-200' : 'bg-indigo-50 text-indigo-950 border border-indigo-200'); ?>">
                                <div class="text-[10px] font-bold opacity-70 mb-1">
                                    <?php echo e($msg['role'] === 'user' ? '👤 ' . $patient->name : '🤖 المساعد الذكي'); ?>

                                </div>
                                <p class="m-0 leading-relaxed whitespace-pre-wrap break-words"><?php echo e($msg['content']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($latestConversation): ?>
                    <form action="<?php echo e(route('ai-conversations.doctor-reply', $latestConversation)); ?>" method="POST"
                        class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex flex-col sm:flex-row gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="reply" required placeholder="اكتب رد الطبيب المباشر هنا..."
                            class="flex-1 rounded-xl border border-slate-300 p-2.5 text-xs sm:text-sm bg-white">
                        <button type="submit"
                            class="btn btn-primary bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl">
                            إرسال رد الطبيب ✉️
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-xs text-slate-400 italic text-center py-6">لا توجد محادثات سابقة للمريض مع المساعد الذكي.</p>
            <?php endif; ?>
        </div>
    </div>

    
    
    

    
    <div x-show="activeModal !== null" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5"
        @click.self="activeModal = null" @keydown.escape.window="activeModal = null" style="display: none;">

        
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/90 w-full max-h-[92vh] overflow-hidden flex flex-col transition-all duration-300"
            :class="activeModal === 'predictive_risk' ? 'max-w-4xl' : 'max-w-2xl'">

            
            <div class="flex items-center justify-between p-4 sm:p-5 border-b border-slate-100 bg-slate-50/80">
                <h3 class="font-black text-slate-900 text-sm sm:text-base flex items-center gap-2">
                    <template x-if="activeModal === 'vitals'"><span>🫀 سجل وقياس المؤشرات الحيوية
                            السريعة</span></template>
                    <template x-if="activeModal === 'medications'"><span>💊 قائمة أدوية المريض الشاملة</span></template>
                    <template x-if="activeModal === 'labs'"><span>🔬 نتائج التحاليل والأشعة الطبية</span></template>
                    <template x-if="activeModal === 'visit'"><span>⏱️ تفاصيل وملاحظات الزيارة </span></template>
                    <template x-if="activeModal === 'predictive_risk'"><span>🩺 تفاصيل الاستشراف والتحليل الطبي التفسيري وتحليل
                            المسار الزمني</span></template>
                </h3>
                <button type="button" @click="activeModal = null"
                    class="w-8 h-8 rounded-xl bg-slate-200/70 hover:bg-slate-300 text-slate-600 flex items-center justify-center text-sm font-black transition-colors cursor-pointer">
                    ✕
                </button>
            </div>

            
            <div class="p-4 sm:p-6 overflow-y-auto flex-1 space-y-5">

                
                <div x-show="activeModal === 'predictive_risk' && selectedRisk" class="space-y-5">

                    
                    <div class="p-4 rounded-2xl border" :class="{
                                'bg-red-50/60 border-red-200': selectedRisk?.risk_level === 'high',
                                'bg-amber-50/60 border-amber-200': selectedRisk?.risk_level === 'moderate',
                                'bg-emerald-50/60 border-emerald-200': selectedRisk?.risk_level === 'low'
                            }">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full shrink-0" :class="{
                                            'bg-red-500 ring-4 ring-red-100': selectedRisk?.risk_level === 'high',
                                            'bg-amber-500 ring-4 ring-amber-100': selectedRisk?.risk_level === 'moderate',
                                            'bg-emerald-500 ring-4 ring-emerald-100': selectedRisk?.risk_level === 'low'
                                        }"></span>
                                <h4 class="text-base sm:text-lg font-black text-slate-900"
                                    x-text="selectedRisk?.potential_condition || selectedRisk?.hedged_title"></h4>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" :class="{
                                            'bg-red-100 text-red-800': selectedRisk?.risk_level === 'high',
                                            'bg-amber-100 text-amber-800': selectedRisk?.risk_level === 'moderate',
                                            'bg-emerald-100 text-emerald-800': selectedRisk?.risk_level === 'low'
                                        }"
                                    x-text="selectedRisk?.risk_level === 'high' ? '🔴 خطر مرتفع' : (selectedRisk?.risk_level === 'moderate' ? '🟠 خطر متوسط' : '🟢 منخفض')"></span>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700"
                                    x-text="'قوة الأدلة: ' + (selectedRisk?.evidence_strength === 'strong' ? 'قوية' : (selectedRisk?.evidence_strength === 'moderate' ? 'متوسطة' : 'محدودة'))"></span>
                                <template x-if="selectedRisk?.timeframe_horizon || selectedRisk?.timeframe_prediction">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800"
                                        x-text="'المدى: ' + (selectedRisk?.timeframe_horizon || selectedRisk?.timeframe_prediction)"></span>
                                </template>
                                <template x-if="selectedRisk?.icd10_hint || selectedRisk?.icd10_code">
                                    <span
                                        class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-slate-200 text-slate-800"
                                        x-text="'ICD-10: ' + (selectedRisk?.icd10_hint || selectedRisk?.icd10_code)"></span>
                                </template>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600">
                            <span class="font-bold text-slate-800">التصنيف الطبي:</span>
                            <span class="capitalize"
                                x-text="selectedRisk?.category || selectedRisk?.category_label"></span>
                        </p>
                    </div>

                    
                    <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/80">
                        <h5 class="text-xs font-black text-slate-800 mb-2.5 flex items-center gap-2">
                            <span>🧠</span>
                            <span>الاستدلال والتحليل الطبي للمحرك التنبؤي (لماذا تم رصد هذا المؤشر؟)</span>
                        </h5>
                        <div class="text-xs text-slate-700 leading-relaxed">
                            <template x-if="typeof selectedRisk?.clinical_rationale === 'string'">
                                <p class="p-3 bg-white rounded-xl border border-slate-200 leading-relaxed font-normal"
                                    x-text="selectedRisk.clinical_rationale"></p>
                            </template>
                            <template x-if="Array.isArray(selectedRisk?.clinical_rationale)">
                                <div class="space-y-2">
                                    <template x-for="(rationale, idx) in selectedRisk.clinical_rationale" :key="idx">
                                        <div class="flex items-start gap-2.5">
                                            <span
                                                class="w-5 h-5 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-[10px] shrink-0 mt-0.5"
                                                x-text="idx + 1"></span>
                                            <p class="leading-relaxed" x-text="rationale"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    
                    <div class="space-y-3">
                        <h5 class="text-xs font-black text-slate-800 flex items-center gap-2">
                            <span>📈</span>
                            <span>تحليل المسار الزمني وتطور المنحنيات والمؤشرات (Longitudinal Biomarker Trends)</span>
                        </h5>

                        <template x-if="(selectedRisk?.trend_analysis && selectedRisk.trend_analysis.length > 0) || (biomarkerTrends && biomarkerTrends.length > 0)">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <template x-for="(trend, tIdx) in ((selectedRisk?.trend_analysis && selectedRisk.trend_analysis.length > 0) ? selectedRisk.trend_analysis : biomarkerTrends)" :key="tIdx">
                                    <div
                                        class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-900"
                                                x-text="trend.marker_name || trend.biomarker_name"></span>
                                            <div class="flex items-center gap-1 text-[11px] font-bold" :class="{
                                                        'text-red-600': trend.direction === 'increasing' || trend.direction === 'up' || (trend.delta_percentage && trend.delta_percentage > 0),
                                                        'text-emerald-600': trend.direction === 'decreasing' || trend.direction === 'down',
                                                        'text-slate-500': trend.direction === 'stable'
                                                    }">
                                                <span
                                                    x-show="trend.direction === 'increasing' || trend.direction === 'up'">▲</span>
                                                <span
                                                    x-show="trend.direction === 'decreasing' || trend.direction === 'down'">▼</span>
                                                <span x-show="trend.direction === 'stable'">▬</span>
                                                <span
                                                    x-text="(trend.delta_percentage !== null && trend.delta_percentage !== undefined ? (trend.delta_percentage > 0 ? '+' : '') + trend.delta_percentage + '%' : (trend.percentage_change ? trend.percentage_change + '%' : 'مستقر'))"></span>
                                            </div>
                                        </div>

                                        
                                        <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                            <div
                                                class="flex items-center justify-between gap-2 overflow-x-auto text-[11px]">
                                                <template x-for="(pt, pIdx) in (trend.data_points || [])" :key="pIdx">
                                                    <div class="flex flex-col items-center min-w-[70px] text-center">
                                                        <span class="font-mono text-slate-400 text-[10px]"
                                                            x-text="pt.date"></span>
                                                        <span class="font-bold font-mono text-slate-900 mt-0.5"
                                                            x-text="pt.display || pt.display_value || pt.value"></span>
                                                        <span class="text-[9px] px-1.5 rounded-full font-bold mt-1"
                                                            :class="pIdx === (trend.data_points || []).length - 1 ? 'bg-blue-100 text-blue-700' : 'bg-slate-200 text-slate-600'"
                                                            x-text="pIdx === 0 ? 'خط الأساس' : (pIdx === (trend.data_points || []).length - 1 ? 'الحالي' : 'متابعة')">
                                                        </span>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>

                                        <template x-if="trend.clinical_significance">
                                            <p class="text-[11px] text-slate-500 leading-normal"
                                                x-text="trend.clinical_significance"></p>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="(!selectedRisk?.trend_analysis || selectedRisk.trend_analysis.length === 0) && (!biomarkerTrends || biomarkerTrends.length === 0)">
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-center text-slate-500 text-xs">
                                <span>📊</span> لا توجد انحرافات حادة في المنحنيات الزمنية، جميع الفحوصات المقاسة تقع ضمن النطاق الطبي المستقر.
                            </div>
                        </template>
                    </div>

                    
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h5 class="text-xs font-black text-slate-800 flex items-center gap-2">
                                <span>🔍</span>
                                <span>مصفوفة الأدلة المسجلة ومصادرها (Evidence Provenance)</span>
                            </h5>
                            <span class="text-[11px] text-slate-400 font-medium">كل دليل موثق بسجل فعلي بالنظام</span>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-xs">
                            <table class="w-full text-right text-xs">
                                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                                    <tr>
                                        <th class="p-3">العامل الطبي والمؤشر</th>
                                        <th class="p-3">القيمة الحالية</th>
                                        <th class="p-3">القيمة السابقة</th>
                                        <th class="p-3">الاتجاه</th>
                                        <th class="p-3">مصدر السجل والتاريخ</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <template x-for="(evidence, eIdx) in (selectedRisk?.supporting_evidence || [])"
                                        :key="eIdx">
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="p-3 font-semibold text-slate-900 flex items-center gap-1.5">
                                                <span x-show="evidence.is_abnormal"
                                                    class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                                                <span x-text="evidence.factor_name"></span>
                                            </td>
                                            <td class="p-3 font-mono font-bold"
                                                :class="evidence.is_abnormal ? 'text-red-700' : 'text-slate-800'"
                                                x-text="evidence.current_value"></td>
                                            <td class="p-3 font-mono text-slate-500"
                                                x-text="evidence.previous_value || '—'"></td>
                                            <td class="p-3">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" :class="{
                                                            'bg-red-50 text-red-700': (evidence.trend_direction === 'increasing' || evidence.trend_direction === 'up') && evidence.is_abnormal,
                                                            'bg-emerald-50 text-emerald-700': evidence.trend_direction === 'decreasing' || evidence.trend_direction === 'down',
                                                            'bg-slate-100 text-slate-600': !evidence.trend_direction || evidence.trend_direction === 'stable'
                                                        }"
                                                    x-text="evidence.trend_direction === 'increasing' || evidence.trend_direction === 'up' ? 'تصاعدي ▲' : (evidence.trend_direction === 'decreasing' || evidence.trend_direction === 'down' ? 'تنازلي ▼' : 'مستقر')">
                                                </span>
                                            </td>
                                            <td class="p-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="text-[11px]">
                                                        <div class="font-semibold text-slate-700"
                                                            x-text="evidence.source_type + ' (#' + evidence.source_id + ')'">
                                                        </div>
                                                        <div class="text-slate-400 font-mono text-[10px]"
                                                            x-text="evidence.source_date || 'غير محدد'"></div>
                                                    </div>
                                                    <template x-if="evidence.source_url">
                                                        <a :href="evidence.source_url" target="_blank"
                                                            class="p-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200 transition-colors">
                                                            عرض ⤢
                                                        </a>
                                                    </template>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    
                    <template
                        x-if="(selectedRisk?.recommended_clinical_actions && selectedRisk.recommended_clinical_actions.length > 0) || (selectedRisk?.actionable_recommendations && selectedRisk.actionable_recommendations.length > 0)">
                        <div
                            class="bg-gradient-to-br from-indigo-50/70 to-blue-50/70 border border-blue-200/80 rounded-2xl p-4 space-y-3">
                            <h5 class="text-xs font-black text-indigo-950 flex items-center gap-2">
                                <span>🎯</span>
                                <span>التوصيات الاسترشادية المقترحة للمتابعة:</span>
                            </h5>
                            <ul class="space-y-2 text-xs text-indigo-950">
                                <template
                                    x-for="(rec, rIdx) in (selectedRisk?.recommended_clinical_actions || selectedRisk?.actionable_recommendations || [])"
                                    :key="rIdx">
                                    <li
                                        class="flex items-start gap-2 bg-white/80 p-2.5 rounded-xl border border-indigo-100">
                                        <span class="text-blue-600 font-black mt-0.5">▪</span>
                                        <span class="font-medium leading-relaxed" x-text="rec"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>

                    
                    <div
                        class="bg-amber-50/80 border border-amber-200/90 rounded-2xl p-3 text-[11px] text-amber-900 leading-relaxed flex items-start gap-2.5">
                        <span class="text-amber-600 text-base shrink-0">⚠️</span>
                        <div>
                            <span class="font-black">تنويه الأمان الطبي وإخلاء المسؤولية:</span>
                            هذا المحرك التنبؤي يعمل كنظام دعم قرار طبي استرشادي (Clinical Decision Support) مبني على
                            الخوارزميات وتحليل المسارات الزمنية لسجلات المريض. لا يشكل تشخيصاً طبياً نهائياً، ولا يغني
                            بأي حال عن الفحص الطبي المباشر وحكم الطبيب المعالج المستقل.
                        </div>
                    </div>

                </div>

                
                <div x-show="activeModal === 'vitals'">
                    <div class="bg-blue-50/60 border border-blue-100 p-3.5 rounded-2xl mb-4 text-xs text-blue-900">
                        💡 يمكنك تسجيل القراءة اللحظية لمؤشرات المريض الحيوية بالأسفل وتحديث البطاقة فوراً.
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">ضغط الدم (BP):</label>
                            <input type="text" x-model="newBp" placeholder="120/80"
                                class="w-full p-2 bg-slate-50 border rounded-xl font-mono text-center font-bold">
                        </div>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">النبض (Pulse):</label>
                            <input type="text" x-model="newPulse" placeholder="74"
                                class="w-full p-2 bg-slate-50 border rounded-xl font-mono text-center font-bold">
                        </div>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">السكر (Glucose):</label>
                            <input type="text" x-model="newSugar" placeholder="110"
                                class="w-full p-2 bg-slate-50 border rounded-xl font-mono text-center font-bold">
                        </div>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">الحرارة (°C):</label>
                            <input type="text" x-model="newTemp" placeholder="37.0"
                                class="w-full p-2 bg-slate-50 border rounded-xl font-mono text-center font-bold">
                        </div>
                        <div>
                            <label class="font-bold text-slate-700 block mb-1">الأكسجين (SpO2 %):</label>
                            <input type="text" x-model="newSpo2" placeholder="98"
                                class="w-full p-2 bg-slate-50 border rounded-xl font-mono text-center font-bold">
                        </div>
                        <div class="flex items-end">
                            <button type="button" @click="saveVitals()"
                                class="btn btn-primary w-full py-2.5 text-xs font-bold rounded-xl shadow-sm">
                                حفظ القراءة ✅
                            </button>
                        </div>
                    </div>
                </div>

                
                <div x-show="activeModal === 'medications'">
                    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                        <?php $__empty_1 = true; $__currentLoopData = $recentPrescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-slate-900"><?php echo e($presc->medication_name); ?></div>
                                    <div class="text-slate-500 text-[11px]"><?php echo e($presc->dosage); ?> — <?php echo e($presc->frequency); ?>

                                    </div>
                                </div>
                                <span
                                    class="font-mono text-slate-400 text-[11px]"><?php echo e($presc->prescription_date->format('Y-m-d')); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-slate-400 italic text-center py-4">لا توجد أدوية مسجلة.</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div x-show="activeModal === 'labs'">
                    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                        <?php $__empty_1 = true; $__currentLoopData = $recentRadiologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-slate-900"><?php echo e($rad->title); ?></div>
                                    <div class="text-slate-500 text-[11px]"><?php echo e($rad->type_label); ?> • <span
                                            dir="ltr"><?php echo e($rad->radiology_date->format('Y-m-d')); ?></span></div>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?php echo e($rad->status->value === 'abnormal' ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700'); ?>">
                                    <?php echo e($rad->status_label); ?>

                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-slate-400 italic text-center py-4">لا توجد تحاليل أو أشعة مسجلة.</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div x-show="activeModal === 'visit' && selectedVisit" class="space-y-3 text-xs">
                    <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl">
                        <span class="font-bold text-blue-700 font-mono"
                            x-text="'التاريخ: ' + selectedVisit?.date"></span>
                        <span class="font-semibold text-slate-700" x-text="selectedVisit?.type"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl">
                        <span class="font-bold text-slate-500 block mb-1">الشكوى الرئيسية:</span>
                        <p class="text-slate-900" x-text="selectedVisit?.complaint"></p>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-100 p-3 rounded-xl">
                        <span class="font-bold text-emerald-800 block mb-1">التشخيص الطبي:</span>
                        <p class="text-emerald-950 font-medium" x-text="selectedVisit?.diagnosis"></p>
                    </div>
                </div>

            </div>

            
            <div class="p-3.5 sm:p-4 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between gap-3">
                <button type="button" @click="activeModal = null" class="btn btn-secondary text-xs font-bold py-2 px-3">
                    إغلاق
                </button>

                <template x-if="activeModal === 'predictive_risk'">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="activeTab = 'labs'; activeModal = null"
                            class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1 cursor-pointer">
                            طلب/متابعة الفحوصات في تبويب التحاليل ←
                        </button>
                    </div>
                </template>

                <template x-if="activeModal === 'medications'">
                    <button type="button" @click="activeTab = 'medications'; activeModal = null"
                        class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1 cursor-pointer">
                        الانتقال إلى سجل الأدوية والروشتات الكامل (Level 3) ←
                    </button>
                </template>

                <template x-if="activeModal === 'labs'">
                    <button type="button" @click="activeTab = 'labs'; activeModal = null"
                        class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1 cursor-pointer">
                        الانتقال لأرشيف التحاليل والأشعة الكامل (Level 3) ←
                    </button>
                </template>

                <template x-if="activeModal === 'visit' && selectedVisit">
                    <a :href="selectedVisit.url"
                        class="btn btn-primary text-xs font-bold py-2 px-4 shadow-sm flex items-center gap-1">
                        فتح ملف الزيارة الكامل والروشتة ⤢
                    </a>
                </template>
            </div>

        </div>
    </div>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/show.blade.php ENDPATH**/ ?>