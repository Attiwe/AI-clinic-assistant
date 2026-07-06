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
     <?php $__env->slot('header', null, []); ?> إعدادات تشغيل المركز <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto">
        <form method="POST" action="<?php echo e(route('service-provider.settings.update')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="card space-y-6">
                <h3 class="font-bold text-slate-900 border-b pb-3 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-indigo-600"></i> خيارات التشغيل
                </h3>

                
                <div class="space-y-4">
                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="auto_accept" id="auto_accept" value="1" 
                               <?php echo e(($provider->details['auto_accept'] ?? false) ? 'checked' : ''); ?>

                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="auto_accept" class="text-xs font-bold text-slate-800 block cursor-pointer">الموافقة التلقائية على الطلبات الواردة</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">تفعيل هذا الخيار سيقوم بتحويل حالة الطلب تلقائياً إلى "تم الاستلام" بمجرد إرساله من الطبيب دون الحاجة للنقر اليدوي.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="notify_email" id="notify_email" value="1" 
                               <?php echo e(($provider->details['notify_email'] ?? false) ? 'checked' : ''); ?>

                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="notify_email" class="text-xs font-bold text-slate-800 block cursor-pointer">استقبال تنبيهات البريد الإلكتروني</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">أرسل إشعار بريد إلكتروني تلقائي لعنوان المركز عند ورود طلبات فحوصات جديدة من العيادات.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100/80">
                        <input type="checkbox" name="notify_whatsapp" id="notify_whatsapp" value="1" 
                               <?php echo e(($provider->details['notify_whatsapp'] ?? false) ? 'checked' : ''); ?>

                               class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <label for="notify_whatsapp" class="text-xs font-bold text-slate-800 block cursor-pointer">استقبال تنبيهات واتساب</label>
                            <p class="text-[10px] text-slate-400 mt-1 leading-normal">أرسل إشعار واتساب تلقائي لرقم المركز عند وجود أي طلبات فحص معلقة.</p>
                        </div>
                    </div>
                </div>

                
                <div class="pt-2">
                    <label for="notes" class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات تشغيلية للمركز (تظهر للأطباء)</label>
                    <textarea id="notes" name="notes" rows="4" 
                              placeholder="مثال: مواعيد عمل المركز من 9 صباحاً لـ 10 مساءً، تتوفر أشعة الرنين المغناطيسي بفرع المهندسين فقط..." 
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all bg-white text-right resize-y"><?php echo e($provider->details['notes'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl text-sm shadow-md transition-all">
                    💾 حفظ إعدادات التشغيل
                </button>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-provider/settings/index.blade.php ENDPATH**/ ?>