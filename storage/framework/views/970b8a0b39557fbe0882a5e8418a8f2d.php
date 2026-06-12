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
     <?php $__env->slot('title', null, []); ?> بدء حالة تقويم جديدة <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        بدء حالة تقويم جديدة
     <?php $__env->endSlot(); ?>

    
    <div class="max-w-3xl mx-auto mb-6">
        <div class="card bg-gradient-to-br from-white to-slate-55/40 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">بدء حالة تقويم جديدة للمريض</h2>
                    <p class="text-gray-500 mt-1 text-xs sm:text-sm font-semibold">تسجيل بيانات التقويم الطبي والاتفاق المالي المبدئي</p>
                </div>
                <a href="<?php echo e(route('ortho.cases.index')); ?>" class="btn btn-secondary font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto whitespace-nowrap">
                    ← العودة للقائمة
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto">
        <form action="<?php echo e(route('ortho.cases.store')); ?>" method="POST" class="card space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Patient Selection -->
            <div>
                <label for="patient_id" class="block text-sm font-bold text-gray-700 mb-2">اختر المريض <span class="text-red-500">*</span></label>
                <?php if($selectedPatient): ?>
                    <input type="hidden" name="patient_id" value="<?php echo e($selectedPatient->id); ?>">
                    <div class="w-full bg-blue-50/50 border border-blue-200 text-blue-900 rounded-xl px-4 py-3 text-sm font-bold flex items-center justify-between">
                        <span>👤 <?php echo e($selectedPatient->name); ?> (الهاتف: <?php echo e($selectedPatient->phone); ?>)</span>
                        <a href="<?php echo e(route('ortho.cases.create')); ?>" class="text-xs text-blue-600 hover:underline">تغيير المريض</a>
                    </div>
                <?php else: ?>
                    <select name="patient_id" id="patient_id" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                        <option value="">-- اختر مريضاً من القائمة --</option>
                        <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($patient->id); ?>" <?php echo e(old('patient_id') == $patient->id ? 'selected' : ''); ?>>
                                <?php echo e($patient->name); ?> (<?php echo e($patient->phone); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php endif; ?>
                <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Brace Type Selector -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">نوع التقويم <span class="text-red-500">*</span></label>
                <input type="hidden" name="brace_type" id="brace_type" value="<?php echo e(old('brace_type', 'metal')); ?>">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" id="brace-selector">
                    <?php $__currentLoopData = $braceTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" data-value="<?php echo e($type->value); ?>"
                            class="brace-btn flex flex-col items-center justify-center p-4 rounded-xl border-2 border-gray-200 bg-white hover:border-blue-300 hover:bg-blue-50/10 transition-all text-center cursor-pointer">
                            <span class="text-2xl mb-1">
                                <?php if($type->value === 'metal'): ?> 😬
                                <?php elseif($type->value === 'ceramic'): ?> 💎
                                <?php else: ?> ✨
                                <?php endif; ?>
                            </span>
                            <span class="text-xs font-bold text-gray-700"><?php echo e($type->label()); ?></span>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['brace_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Case Status -->
            <div>
                <label for="status" class="block text-sm font-bold text-gray-700 mb-2">حالة التقويم الحالية <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($stat->value); ?>" <?php echo e(old('status', 'active') === $stat->value ? 'selected' : ''); ?>>
                            <?php echo e($stat->label()); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Dates and Duration -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ البدء / تركيب التقويم <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" id="start_date" value="<?php echo e(old('start_date', date('Y-m-d'))); ?>" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all" dir="ltr">
                    <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Duration -->
                <div>
                    <label for="estimated_duration_months" class="block text-sm font-bold text-gray-700 mb-2">المدة المقدرة للعلاج (بالأشهر) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimated_duration_months" id="estimated_duration_months" value="<?php echo e(old('estimated_duration_months', 12)); ?>" required min="1" max="120"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <?php $__errorArgs = ['estimated_duration_months'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Financial Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50/50 p-4 rounded-xl border border-gray-100">
                <!-- Total Amount -->
                <div>
                    <label for="total_amount" class="block text-sm font-bold text-gray-700 mb-2">إجمالي تكلفة علاج التقويم (ج.م) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" value="<?php echo e(old('total_amount')); ?>" required min="0" placeholder="مثال: 15000"
                        class="w-full bg-white rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <?php $__errorArgs = ['total_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Down payment -->
                <div>
                    <label for="paid_amount" class="block text-sm font-bold text-gray-700 mb-2">الدفعة المقدمة المدفوعة فوراً (ج.م)</label>
                    <input type="number" step="0.01" name="paid_amount" id="paid_amount" value="<?php echo e(old('paid_amount', 0)); ?>" min="0" placeholder="اتركه 0 إذا لم يدفع شيئاً"
                        class="w-full bg-white rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                    <?php $__errorArgs = ['paid_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">ملاحظات الطبيب وتفاصيل خطة العلاج</label>
                <textarea name="notes" id="notes" rows="4" placeholder="اكتب الملاحظات التشخيصية أو تفاصيل الأقساط المتفق عليها..."
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all resize-y"><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <hr class="border-gray-100">

            <!-- Submit buttons -->
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary flex-1 py-3 justify-center shadow-md cursor-pointer">
                    💾 حفظ وبدء حالة التقويم
                </button>
                <a href="<?php echo e(route('ortho.cases.index')); ?>" class="btn btn-secondary py-3 px-6 justify-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeInput = document.getElementById('brace_type');
            const btns = document.querySelectorAll('.brace-btn');

            function selectType(value) {
                typeInput.value = value;
                btns.forEach(btn => {
                    if (btn.dataset.value === value) {
                        btn.classList.remove('border-gray-200', 'bg-white');
                        btn.classList.add('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                    } else {
                        btn.classList.remove('border-blue-500', 'bg-blue-50/20', 'ring-4', 'ring-blue-100/50');
                        btn.classList.add('border-gray-200', 'bg-white');
                    }
                });
            }

            btns.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectType(btn.dataset.value);
                });
            });

            selectType(typeInput.value || 'metal');
        });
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/orthodontics/cases/create.blade.php ENDPATH**/ ?>