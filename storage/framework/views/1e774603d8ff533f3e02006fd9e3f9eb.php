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
     <?php $__env->slot('title', null, []); ?> تعديل الموعد <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل بيانات الموعد <?php $__env->endSlot(); ?>

    <div class="card max-w-3xl mx-auto">
        <form method="POST" action="<?php echo e(route('appointments.update', $appointment)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label for="patient_id" class="form-label">المريض *</label>
                <select id="patient_id" name="patient_id" required class="form-input">
                    <option value="">-- اختر المريض --</option>
                    <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($patient->id); ?>" <?php echo e(old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : ''); ?>>
                            <?php echo e($patient->name); ?> - <?php echo e($patient->phone); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="appointment_date" class="form-label">تاريخ الموعد *</label>
                    <input type="date" id="appointment_date" name="appointment_date" value="<?php echo e(old('appointment_date', $appointment->appointment_date->format('Y-m-d'))); ?>" min="<?php echo e(date('Y-m-d')); ?>" required class="form-input" dir="ltr">
                    <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="appointment_time" class="form-label">وقت الموعد *</label>
                    <input type="time" id="appointment_time" name="appointment_time" value="<?php echo e(old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i'))); ?>" required class="form-input" dir="ltr">
                    <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label for="type" class="form-label">نوع الزيارة *</label>
                <select id="type" name="type" required class="form-input">
                    <option value="first_visit" <?php echo e(old('type', $appointment->type) == 'first_visit' ? 'selected' : ''); ?>>كشف جديد (زيارة أولى)</option>
                    <option value="follow_up" <?php echo e(old('type', $appointment->type) == 'follow_up' ? 'selected' : ''); ?>>متابعة طبية (إعادة)</option>
                    <option value="emergency" <?php echo e(old('type', $appointment->type) == 'emergency' ? 'selected' : ''); ?>>حالة طارئة</option>
                    <option value="routine_check" <?php echo e(old('type', $appointment->type) == 'routine_check' ? 'selected' : ''); ?>>فحص دوري</option>
                </select>
                <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="chief_complaint" class="form-label">الشكوى الرئيسية</label>
                <input type="text" id="chief_complaint" name="chief_complaint" value="<?php echo e(old('chief_complaint', $appointment->chief_complaint)); ?>" class="form-input" placeholder="مثال: ألم في البطن، ارتفاع درجة الحرارة...">
                <?php $__errorArgs = ['chief_complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="btn btn-primary px-8">حفظ التغييرات</button>
                <a href="<?php echo e(route('appointments.show', $appointment)); ?>" class="btn btn-secondary">إلغاء</a>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/appointments/edit.blade.php ENDPATH**/ ?>