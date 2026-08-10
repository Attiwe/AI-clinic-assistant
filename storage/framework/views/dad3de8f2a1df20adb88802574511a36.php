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
     <?php $__env->slot('title', null, []); ?> زيارة تغذية جديدة — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-2xl bg-gradient-to-br from-lime-500 to-emerald-600 flex items-center justify-center text-white text-lg shadow-sm">
                    🥗
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">تسجيل زيارة تغذية ونظام غذائي</h2>
                    <p class="text-sm text-gray-500"><?php echo e($patient->name); ?> · زيارة رقم <?php echo e($nextSessionNumber); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('nutrition.sessions.index', $patient)); ?>"
                class="btn btn-secondary text-sm flex items-center gap-2">
                ← سجل الزيارات
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-5xl mx-auto" x-data="{
        weight: '<?php echo e(old('weight', $lastSession?->weight ?? '')); ?>',
        height: '<?php echo e(old('height', $lastSession?->height ?? '')); ?>',
        bmi: '<?php echo e(old('bmi', '')); ?>',
        calories: '<?php echo e(old('calories', '')); ?>',
        carbs: '<?php echo e(old('carbs_grams', '')); ?>',
        protein: '<?php echo e(old('protein_grams', '')); ?>',
        fat: '<?php echo e(old('fat_grams', '')); ?>',
        
        calculateBmi() {
            let w = parseFloat(this.weight);
            let h = parseFloat(this.height);
            if (w > 0 && h > 0) {
                let hMeters = h / 100;
                this.bmi = (w / (hMeters * hMeters)).toFixed(2);
            } else {
                this.bmi = '';
            }
        },
        
        get macroCalories() {
            let c = parseInt(this.carbs) || 0;
            let p = parseInt(this.protein) || 0;
            let f = parseInt(this.fat) || 0;
            return (c * 4) + (p * 4) + (f * 9);
        }
    }" x-init="calculateBmi(); $watch('weight', () => calculateBmi()); $watch('height', () => calculateBmi());">

        <form action="<?php echo e(route('nutrition.sessions.store', $patient)); ?>" method="POST" class="space-y-6">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-200 rounded-2xl p-4 no-print shadow-sm">
                    <div class="flex items-center gap-2 mb-2 text-red-800 font-bold text-sm">
                        <span>⚠️</span>
                        <span>حدثت بعض الأخطاء أثناء التحقق من البيانات:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-red-650 space-y-1 pl-4 text-red-600">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-gray-50 pb-3">
                    <span class="text-xl">📊</span>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">بيانات الزيارة والقياسات الجسدية</h4>
                        <p class="text-[10px] text-gray-400">سجل القياسات الحيوية ونسب الدهون والماء في الجسم</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">تاريخ الزيارة
                            <span class="text-red-500">*</span></label>
                        <input type="date" name="session_date" value="<?php echo e(old('session_date', date('Y-m-d'))); ?>" required
                            class="form-input <?php $__errorArgs = ['session_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">الوزن
                            (كجم)</label>
                        <input type="number" step="0.01" name="weight" x-model="weight" placeholder="مثال: 75.5"
                            class="form-input <?php $__errorArgs = ['weight'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">الطول
                            (سم)</label>
                        <input type="number" step="0.1" name="height" x-model="height" placeholder="مثال: 175"
                            class="form-input <?php $__errorArgs = ['height'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">مؤشر كتلة
                            الجسم (BMI)</label>
                        <input type="number" step="0.01" name="bmi" x-model="bmi" placeholder="يُحسب تلقائياً"
                            class="form-input bg-gray-50/50 <?php $__errorArgs = ['bmi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">نسبة الدهون
                            (%)</label>
                        <input type="number" step="0.1" name="body_fat_percentage"
                            value="<?php echo e(old('body_fat_percentage')); ?>" placeholder="مثال: 22.4"
                            class="form-input <?php $__errorArgs = ['body_fat_percentage'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">الكتلة
                            العضلية (كجم)</label>
                        <input type="number" step="0.1" name="muscle_mass" value="<?php echo e(old('muscle_mass')); ?>"
                            placeholder="مثال: 32.5"
                            class="form-input <?php $__errorArgs = ['muscle_mass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">نسبة الماء في
                            الجسم (%)</label>
                        <input type="number" step="0.1" name="water_percentage" value="<?php echo e(old('water_percentage')); ?>"
                            placeholder="مثال: 55.2"
                            class="form-input <?php $__errorArgs = ['water_percentage'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">مستوى الدهون
                            الحشوية</label>
                        <input type="number" name="visceral_fat" value="<?php echo e(old('visceral_fat')); ?>" placeholder="مثال: 8"
                            class="form-input <?php $__errorArgs = ['visceral_fat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">محيط الخصر
                            (سم)</label>
                        <input type="number" step="0.1" name="waist_circumference"
                            value="<?php echo e(old('waist_circumference')); ?>" placeholder="مثال: 88"
                            class="form-input <?php $__errorArgs = ['waist_circumference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">محيط الورك
                            (سم)</label>
                        <input type="number" step="0.1" name="hip_circumference" value="<?php echo e(old('hip_circumference')); ?>"
                            placeholder="مثال: 102"
                            class="form-input <?php $__errorArgs = ['hip_circumference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-gray-50 pb-3">
                    <span class="text-xl">🔥</span>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">الأهداف الغذائية والماكروز اليومية</h4>
                        <p class="text-[10px] text-gray-400">حدد السعرات الحرارية المستهدفة ونسب المكونات الغذائية
                            الكبرى</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">السعرات
                            المستهدفة (kcal)</label>
                        <input type="number" name="calories" x-model="calories" placeholder="مثال: 1800"
                            class="form-input <?php $__errorArgs = ['calories'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">كربوهيدرات
                            (جرام)</label>
                        <input type="number" name="carbs_grams" x-model="carbs" placeholder="مثال: 180"
                            class="form-input <?php $__errorArgs = ['carbs_grams'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">بروتين
                            (جرام)</label>
                        <input type="number" name="protein_grams" x-model="protein" placeholder="مثال: 120"
                            class="form-input <?php $__errorArgs = ['protein_grams'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">دهون
                            (جرام)</label>
                        <input type="number" name="fat_grams" x-model="fat" placeholder="مثال: 60"
                            class="form-input <?php $__errorArgs = ['fat_grams'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-700 text-xs flex justify-between items-center"
                    x-show="macroCalories > 0">
                    <div>
                        <span>مجموع سعرات الماكروز المدخلة: </span>
                        <span class="font-bold text-sm text-emerald-700" x-text="macroCalories + ' kcal'"></span>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        <span>(كربوهيدرات × 4) + (بروتين × 4) + (دهون × 9)</span>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-gray-50 pb-3">
                    <span class="text-xl">🍽️</span>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">النظام الغذائي التفصيلي</h4>
                        <p class="text-[10px] text-gray-400">اكتب الوجبات المقترحة ومواعيدها للمريض</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">وجبة
                            الإفطار</label>
                        <textarea name="meal_breakfast" rows="2"
                            placeholder="مثال: ٣ بيضات مسلوقة + نصف رغيف خبز بلدي + خيار وجبن قريش"
                            class="form-input resize-none"><?php echo e(old('meal_breakfast')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">وجبة خفيفة
                            أولى (Snack 1)</label>
                        <textarea name="meal_snack1" rows="2" placeholder="مثال: قبضة مكسرات نيئة (٣٠ جرام) + ثمرة تفاح"
                            class="form-input resize-none"><?php echo e(old('meal_snack1')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">وجبة
                            الغداء</label>
                        <textarea name="meal_lunch" rows="2"
                            placeholder="مثال: ٢٠٠ جرام صدر دجاج مشوي + ٨ ملاعق أرز بسمتي مسلوق + طبق سلطة خضراء كبير"
                            class="form-input resize-none"><?php echo e(old('meal_lunch')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">وجبة خفيفة
                            ثانية (Snack 2)</label>
                        <textarea name="meal_snack2" rows="2" placeholder="مثال: علبة زبادي يوناني + ملعقة عسل نحل"
                            class="form-input resize-none"><?php echo e(old('meal_snack2')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">وجبة
                            العشاء</label>
                        <textarea name="meal_dinner" rows="2"
                            placeholder="مثال: علبة تونة مصفاة من الزيت + طبق سلطة + ربع رغيف خبز"
                            class="form-input resize-none"><?php echo e(old('meal_dinner')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">إرشادات
                            وملاحظات إضافية (مسموحات/ممنوعات/مكملات)</label>
                        <textarea name="diet_notes" rows="3"
                            placeholder="مثال: شرب ٣ لتر ماء يومياً، تقليل الصوديوم، المشي ٣٠ دقيقة بعد الغداء"
                            class="form-input resize-none"><?php echo e(old('diet_notes')); ?></textarea>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-gray-50 pb-3">
                    <span class="text-xl">📝</span>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">ملاحظات التقدم والأهداف القادمة</h4>
                        <p class="text-[10px] text-gray-400">سجل انطباع المريض وتقدمه والهدف المحدد للزيارة القادمة</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">ملاحظات
                            التقدم والالتزام</label>
                        <textarea name="progress_notes" rows="3"
                            placeholder="اكتب مدى التزام المريض بالنظام الغذائي..."
                            class="form-input resize-none"><?php echo e(old('progress_notes')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-550 uppercase tracking-wider mb-2">الهدف للزيارة القادمة</label>
                        <textarea name="goals" rows="3"
                            placeholder="مثال: نزول 2 كجم دهون، زيادة الكتلة العضلية 1 كجم..."
                            class="form-input resize-none"><?php echo e(old('goals')); ?></textarea>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-6">
                <div class="flex items-center gap-3 border-b border-gray-50 pb-3">
                    <span class="text-xl">🔒</span>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">ملاحظات الطبيب السرية</h4>
                        <p class="text-[10px] text-gray-400">ملاحظات خاصة بك لن تظهر في تقرير المريض</p>
                    </div>
                </div>
                <textarea name="notes" rows="3" placeholder="اكتب أي ملاحظات سرية هنا..."
                    class="form-input resize-none"><?php echo e(old('notes')); ?></textarea>
            </div>

            
            <div class="flex gap-3 pb-6">
                <a href="<?php echo e(route('nutrition.sessions.index', $patient)); ?>"
                    class="btn btn-secondary flex-1 text-center py-3">
                    إلغاء
                </a>
                <button type="submit" id="save-session-btn"
                    class="btn btn-primary flex-1 font-bold cursor-pointer flex items-center justify-center gap-2 py-3 shadow-md">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    حفظ النظام الغذائي والزيارة
                </button>
            </div>
        </form>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/nutrition/sessions/create.blade.php ENDPATH**/ ?>