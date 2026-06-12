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
     <?php $__env->slot('title', null, []); ?> تعديل الفرع — <?php echo e($branch->name); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> تعديل بيانات الفرع <?php $__env->endSlot(); ?>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden animate-fadeIn">
            <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-l from-blue-50/40">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <span>⚙️</span>
                    تعديل: <?php echo e($branch->name); ?>

                </h2>
                <p class="text-sm text-gray-500 mt-0.5">تحديث معلومات الفرع وتعديل ساعات ومواعيد العمل</p>
            </div>

            <form method="POST" action="<?php echo e(route('branches.update', $branch)); ?>" enctype="multipart/form-data" class="p-8 space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div>
                    <label for="name" class="form-label font-bold text-gray-800">اسم الفرع أو العيادة <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="<?php echo e(old('name', $branch->name)); ?>"
                           class="form-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 focus:ring-red-100 focus:border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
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
                        <label for="specialty" class="form-label font-bold text-gray-800">التخصص الطبي</label>
                        <select id="specialty" name="specialty" class="form-input">
                            <option value="">— اختر التخصص —</option>
                            <?php $__currentLoopData = \App\Enums\SpecialtyType::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($spec->value); ?>"
                                    <?php echo e(old('specialty', $branch->specialty?->value) === $spec->value ? 'selected' : ''); ?>>
                                    <?php echo e($spec->icon()); ?> <?php echo e($spec->label()); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div>
                        <label for="phone" class="form-label font-bold text-gray-800">رقم الهاتف للفرع</label>
                        <input type="text" id="phone" name="phone" value="<?php echo e(old('phone', $branch->phone)); ?>"
                               class="form-input">
                    </div>
                </div>

                
                <div>
                    <label for="address" class="form-label font-bold text-gray-800">العنوان بالتفصيل</label>
                    <input type="text" id="address" name="address" value="<?php echo e(old('address', $branch->address)); ?>"
                           class="form-input">
                </div>

                
                <div x-data="{ photoPreview: null }">
                    <input type="file" id="logo" name="logo" accept="image/*" class="hidden" x-ref="photo"
                           x-on:change="
                                const file = $refs.photo.files[0];
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                           ">

                    <label class="form-label font-bold text-gray-800">شعار الفرع أو العيادة</label>

                    <div class="mt-2 flex items-center gap-4">
                        
                        <div class="relative w-20 h-20 rounded-2xl border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors flex items-center justify-center cursor-pointer overflow-hidden bg-gray-50/50 group"
                             @click="$refs.photo.click()">
                            
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <?php if($branch->logo): ?>
                                    <img src="<?php echo e(asset('storage/'.$branch->logo)); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="text-center p-2 flex flex-col items-center">
                                        <span class="text-[18px] text-gray-400 group-hover:scale-110 transition-transform">📷</span>
                                        <span class="text-[10px] text-gray-400 font-bold mt-1 group-hover:text-blue-500">اختر صورة</span>
                                    </div>
                                <?php endif; ?>
                            </template>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary btn-sm rounded-xl font-bold cursor-pointer" @click="$refs.photo.click()">
                                تغيير الشعار
                            </button>
                            <p class="text-xs text-gray-400 mt-1.5">JPG، PNG، WebP — حجم أقصى 2 ميجابايت</p>
                        </div>
                    </div>
                    <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="form-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="border-t border-gray-100 pt-6 mt-6" x-data="{ showHours: false }">
                    <button type="button" @click="showHours = !showHours" 
                            class="flex items-center justify-between w-full py-3.5 text-sm font-bold text-gray-800 border border-gray-200 rounded-xl px-4 hover:bg-gray-50/50 transition-all select-none cursor-pointer">
                        <span class="flex items-center gap-2">
                            <span>📅</span>
                            تعديل ساعات العمل الرسمية للفرع
                        </span>
                        <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="showHours ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="showHours" x-transition class="mt-4 space-y-3 bg-gray-50/55 p-4 rounded-2xl border border-gray-100/80">
                        <?php
                            $days = [
                                'saturday' => 'السبت',
                                'sunday' => 'الأحد',
                                'monday' => 'الاثنين',
                                'tuesday' => 'الثلاثاء',
                                'wednesday' => 'الأربعاء',
                                'thursday' => 'الخميس',
                                'friday' => 'الجمعة',
                            ];
                            $existingHours = old('working_hours', $branch->working_hours ?? [
                                'saturday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'sunday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'monday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'tuesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'wednesday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'thursday' => ['open' => '09:00', 'close' => '17:00', 'is_open' => true],
                                'friday' => ['open' => '', 'close' => '', 'is_open' => false],
                            ]);
                        ?>

                        <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $dayConfig = $existingHours[$key] ?? ['open' => '09:00', 'close' => '17:00', 'is_open' => false];
                                $isOpen = (bool)($dayConfig['is_open'] ?? false);
                            ?>
                            <div x-data="{ isOpen: <?php echo e($isOpen ? 'true' : 'false'); ?> }" 
                                 class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 bg-white rounded-xl border border-gray-150/65 gap-3 transition-shadow hover:shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="working_hours[<?php echo e($key); ?>][is_open]" value="1"
                                           x-model="isOpen" id="day-<?php echo e($key); ?>"
                                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 focus:ring-blue-500/20 cursor-pointer">
                                    <label for="day-<?php echo e($key); ?>" class="text-sm font-bold text-gray-800 cursor-pointer select-none"><?php echo e($label); ?></label>
                                </div>

                                <div class="flex flex-wrap items-center gap-2" x-show="isOpen" x-transition>
                                    <span class="text-xs text-gray-400">من</span>
                                    <input type="time" name="working_hours[<?php echo e($key); ?>][open]" value="<?php echo e($dayConfig['open'] ?? '09:00'); ?>"
                                           class="w-28 px-3 py-1.5 border border-gray-250 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 outline-none" dir="ltr">
                                    <span class="text-xs text-gray-400">إلى</span>
                                    <input type="time" name="working_hours[<?php echo e($key); ?>][close]" value="<?php echo e($dayConfig['close'] ?? '17:00'); ?>"
                                           class="w-28 px-3 py-1.5 border border-gray-250 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 outline-none" dir="ltr">
                                </div>
                                <div class="text-xs text-gray-400 italic" x-show="!isOpen">مغلق 💤</div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="flex items-center gap-3 p-4 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-4.5 h-4.5 text-blue-600 rounded border-gray-300 cursor-pointer"
                           <?php echo e(old('is_active', $branch->is_active) ? 'checked' : ''); ?>>
                    <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer select-none">
                        الفرع نشط ومفعّل لاستقبال المواعيد
                    </label>
                </div>

                
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-55">
                    <a href="<?php echo e(route('branches.index')); ?>"
                       class="w-full sm:w-auto px-4 py-2.5 text-center text-sm text-gray-400 hover:text-gray-700 font-bold transition-colors">
                        إلغاء
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto btn btn-primary rounded-xl px-6 py-2.5 font-bold cursor-pointer text-center"
                            id="update-branch-btn">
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/branches/edit.blade.php ENDPATH**/ ?>