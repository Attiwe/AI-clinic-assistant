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
     <?php $__env->slot('title', null, []); ?> تعديل بيانات المريض - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل بيانات المريض: <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

    <div class="card max-w-4xl mx-auto">
        <form method="POST" action="<?php echo e(route('patients.update', $patient)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الأساسية</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">اسم المريض *</label>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name', $patient->name)); ?>" required class="form-input">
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
                        <input type="text" id="phone" name="phone" value="<?php echo e(old('phone', $patient->phone)); ?>" required class="form-input text-right" dir="ltr" placeholder="01...">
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
                        <input type="number" id="age" name="age" value="<?php echo e(old('age', $patient->age)); ?>" class="form-input" min="1" max="150">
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
                            <option value="male" <?php echo e(old('gender', $patient->gender) == 'male' ? 'selected' : ''); ?>>ذكر</option>
                            <option value="female" <?php echo e(old('gender', $patient->gender) == 'female' ? 'selected' : ''); ?>>أنثى</option>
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
                    <div>
                        <label for="blood_type" class="form-label">فصيلة الدم</label>
                        <select id="blood_type" name="blood_type" class="form-input" dir="ltr">
                            <option value="">-- اختر --</option>
                            <?php $__currentLoopData = ['A+','A-','B+','B-','AB+','AB-','O+','O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bt); ?>" <?php echo e(old('blood_type', $patient->blood_type) == $bt ? 'selected' : ''); ?>><?php echo e($bt); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label for="national_id" class="form-label">الرقم القومي</label>
                        <input type="text" id="national_id" name="national_id" value="<?php echo e(old('national_id', $patient->national_id)); ?>" class="form-input" dir="ltr" maxlength="14">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">معلومات الاتصال</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="address" class="form-label">العنوان</label>
                        <input type="text" id="address" name="address" value="<?php echo e(old('address', $patient->address)); ?>" class="form-input">
                    </div>
                    <div>
                        <label for="emergency_contact_name" class="form-label">اسم شخص للطوارئ</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="<?php echo e(old('emergency_contact_name', $patient->emergency_contact_name)); ?>" class="form-input">
                    </div>
                    <div>
                        <label for="emergency_contact_phone" class="form-label">هاتف الطوارئ</label>
                        <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" value="<?php echo e(old('emergency_contact_phone', $patient->emergency_contact_phone)); ?>" class="form-input" dir="ltr">
                    </div>
                    <div>
                        <label for="notes" class="form-label">ملاحظات</label>
                        <textarea id="notes" name="notes" class="form-input" rows="2"><?php echo e(old('notes', $patient->notes)); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">التاريخ المرضي</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="form-label">الأمراض المزمنة (مفصولة بفاصلة)</label>
                        <input type="text" name="conditions[0][value]" class="form-input" placeholder="مثل: السكري، ضغط الدم"
                            value="<?php echo e(old('conditions.0.value', $patient->conditions->where('type', 'chronic_disease')->pluck('value')->implode('، '))); ?>">
                        <input type="hidden" name="conditions[0][type]" value="chronic_disease">
                    </div>
                    <div>
                        <label class="form-label">الحساسية</label>
                        <?php $existingAllergies = $patient->medicalInfo?->allergies ?? []; ?>
                        <input type="text" name="medical_info[allergies][]" class="form-input" placeholder="مثل: بنسلين"
                            value="<?php echo e(old('medical_info.allergies.0', is_array($existingAllergies) ? implode('، ', $existingAllergies) : $existingAllergies)); ?>">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ التعديلات</button>
                <a href="<?php echo e(route('patients.show', $patient)); ?>" class="btn btn-secondary">إلغاء</a>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/edit.blade.php ENDPATH**/ ?>