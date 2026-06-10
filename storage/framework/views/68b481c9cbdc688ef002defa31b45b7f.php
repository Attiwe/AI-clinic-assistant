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
     <?php $__env->slot('title', null, []); ?> خريطة الأسنان — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white text-lg shadow-sm animate-pulse">
                    🦷
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        خريطة الأسنان التفاعلية
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">فحص نشط</span>
                    </h2>
                    <p class="text-xs text-gray-500"><?php echo e($patient->name); ?> · انقر على أي سن لتسجيل الإجراء الطبي أو الحالة الحالية</p>
                </div>
            </div>
            <a href="<?php echo e(route('patients.show', $patient)); ?>" class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50">← ملف المريض</a>
        </div>
     <?php $__env->endSlot(); ?>

    
    <div class="bg-gray-55/40 backdrop-blur-xs rounded-2xl border border-gray-100 p-4 mb-5">
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2.5">دليل الحالات السريرية (Legend)</div>
        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = $conditions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border shadow-xs transition-transform hover:scale-102 <?php echo e($cond->bgClass()); ?>">
                    <span class="w-2.5 h-2.5 rounded-full inline-block shadow-inner" style="background-color: <?php echo e($cond->color()); ?>"></span>
                    <?php echo e($cond->label()); ?>

                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dentalChart', (teethData) => ({
            selectedTooth: null,
            teethData: teethData,

            selectTooth(number) {
                this.selectedTooth = number;
            },

            getToothData(number) {
                return this.teethData[number] ?? {
                    condition: 'healthy',
                    notes: '',
                    treatment_plan: '',
                    treatment_status: null,
                };
            },

            getToothColor(number) {
                const colors = {
                    healthy:    '#22c55e',
                    caries:     '#ef4444',
                    filled:     '#3b82f6',
                    crown:      '#f59e0b',
                    missing:    '#6b7280',
                    implant:    '#8b5cf6',
                    root_canal: '#f97316',
                    fractured:  '#dc2626',
                    extraction: '#9ca3af',
                };
                const condition = this.getToothData(number).condition;
                return colors[condition] ?? colors.healthy;
            },

            toothPosition(number) {
                if (number >= 1 && number <= 8)  return 'علوي أيمن';
                if (number >= 9 && number <= 16) return 'علوي أيسر';
                if (number >= 17 && number <= 24) return 'سفلي أيسر';
                return 'سفلي أيمن';
            }
        }));
    });
    </script>

    <div class="relative overflow-hidden bg-white rounded-3xl shadow-sm border border-gray-100 p-8 hover:border-gray-200 transition-all"
         x-data="dentalChart(<?php echo e(json_encode($teeth->map(fn($t) => ['condition' => $t->condition->value, 'notes' => $t->notes, 'treatment_plan' => $t->treatment_plan, 'treatment_status' => $t->treatment_status?->value])->toArray())); ?>)">
        
        
        <div class="absolute inset-0 opacity-2 pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;"></div>

        
        <div class="mb-4 text-center">
            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sky-700 bg-sky-50 border border-sky-100 px-4 py-1.5 rounded-full shadow-inner">
                ↑ الفك العلوي (Maxillary Arch)
            </span>
        </div>
        
        
        <div class="flex justify-between max-w-2xl mx-auto text-[9px] font-bold text-gray-400 px-6 mb-2">
            <span>أضراس (1-3) · ضواحك (4-5) · ناب (6) · قواطع (7-8)</span>
            <span>قواطع (9-10) · ناب (11) · ضواحك (12-13) · أضراس (14-16)</span>
        </div>

        <div class="flex justify-center gap-2 mb-2 relative z-10 overflow-x-auto py-3 px-2 rounded-2xl bg-slate-50/30 border border-slate-100/50">
            <?php
                $upperRight = range(1, 8);
                $upperLeft  = range(9, 16);
            ?>
            <?php $__currentLoopData = $upperRight; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal837924695440aa51433059a5728ccf57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal837924695440aa51433059a5728ccf57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dental-tooth','data' => ['number' => $num]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dental-tooth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['number' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($num)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $attributes = $__attributesOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__attributesOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $component = $__componentOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__componentOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="w-px bg-gray-200 mx-2 self-stretch"></div>
            <?php $__currentLoopData = $upperLeft; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal837924695440aa51433059a5728ccf57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal837924695440aa51433059a5728ccf57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dental-tooth','data' => ['number' => $num]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dental-tooth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['number' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($num)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $attributes = $__attributesOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__attributesOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $component = $__componentOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__componentOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="my-6 border-t-2 border-dashed border-sky-100 relative">
            <span class="absolute left-1/2 -translate-x-1/2 -top-2.5 bg-white px-4 text-[10px] text-sky-400 font-black tracking-widest flex items-center gap-1 border border-sky-100 rounded-full">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-sky-400 animate-ping"></span>
                خط التقسيم الإطباقي
            </span>
        </div>

        
        <div class="flex justify-between max-w-2xl mx-auto text-[9px] font-bold text-gray-400 px-6 mb-2">
            <span>أضراس (17-19) · ضواحك (20-21) · ناب (22) · قواطع (23-24)</span>
            <span>قواطع (25-26) · ناب (27) · ضواحك (28-29) · أضراس (30-32)</span>
        </div>

        
        <?php
            $lowerLeft  = range(17, 24);
            $lowerRight = range(25, 32);
        ?>
        <div class="flex justify-center gap-2 mt-1 relative z-10 overflow-x-auto py-3 px-2 rounded-2xl bg-slate-50/30 border border-slate-100/50">
            <?php $__currentLoopData = $lowerLeft; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal837924695440aa51433059a5728ccf57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal837924695440aa51433059a5728ccf57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dental-tooth','data' => ['number' => $num]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dental-tooth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['number' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($num)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $attributes = $__attributesOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__attributesOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $component = $__componentOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__componentOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="w-px bg-gray-200 mx-2 self-stretch"></div>
            <?php $__currentLoopData = $lowerRight; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal837924695440aa51433059a5728ccf57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal837924695440aa51433059a5728ccf57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dental-tooth','data' => ['number' => $num]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dental-tooth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['number' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($num)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $attributes = $__attributesOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__attributesOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal837924695440aa51433059a5728ccf57)): ?>
