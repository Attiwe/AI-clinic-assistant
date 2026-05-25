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
     <?php $__env->slot('title', null, []); ?> إضافة مريض جديد <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إضافة مريض جديد <?php $__env->endSlot(); ?>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="<?php echo e(route('patients.store')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الأساسية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">اسم المريض *</label>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required class="form-input">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم الهاتف (واتساب) *</label>
                        <input type="text" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" required class="form-input text-right" dir="ltr" placeholder="01...">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="age" class="form-label">العمر</label>
                        <input type="number" id="age" name="age" value="<?php echo e(old('age')); ?>" class="form-input" min="1" max="150">
                        <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="gender" class="form-label">الجنس</label>
                        <select id="gender" name="gender" class="form-input">
                            <option value="">-- اختر --</option>
                            <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>>ذكر</option>
                            <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>>أنثى</option>
                        </select>
                        <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <!-- Medical Info -->
            <div class="pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">التاريخ المرضي المبدئي</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="form-label">أمراض مزمنة (مفصولة بفاصلة إن وجدت)</label>
                        <input type="text" name="conditions[0][value]" class="form-input" placeholder="مثل: السكري، ضغط الدم">
                        <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                    </div>
                    <div>
                        <label class="form-label">حساسية ضد أدوية معينة؟</label>
                        <input type="text" name="medical_info[allergies][]" class="form-input" placeholder="مثل: بنسلين">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ وإضافة المريض</button>
                <a href="<?php echo e(route('patients.index')); ?>" class="btn btn-secondary">إلغاء</a>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/create.blade.php ENDPATH**/ ?>