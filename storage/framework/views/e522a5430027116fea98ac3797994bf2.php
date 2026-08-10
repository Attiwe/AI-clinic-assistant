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
     <?php $__env->slot('title', null, []); ?> إضافة موظف <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> إضافة موظف جديد <?php $__env->endSlot(); ?>

    <div class="card max-w-3xl mx-auto">
        <form method="POST" action="<?php echo e(route('staff.store')); ?>" class="p-6 space-y-8" x-data="staffForm()" id="staff-create-form">
            <?php echo csrf_field(); ?>

            
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-purple-500">👤</span>
                    البيانات الأساسية
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="form-label">اسم الموظف <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required class="form-input" placeholder="مثال: أحمد محمد">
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
                        <label for="email" class="form-label">البريد الإلكتروني <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required class="form-input" dir="ltr" placeholder="staff@clinic.com">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="phone" class="form-label">رقم الهاتف</label>
                        <input type="text" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" class="form-input" dir="ltr" placeholder="01xxxxxxxxx">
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
                        <label for="job_title" class="form-label">المسمى الوظيفي</label>
                        <input type="text" id="job_title" name="job_title" value="<?php echo e(old('job_title')); ?>" class="form-input" placeholder="مثال: سكرتارية">
                        <?php $__errorArgs = ['job_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="password" class="form-label">كلمة المرور <span class="text-red-500">*</span></label>
                        <input type="password" id="password" name="password" required class="form-input" dir="ltr" placeholder="6 أحرف على الأقل">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور <span class="text-red-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="form-input" dir="ltr" placeholder="أعد كتابة كلمة المرور">
                    </div>
                </div>
            </div>

            
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-blue-500">🏢</span>
                    الفرع / العيادة
                </h3>
                <div>
                    <label for="branch_id" class="form-label">اختر الفرع <span class="text-red-500">*</span></label>
                    <select id="branch_id" name="branch_id" required class="form-input">
                        <option value="">— اختر الفرع —</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($branch->id); ?>" <?php echo e(old('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                <?php echo e($branch->name); ?>

                                <?php if($branch->is_default): ?> (الفرع الرئيسي) <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="form-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <p class="text-xs text-gray-400 mt-1">الموظف سيكون مربوطاً بهذا الفرع فقط ولن يستطيع الوصول لبيانات فروع أخرى.</p>
                </div>
            </div>

            
            <div>
                <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-green-500">🔐</span>
                    الصلاحيات
                </h3>

                <input type="hidden" name="role_template" value="custom">

                
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">اختر الصلاحيات يدوياً:</p>
                        <div class="flex gap-2">
                            <button type="button" @click="selectAll()" class="text-xs text-blue-600 hover:underline cursor-pointer">تحديد الكل</button>
                            <span class="text-gray-300">|</span>
                            <button type="button" @click="deselectAll()" class="text-xs text-red-600 hover:underline cursor-pointer">إلغاء الكل</button>
                        </div>
                    </div>

                    <?php $__currentLoopData = $permissionGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupName => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-4">
                            <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                                <span><?php echo e($group['icon']); ?></span>
                                <?php echo e($groupName); ?>

                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <?php $__currentLoopData = $group['permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="<?php echo e($permission->value); ?>"
                                            <?php echo e(in_array($permission->value, old('permissions', [])) ? 'checked' : ''); ?>

                                            class="w-4 h-4 rounded text-purple-600 border-gray-300 focus:ring-purple-500/20"
                                            id="perm-<?php echo e($permission->value); ?>">
                                        <span class="text-sm text-gray-600"><?php echo e($permission->label()); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                <button type="submit" class="btn btn-primary px-8" id="staff-submit-btn">حفظ الموظف</button>
                <a href="<?php echo e(route('staff.index')); ?>" class="btn bg-gray-100 text-gray-600 hover:bg-gray-200 px-6">إلغاء</a>
            </div>
        </form>
    </div>

    <script>
        function staffForm() {
            return {
                selectAll() {
                    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = true);
                },
                deselectAll() {
                    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/staff/create.blade.php ENDPATH**/ ?>