<?php $component = $__componentOriginal837924695440aa51433059a5728ccf57; ?>
<?php unset($__componentOriginal837924695440aa51433059a5728ccf57); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-4 text-center">
            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-slate-700 bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full shadow-inner">
                ↓ الفك السفلي (Mandibular Arch)
            </span>
        </div>

        
        <div x-show="selectedTooth" x-transition
             class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             x-on:click.self="selectedTooth = null"
             style="display: none;">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-100" x-on:click.stop>
                
                <div class="bg-gradient-to-r from-sky-600 to-blue-700 px-6 py-5 flex items-center justify-between relative overflow-hidden">
                    
                    <svg class="w-24 h-10 text-sky-200/25 absolute left-6 top-3 pointer-events-none" viewBox="0 0 100 30" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M0 15 h30 l5 -10 l5 20 l5 -15 l5 5 h50" />
                    </svg>
                    <div class="relative z-10">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <span>🦷 فحص السن رقم:</span>
                            <span class="bg-white/20 px-2 py-0.5 rounded-lg font-black text-white" x-text="selectedTooth"></span>
                        </h3>
                        <p class="text-sky-100 text-xs mt-1" x-text="'الموقع: ' + toothPosition(selectedTooth)"></p>
                    </div>
                    <button x-on:click="selectedTooth = null"
                            class="relative z-10 w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/25 text-white font-bold text-lg transition-colors cursor-pointer border border-white/10">
                        ×
                    </button>
                </div>

                <form :action="`/patients/<?php echo e($patient->id); ?>/dental-teeth/upsert`" method="POST" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="tooth_number" :value="selectedTooth">

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">تشخيص حالة السن الحالية</label>
                        <select name="condition" class="form-input bg-gray-50 border-gray-200 rounded-xl font-semibold text-gray-800" x-model="getToothData(selectedTooth).condition">
                            <?php $__currentLoopData = $conditions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cond->value); ?>"><?php echo e($cond->label()); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">خطة الإجراء العلاجي</label>
                        <input type="text" name="treatment_plan" class="form-input bg-gray-50 border-gray-200 rounded-xl"
                               placeholder="مثال: سحب عصب، خلع، حشو تجميلي..."
                               :value="getToothData(selectedTooth).treatment_plan">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">حالة التقدم العلاجي</label>
                        <select name="treatment_status" class="form-input bg-gray-50 border-gray-200 rounded-xl font-semibold text-gray-800" x-model="getToothData(selectedTooth).treatment_status">
                            <option value="">— لا يوجد إجراء حالياً —</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status->value); ?>"><?php echo e($status->label()); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">ملاحظات الفحص والعيادة</label>
                        <textarea name="notes" class="form-input bg-gray-50 border-gray-200 rounded-xl resize-none" rows="2"
                                  placeholder="أي ملاحظات سريرية تخص السن..."
                                  x-text="getToothData(selectedTooth).notes"></textarea>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="btn btn-primary flex-1 font-bold cursor-pointer rounded-xl py-3 shadow-md hover:-translate-y-0.5 transition-all">
                            حفظ تقرير الفحص
                        </button>
                        <button type="submit"
                                :form="`reset-form-${selectedTooth}`"
                                class="btn btn-secondary text-rose-600 border-rose-250 bg-rose-50/50 hover:bg-rose-50 font-bold cursor-pointer rounded-xl px-5"
                                onclick="return confirm('هل تريد بالتأكيد إعادة السن لحالته الطبيعية السليمة؟')">
                            إعادة ضبط
                        </button>
                    </div>
                </form>
                
                
                <template x-for="num in [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32]">
                    <form :id="`reset-form-${num}`" :action="`/patients/<?php echo e($patient->id); ?>/dental-teeth/reset`" method="POST" class="hidden">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="tooth_number" :value="num">
                    </form>
                </template>
            </div>
        </div>
    </div>

    
    <?php
        $byCondition = $teeth->groupBy(fn($t) => $t->condition->value);
        $needsTreatmentCount = $teeth->filter(fn($t) => !in_array($t->condition->value, ['healthy', 'filled', 'crown', 'implant']))->count();
    ?>
    <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-gray-800"><?php echo e($teeth->count()); ?></div>
            <div class="text-[10px] text-gray-400 mt-1 font-bold">إجمالي المشاكل المسجلة</div>
        </div>
        <div class="bg-rose-50/60 rounded-2xl border border-rose-100/80 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-rose-600 animate-pulse"><?php echo e($needsTreatmentCount); ?></div>
            <div class="text-[10px] text-rose-500 mt-1 font-bold">تحتاج رعاية / علاج</div>
        </div>
        <div class="bg-emerald-50/60 rounded-2xl border border-emerald-100/80 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-emerald-600"><?php echo e($byCondition->get('healthy', collect())->count()); ?></div>
            <div class="text-[10px] text-emerald-500 mt-1 font-bold">أسنان سليمة بالكامل</div>
        </div>
        <div class="bg-slate-50/60 rounded-2xl border border-slate-100/85 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-slate-500"><?php echo e($byCondition->get('missing', collect())->count()); ?></div>
            <div class="text-[10px] text-slate-400 mt-1 font-bold">أسنان مفقودة</div>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/dental/chart.blade.php ENDPATH**/ ?>