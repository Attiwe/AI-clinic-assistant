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
     <?php $__env->slot('title', null, []); ?> إضافة جدول مواعيد دواء — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إضافة جدول مواعيد دواء وتذكيرات <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto p-4 md:p-6" x-data="medicationScheduleForm()">
        
        <div class="mb-6 flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shadow-inner shrink-0">
                    💊
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">إضافة جدول جرعات للمريض: <?php echo e($patient->name); ?></h2>
                    <p class="text-xs text-gray-500 mt-0.5">ضبط مواعيد الجرعات لتفعيل التنبيهات التلقائية للمريض</p>
                </div>
            </div>
            <a href="<?php echo e(route('patients.show', $patient)); ?>" class="px-4 py-2 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all flex items-center gap-1.5 shadow-sm">
                <span>◀ العودة لملف المريض</span>
            </a>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-bold mb-1">يرجى تصحيح الأخطاء التالية:</p>
                <ul class="list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('medication-schedules.store', $patient)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2">بيانات الدواء والروشتة</h3>

                
                <?php if($patient->prescriptions->isNotEmpty()): ?>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">ربط بروشتة سابقة (اختياري)</label>
                        <select name="prescription_id" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500" @change="fillFromPrescription($event.target.value)">
                            <option value="">-- بدون ربط بروشتة (دواء مستقل) --</option>
                            <?php $__currentLoopData = $patient->prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($rx->id); ?>" data-med="<?php echo e($rx->medication_name); ?>" data-dosage="<?php echo e($rx->dosage); ?>" data-instructions="<?php echo e($rx->instructions); ?>">
                                    <?php echo e($rx->medication_name); ?> (<?php echo e($rx->dosage); ?>) — تاريخ: <?php echo e($rx->prescription_date->format('Y-m-d')); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">اسم الدواء <span class="text-red-500">*</span></label>
                        <input type="text" name="medication_name" x-model="medicationName" required class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500" placeholder="مثال: بنادول 500 مجم">
                    </div>

                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">الجرعة</label>
                        <input type="text" name="dosage" x-model="dosage" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500" placeholder="مثال: قرص واحد">
                    </div>
                </div>

                
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">تعليمات وتوجيهات الاستخدام</label>
                    <textarea name="instructions" x-model="instructions" rows="2" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500" placeholder="مثال: بعد الأكل مع كوب ماء كبير، تجنب تناوله مع الشاي..."></textarea>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2">نظام التكرار والمواعيد</h3>

                
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">نظام التكرار <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <?php $__currentLoopData = $frequencyTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $freq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-all text-xs font-bold"
                                :class="frequencyType === '<?php echo e($freq->value); ?>' ? 'border-indigo-500 bg-indigo-50/50 text-indigo-900 shadow-sm' : 'border-gray-200 text-gray-600 hover:bg-gray-50'">
                                <input type="radio" name="frequency_type" value="<?php echo e($freq->value); ?>" x-model="frequencyType" class="text-indigo-600 focus:ring-indigo-500">
                                <span><?php echo e($freq->label()); ?></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div x-show="frequencyType === 'daily' || frequencyType === 'specific_days'" class="space-y-3">
                    <label class="block text-xs font-bold text-gray-700">أوقات الجرعات في اليوم</label>
                    <div class="flex flex-wrap gap-2 items-center">
                        <template x-for="(time, index) in doseTimes" :key="index">
                            <div class="flex items-center gap-1 bg-gray-100 px-3 py-1.5 rounded-xl border border-gray-200">
                                <input type="time" :name="'dose_times[]'" x-model="doseTimes[index]" class="bg-transparent border-none p-0 text-xs font-bold focus:ring-0">
                                <button type="button" @click="removeDoseTime(index)" class="text-gray-400 hover:text-red-500 text-base font-bold leading-none pr-1">×</button>
                            </div>
                        </template>
                        <button type="button" @click="addDoseTime()" class="px-3 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 text-xs font-bold hover:bg-indigo-100 transition-all">
                            + إضافة وقت جرعة
                        </button>
                    </div>
                </div>

                
                <div x-show="frequencyType === 'specific_days'" class="space-y-2">
                    <label class="block text-xs font-bold text-gray-700">الأيام المحددة في الأسبوع</label>
                    <div class="flex flex-wrap gap-2">
                        <?php
                            $days = [
                                'sat' => 'السبت',
                                'sun' => 'الأحد',
                                'mon' => 'الإثنين',
                                'tue' => 'الثلاثاء',
                                'wed' => 'الأربعاء',
                                'thu' => 'الخميس',
                                'fri' => 'الجمعة',
                            ];
                        ?>
                        <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-1.5 px-3 py-2 rounded-xl border text-xs cursor-pointer"
                                :class="specificDays.includes('<?php echo e($code); ?>') ? 'border-indigo-500 bg-indigo-50 text-indigo-900 font-bold' : 'border-gray-200 text-gray-600'">
                                <input type="checkbox" name="specific_days[]" value="<?php echo e($code); ?>" x-model="specificDays" class="rounded text-indigo-600 focus:ring-indigo-500">
                                <span><?php echo e($name); ?></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div x-show="frequencyType === 'every_n_hours'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">الفاصل الزمني بالساعات</label>
                        <input type="number" name="interval_hours" min="1" max="24" value="8" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">وقت أول جرعة في اليوم</label>
                        <input type="time" name="dose_times[]" value="08:00" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-gray-100 pt-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">تاريخ البدء <span class="text-red-500">*</span></label>
                        <input type="date" name="starts_at" value="<?php echo e(date('Y-m-d')); ?>" required class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">تاريخ الانتهاء (اختياري)</label>
                        <input type="date" name="ends_at" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">المنطقة الزمنية</label>
                        <select name="timezone" class="w-full text-sm rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Africa/Cairo" selected>القاهرة (UTC+2 / UTC+3)</option>
                            <option value="Asia/Riyadh">مكة المكرمة / الرياض (UTC+3)</option>
                            <option value="Asia/Dubai">دبي (UTC+4)</option>
                            <option value="UTC">توقيت جرينتش (UTC)</option>
                        </select>
                    </div>
                </div>

                
                <div class="pt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="auto_remind" value="1" checked class="rounded text-indigo-600 focus:ring-indigo-500">
                        <span class="text-xs font-bold text-gray-800">تفعيل إرسال التنبيهات التلقائية للمريض عند حلول موعد الجرعة</span>
                    </label>
                </div>
            </div>

            
            <div class="flex items-center justify-end gap-3">
                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all">
                    إلغاء
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-200 transition-all">
                    حفظ جدول الجرعات
                </button>
            </div>
        </form>
    </div>

    <script>
        function medicationScheduleForm() {
            return {
                medicationName: '',
                dosage: '',
                instructions: '',
                frequencyType: 'daily',
                doseTimes: ['08:00', '20:00'],
                specificDays: ['sat', 'sun', 'mon', 'tue', 'wed', 'thu', 'fri'],

                addDoseTime() {
                    this.doseTimes.push('12:00');
                },

                removeDoseTime(index) {
                    if (this.doseTimes.length > 1) {
                        this.doseTimes.splice(index, 1);
                    }
                },

                fillFromPrescription(rxId) {
                    if (!rxId) return;
                    const select = document.querySelector('select[name="prescription_id"]');
                    const option = select.querySelector(`option[value="${rxId}"]`);
                    if (option) {
                        this.medicationName = option.getAttribute('data-med') || '';
                        this.dosage = option.getAttribute('data-dosage') || '';
                        this.instructions = option.getAttribute('data-instructions') || '';
                    }
                }
            };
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/medication-schedules/create.blade.php ENDPATH**/ ?>