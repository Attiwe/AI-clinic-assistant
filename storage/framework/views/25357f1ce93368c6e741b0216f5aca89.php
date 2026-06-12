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
     <?php $__env->slot('title', null, []); ?> تعديل بيانات الدواء <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل بيانات الدواء <?php $__env->endSlot(); ?>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden animate-fadeIn">
            <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-l from-blue-50/40">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span>✏️</span>
                    تعديل بيانات الدواء: <?php echo e($clinicMedicine->name); ?>

                </h2>
                <p class="text-sm text-gray-500 mt-0.5">قم بتحديث معلومات الدواء ومستويات المخزون الحالية</p>
            </div>

            <form method="POST" action="<?php echo e(route('clinic-medicines.update', $clinicMedicine)); ?>" enctype="multipart/form-data" class="p-8 space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <?php if($errors->any()): ?>
                    <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="text-xs text-rose-600 font-bold flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> <?php echo e($error); ?>

                            </p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                
                <div>
                    <label for="name" class="form-label font-bold text-gray-800">اسم الدواء <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="<?php echo e(old('name', $clinicMedicine->name)); ?>" required
                           class="form-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="مثال: باراسيتامول 500 مجم">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    
                    <div>
                        <label for="barcode" class="form-label font-bold text-gray-800">الباركود / الكود</label>
                        <input type="text" id="barcode" name="barcode" value="<?php echo e(old('barcode', $clinicMedicine->barcode)); ?>"
                               class="form-input font-mono"
                               placeholder="مثال: 6281058108015">
                        <?php $__errorArgs = ['barcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="unit" class="form-label font-bold text-gray-800">وحدة القياس <span class="text-red-500">*</span></label>
                        <select id="unit" name="unit" required class="form-input">
                            <?php $__currentLoopData = ['علبة', 'شريط', 'حبة', 'كبسولة', 'أمبول', 'كيس', 'مل', 'جرام']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($u); ?>" <?php echo e(old('unit', $clinicMedicine->unit) === $u ? 'selected' : ''); ?>><?php echo e($u); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    
                    <div>
                        <label for="purchase_price" class="form-label font-bold text-gray-800">سعر الشراء (ج.م) <span class="text-red-500">*</span></label>
                        <input type="number" id="purchase_price" name="purchase_price" value="<?php echo e(old('purchase_price', $clinicMedicine->purchase_price)); ?>" required min="0" step="0.01"
                               class="form-input">
                        <?php $__errorArgs = ['purchase_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="selling_price" class="form-label font-bold text-gray-800">سعر البيع (ج.م) <span class="text-red-500">*</span></label>
                        <input type="number" id="selling_price" name="selling_price" value="<?php echo e(old('selling_price', $clinicMedicine->selling_price)); ?>" required min="0" step="0.01"
                               class="form-input">
                        <?php $__errorArgs = ['selling_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="stock_quantity" class="form-label font-bold text-gray-800">الكمية المتاحة <span class="text-red-500">*</span></label>
                        <input type="number" id="stock_quantity" name="stock_quantity" value="<?php echo e(old('stock_quantity', $clinicMedicine->stock_quantity)); ?>" required min="0"
                               class="form-input">
                        <?php $__errorArgs = ['stock_quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div>
                    <label for="low_stock_threshold" class="form-label font-bold text-gray-800">حد التنبيه (مخزون منخفض)</label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="<?php echo e(old('low_stock_threshold', $clinicMedicine->low_stock_threshold)); ?>" min="0"
                           class="form-input" placeholder="سيتم التنبيه عندما يقل المخزون عن هذا الحد">
                    <?php $__errorArgs = ['low_stock_threshold'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="description" class="form-label font-bold text-gray-800">وصف / ملاحظات</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-input resize-none"
                              placeholder="اكتب أي ملاحظات إضافية عن الدواء..."><?php echo e(old('description', $clinicMedicine->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div x-data="{ photoPreview: null }">
                    <input type="file" id="image" name="image" accept="image/*" class="hidden" x-ref="photo"
                           x-on:change="
                                const file = $refs.photo.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                           ">

                    <label class="form-label font-bold text-gray-800">تحديث صورة الدواء (اختياري)</label>

                    <div class="mt-2 flex items-center gap-4">
                        
                        <div class="relative w-20 h-20 rounded-2xl border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors flex items-center justify-center cursor-pointer overflow-hidden bg-gray-50/50 group"
                             @click="$refs.photo.click()">
                            
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <?php if($clinicMedicine->image_path): ?>
                                    <img src="<?php echo e(asset('storage/' . $clinicMedicine->image_path)); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="text-center p-2 flex flex-col items-center">
                                        <span class="text-[18px] text-gray-400 group-hover:scale-110 transition-transform">📷</span>
                                        <span class="text-[10px] text-gray-400 font-bold mt-1 group-hover:text-blue-500">تغيير الصورة</span>
                                    </div>
                                <?php endif; ?>
                            </template>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary btn-sm rounded-xl font-bold cursor-pointer" @click="$refs.photo.click()">
                                تصفح الجهاز
                            </button>
                            <p class="text-xs text-gray-400 mt-1.5">JPG، PNG، WebP — حجم أقصى 2 ميجابايت</p>
                        </div>
                    </div>
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="flex items-center gap-3 p-4 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 cursor-pointer"
                           <?php echo e(old('is_active', $clinicMedicine->is_active) ? 'checked' : ''); ?>>
                    <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer select-none">
                        الدواء نشط وجاهز للبيع في الفواتير
                    </label>
                </div>

                
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-55">
                    <a href="<?php echo e(route('clinic-medicines.index')); ?>"
                       class="w-full sm:w-auto px-4 py-2.5 text-center text-sm text-gray-400 hover:text-gray-700 font-bold transition-colors">
                        إلغاء
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto btn btn-primary rounded-xl px-6 py-2.5 font-bold cursor-pointer text-center"
                            id="save-medicine-btn">
                        حفظ التغييرات
                    </button>
                </div>
            </form>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/clinic-medicines/edit.blade.php ENDPATH**/ ?>