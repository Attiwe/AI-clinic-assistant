<?php if (isset($component)) { $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d = $attributes; } ?>
<?php $component = App\View\Components\ServiceProviderLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-provider-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ServiceProviderLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> تعديل طلب فحص رقم #<?php echo e($request->id); ?> <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto space-y-6">
        
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('service-provider.requests.show', $request)); ?>" class="p-1 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <h2 class="text-lg font-bold text-slate-800">الرجوع لتفاصيل الطلب</h2>
        </div>

        <form method="POST" action="<?php echo e(route('service-provider.requests.update', $request)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="card space-y-6 bg-white border border-slate-100 p-6 rounded-2xl shadow-xs">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-indigo-600"></i> تعديل بيانات الطلب الطبي الوارد
                </h3>

                
                <div class="bg-amber-50 text-amber-800 border border-amber-100 p-4 rounded-xl text-xs flex gap-3 items-start leading-relaxed">
                    <span class="text-lg shrink-0">⚠️</span>
                    <div>
                        <p class="font-bold">تنبيه هام</p>
                        <p class="mt-0.5">تعديل بيانات الفحص أو الأعراض يغيرها في ملفات النظام للتأكد من دقة التقارير. يرجى التنسيق المسبق مع الطبيب المرسل (د. <?php echo e($request->doctor?->name); ?>) قبل إجراء تعديلات جوهرية.</p>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="md:col-span-2">
                        <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">الفحص المطلوب *</label>
                        <input type="text" id="title" name="title" required value="<?php echo e(old('title', $request->title)); ?>"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right">
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="priority" class="block text-xs font-bold text-slate-700 mb-1.5">الأولوية *</label>
                        <select id="priority" name="priority" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right cursor-pointer">
                            <option value="normal" <?php echo e(old('priority', $request->priority->value) === 'normal' ? 'selected' : ''); ?>>عادي</option>
                            <option value="urgent" <?php echo e(old('priority', $request->priority->value) === 'urgent' ? 'selected' : ''); ?>>عاجل</option>
                            <option value="emergency" <?php echo e(old('priority', $request->priority->value) === 'emergency' ? 'selected' : ''); ?>>طوارئ</option>
                        </select>
                        <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="body_part" class="block text-xs font-bold text-slate-700 mb-1.5">العضو / المنطقة</label>
                        <input type="text" id="body_part" name="body_part" value="<?php echo e(old('body_part', $request->body_part)); ?>"
                               placeholder="مثال: الصدر، الظهر، الركبة اليمنى..."
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right">
                        <?php $__errorArgs = ['body_part'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="md:col-span-2">
                        <label for="clinical_info" class="block text-xs font-bold text-slate-700 mb-1.5">التشخيص والأعراض السريرية</label>
                        <textarea id="clinical_info" name="clinical_info" rows="3"
                                  placeholder="أي بيانات إكلينيكية أو تشخيص مبدئي من الطبيب..."
                                  class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y"><?php echo e(old('clinical_info', $request->clinical_info)); ?></textarea>
                        <?php $__errorArgs = ['clinical_info'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="md:col-span-2">
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">توجيهات الطبيب المرسلة للمركز</label>
                        <textarea id="description" name="description" rows="3"
                                  placeholder="ملاحظات الطبيب بخصوص الفحص أو الصبغة أو التحضير..."
                                  class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y"><?php echo e(old('description', $request->description)); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1 font-bold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl text-sm shadow-md transition-all cursor-pointer">
                    💾 حفظ التعديلات
                </button>
                <a href="<?php echo e(route('service-provider.requests.show', $request)); ?>" class="btn btn-secondary py-3 px-6 rounded-2xl text-sm cursor-pointer">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $attributes = $__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__attributesOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d)): ?>
<?php $component = $__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d; ?>
<?php unset($__componentOriginal1065221d7c03c72e7a18df7e7ea2ff1d); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/requests/edit.blade.php ENDPATH**/ ?>