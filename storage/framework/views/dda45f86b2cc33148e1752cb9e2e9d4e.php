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
     <?php $__env->slot('title', null, []); ?> ملف المريض - <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <?php echo e(__('ملف المريض - ') . $patient->name); ?>

     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

        <!-- Right Column: Patient Profile Header, Info & Medical History -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Badge 1 & Badge 2: Patient Header & Quick Action Buttons Card -->
            <div class="card bg-white border border-gray-200/90 shadow-sm rounded-2xl p-5 space-y-4">
                <div class="border-b border-gray-100 pb-3">
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex flex-wrap items-center gap-2">
                        <span><?php echo e($patient->name); ?></span>
                        <?php if($patient->is_flagged): ?>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                <svg class="w-3.5 h-3.5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z"
                                        clip-rule="evenodd" />
                                </svg>
                                حالة حرجة
                            </span>
                        <?php endif; ?>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1 font-semibold dir-rtl">
                        رقم الملف: <span class="font-mono text-gray-700">#<?php echo e($patient->id); ?></span> | الرقم القومي / الهاتف: <span class="font-mono text-gray-700" dir="ltr"><?php echo e($patient->phone); ?></span>
                    </p>
                </div>

                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <button type="button" @click="$dispatch('open-booking-modal', { patientId: '<?php echo e($patient->id); ?>' })"
                        class="btn bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap cursor-pointer">
                        <span>📅</span> حجز موعد
                    </button>

                    <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                        class="btn bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap">
                        <span>✏️</span> تعديل البيانات
                    </a>

                    <a href="#appointments-section"
                        class="btn bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap">
                        <span>👁️</span> عرض الزيارات
                    </a>

                    <form action="<?php echo e(route('patients.destroy', $patient)); ?>" method="POST" class="w-full">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="button"
                            onclick="openDeleteModal(this.closest('form'), 'أرشفة المريض', 'هل أنت متأكد من نقل ملف المريض «<?php echo e($patient->name); ?>» إلى الأرشيف؟ سيتم حفظ كافة سجلاته الطبية وبياناته للرجوع إليها لاحقاً.')"
                            class="btn bg-gray-50 text-gray-700 hover:bg-gray-100 border border-gray-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap w-full cursor-pointer">
                            <span>📦</span> الملف الأرشيفي
                        </button>
                    </form>

                    <?php if($patient->is_flagged): ?>
                        <form action="<?php echo e(route('patients.unflag', $patient)); ?>" method="POST" class="w-full">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="btn bg-red-50 text-red-700 hover:bg-red-100 border border-red-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap w-full">
                                <span>إلغاء التنبيه</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="<?php echo e(route('patients.flag', $patient)); ?>" method="POST" class="w-full"
                            onsubmit="return (reason = prompt('سبب المتابعة الحرجة:')) ? (this.querySelector('input[name=reason]').value = reason) : false;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="reason" value="متابعة دقيقة">
                            <button type="submit"
                                class="btn bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/60 text-xs font-bold py-2 px-2.5 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs whitespace-nowrap w-full">
                                <span>🔄</span> إحالة نشطة
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Basic Info -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">المعلومات الشخصية</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-gray-500">العمر:</span> <span
                            class="font-medium text-gray-900"><?php echo e($patient->age ?? '-'); ?> سنة</span></li>
                    <li class="flex justify-between"><span class="text-gray-500">الجنس:</span> <span
                            class="font-medium text-gray-900"><?php echo e($patient->gender === 'male' ? 'ذكر' : 'أنثى'); ?></span>
                    </li>
                    <li class="flex justify-between"><span class="text-gray-500">فصيلة الدم:</span> <span
                            class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded"
                            dir="ltr"><?php echo e($patient->blood_type ?? '-'); ?></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">رقم الهاتف:</span> <span
                            class="font-medium text-gray-900" dir="ltr"><?php echo e($patient->phone); ?></span></li>
                    <?php if($patient->referred_by_doctor): ?>
                    <li class="flex justify-between"><span class="text-gray-500">الطبيب المرشِح:</span> <span
                            class="font-medium text-indigo-700"><?php echo e($patient->referred_by_doctor); ?></span></li>
                    <?php endif; ?>
                </ul>

                <?php if($patient->appointments->isNotEmpty()): ?>
                    <?php $latestApt = $patient->appointments->first(); ?>
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <a href="<?php echo e(route('appointments.show', $latestApt)); ?>"
                            class="btn btn-primary w-full text-xs font-bold py-2.5 flex items-center justify-center gap-1.5 shadow-sm">
                            📅 الذهاب للموعد الحالي والروشتة
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Patient Portal Card -->
            <div class="card border-sky-100 bg-gradient-to-br from-white to-sky-50/20">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-lg">🌐</span>
                    بوابة المريض الرقمية
                </h3>
                <?php if($patient->portal_token): ?>
                    <?php
                        $portalUrl = route('patient-portal.show', $patient->portal_token);
                        
                        $whatsappText = "مرحباً يا " . $patient->name . "،\n\n";
                        $whatsappText .= "هذا هو رابط ملفك الطبي الآمن (بوابة المريض الرقمية) الخاص بك:\n";
                        $whatsappText .= $portalUrl . "\n\n";
                        $whatsappText .= "يمكنك من خلال البوابة:\n";
                        $whatsappText .= "• مراجعة تاريخك الطبي والروشتات 📝\n";
                        $whatsappText .= "• رفع صور الأشعة والتحاليل والملفات الطبية 📤\n";
                        $whatsappText .= "• التحدث مباشرة مع المساعد الطبي الذكي للعيادة للاستفسارات 🤖\n\n";
                        $whatsappText .= "مع تمنياتنا لك بالشفاء العاجل! 🌸";

                        $encodedWhatsappText = rawurlencode($whatsappText);
                        
                        $rawPhone = preg_replace('/[^0-9]/', '', $patient->phone);
                        if (str_starts_with($rawPhone, '00')) {
                            $rawPhone = substr($rawPhone, 2);
                        }
                        if (str_starts_with($rawPhone, '0') && strlen($rawPhone) === 11) {
                            $rawPhone = '2' . $rawPhone;
                        } elseif (!str_starts_with($rawPhone, '2') && strlen($rawPhone) === 10) {
                            $rawPhone = '20' . $rawPhone;
                        }
                        $waPhone = $rawPhone;
                    ?>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-500">حالة البوابة:</span>
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                نشطة
                            </span>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 block mb-1">رابط الملف الطبي الآمن:</label>
                            <input type="text" readonly value="<?php echo e(route('patient-portal.show', $patient->portal_token)); ?>"
                                id="portalLinkInput"
                                class="w-full text-[11px] p-2 bg-gray-50 border rounded text-left font-mono" dir="ltr">
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            <button onclick="copyPortalLink()"
                                class="btn btn-secondary text-xs py-2 flex items-center justify-center gap-1 font-bold">
                                📋 نسخ الرابط
                            </button>
                            <a href="<?php echo e(route('patient-portal.show', $patient->portal_token)); ?>" target="_blank"
                                class="btn btn-secondary text-xs py-2 flex items-center justify-center gap-1 font-bold text-blue-600 border-blue-100">
                                🔗 فتح البوابة
                            </a>
                        </div>
                        <a href="https://wa.me/<?php echo e($waPhone); ?>?text=<?php echo e($encodedWhatsappText); ?>" target="_blank"
                            class="w-full btn bg-emerald-600 hover:bg-emerald-700 text-white text-xs py-2.5 flex items-center justify-center gap-1.5 font-bold rounded-xl shadow-md shadow-emerald-600/10 transition-all cursor-pointer">
                            📲 إرسال الرابط عبر واتساب
                        </a>
                        <div class="pt-3 border-t border-gray-100 flex flex-col gap-1.5">
                            <form action="<?php echo e(route('patients.portal-link.revoke', $patient)); ?>" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من إلغاء تفعيل رابط البوابة؟ لن يتمكن المريض من الدخول للملف الطبي.');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                    class="btn btn-secondary text-xs text-red-600 hover:text-red-750 border-red-200 hover:bg-red-50 w-full py-2 flex items-center justify-center gap-1 font-bold cursor-pointer">
                                    🔒 إلغاء تفعيل البوابة
                                </button>
                            </form>
                            <form action="<?php echo e(route('patients.portal-link.generate', $patient)); ?>" method="POST"
                                onsubmit="return confirm('تجديد الرابط سيؤدي إلى إلغاء صلاحية الرابط القديم. هل تريد الاستمرار؟');">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="btn btn-secondary text-xs text-blue-600 hover:text-blue-900 w-full py-2 flex items-center justify-center gap-1 font-bold cursor-pointer">
                                    🔄 تجديد الرابط (تغيير الرمز)
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="space-y-3 text-center py-2">
                        <div class="flex justify-between items-center text-xs mb-1">
                            <span class="text-gray-500">حالة البوابة:</span>
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                غير نشطة
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed text-right">
                            بوابة المريض الرقمية تتيح له مراجعة تاريخه الطبي، والروشتات، ورفع الأشعة/التحاليل، والتواصل
                            الآمن مع المساعد الطبي الذكي.
                        </p>
                        <form action="<?php echo e(route('patients.portal-link.generate', $patient)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="btn btn-primary w-full text-xs font-bold py-2.5 flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                                🚀 تفعيل البوابة وإنشاء الرابط
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <script>
                function copyPortalLink() {
                    var copyText = document.getElementById("portalLinkInput");
                    if (copyText) {
                        copyText.select();
                        copyText.setSelectionRange(0, 99999);
                        navigator.clipboard.writeText(copyText.value);
                        alert("تم نسخ رابط بوابة المريض بنجاح!");
                    }
                }
            </script>

            <!-- Medical Summary (AI/Conditions) -->
            <div class="card bg-blue-50/50 border-blue-100">
                <h3 class="font-bold text-blue-900 border-b border-blue-200 pb-2 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    التاريخ المرضي
                </h3>

                <div class="space-y-4">
                    <?php
                        $mi = $patient->medicalInfo;
                        $chronicDiseases = $patient->all_chronic_diseases;
                        $allergies = $patient->all_allergies;
                        $currentBranchSpecialty = app(\App\Support\CurrentBranch::class)->branch()?->specialty;
                    ?>

                    
                    <?php if(count($chronicDiseases) > 0): ?>
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-2">الأمراض
                                المزمنة / الحالات</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $chronicDiseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-white border border-gray-200 text-gray-800 text-xs px-2.5 py-1 rounded shadow-sm font-semibold">
                                        <?php echo e($disease); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if(count($allergies) > 0): ?>
                        <div>
                            <span class="text-xs font-bold text-red-500 uppercase tracking-wider block mb-2">الحساسية
                                المفرطة</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-red-50 border border-red-100 text-red-700 text-xs px-2.5 py-1 rounded font-bold shadow-sm">
                                        <?php echo e($allergy); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($mi && !empty($mi->current_medications)): ?>
                        <div>
                            <span class="text-xs font-bold text-purple-600 uppercase tracking-wider block mb-2">💊 الأدوية
                                الحالية</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $mi->current_medications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-purple-50 border border-purple-100 text-purple-800 text-xs px-2.5 py-1 rounded font-semibold shadow-sm"><?php echo e($med); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($mi && !empty($mi->previous_surgeries)): ?>
                        <div>
                            <span class="text-xs font-bold text-orange-600 uppercase tracking-wider block mb-2">🏥 عمليات
                                سابقة</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $mi->previous_surgeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $surgery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span
                                        class="bg-orange-50 border border-orange-100 text-orange-800 text-xs px-2.5 py-1 rounded shadow-sm"><?php echo e($surgery); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($mi && !empty($mi->family_medical_history)): ?>
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-1">👨‍👩‍👧
                                التاريخ العائلي</span>
                            <p class="text-xs text-gray-700 bg-white border border-gray-100 rounded p-2 leading-relaxed">
                                <?php echo e($mi->family_medical_history); ?></p>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($mi && ($mi->smoking_status || $mi->exercise_frequency)): ?>
                        <div class="flex flex-wrap gap-3">
                            <?php if($mi->smoking_status): ?>
                                <?php
                                    $smokingLabel = match ($mi->smoking_status) {
                                        'never' => ['label' => 'لا يدخن', 'class' => 'bg-green-50 text-green-700 border-green-100'],
                                        'former' => ['label' => 'مدخن سابق', 'class' => 'bg-amber-50 text-amber-700 border-amber-100'],
                                        'current' => ['label' => 'مدخن', 'class' => 'bg-red-50 text-red-700 border-red-100'],
                                        default => ['label' => $mi->smoking_status, 'class' => 'bg-gray-50 text-gray-600 border-gray-100'],
                                    };
                                ?>
                                <span class="text-xs px-2.5 py-1 rounded border font-semibold <?php echo e($smokingLabel['class']); ?>">🚬
                                    <?php echo e($smokingLabel['label']); ?></span>
                            <?php endif; ?>
                            <?php if($mi->exercise_frequency): ?>
                                <?php
                                    $exerciseLabel = match ($mi->exercise_frequency) {
                                        'none' => 'لا يمارس رياضة',
                                        'light' => 'رياضة خفيفة',
                                        'moderate' => 'رياضة معتدلة',
                                        'active' => 'نشيط جداً',
                                        default => $mi->exercise_frequency,
                                    };
                                ?>
                                <span
                                    class="text-xs px-2.5 py-1 rounded border bg-sky-50 text-sky-700 border-sky-100 font-semibold">🏃
                                    <?php echo e($exerciseLabel); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($currentBranchSpecialty?->isDental() && $mi && !empty($mi->dental_history)): ?>
                        <?php
                            $dentalLabels = [
                                'restorations' => ['label' => 'حشوات', 'icon' => '🦷'],
                                'extraction' => ['label' => 'خلع أسنان', 'icon' => '🔧'],
                                'root_canal' => ['label' => 'علاج عصب', 'icon' => '💉'],
                                'crown' => ['label' => 'تاج / جسر', 'icon' => '👑'],
                                'orthodontics' => ['label' => 'تقويم أسنان', 'icon' => '😁'],
                                'implant' => ['label' => 'زراعة أسنان', 'icon' => '🔩'],
                                'denture' => ['label' => 'طقم أسنان', 'icon' => '🦷'],
                                'gum_disease' => ['label' => 'مرض اللثة', 'icon' => '🩸'],
                                'sensitivity' => ['label' => 'حساسية الأسنان', 'icon' => '❄️'],
                                'grinding' => ['label' => 'صرير الأسنان', 'icon' => '😬'],
                                'wisdom_extracted' => ['label' => 'خلع ضرس العقل', 'icon' => '🦷'],
                                'whitening' => ['label' => 'تبييض الأسنان', 'icon' => '✨'],
                            ];
                        ?>
                        <div class="pt-2 border-t border-sky-100">
                            <span class="text-xs font-bold text-sky-600 uppercase tracking-wider block mb-2">🦷 التاريخ
                                السني</span>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $mi->dental_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(isset($dentalLabels[$item])): ?>
                                        <span
                                            class="bg-sky-50 border border-sky-100 text-sky-800 text-xs px-2.5 py-1 rounded shadow-sm flex items-center gap-1">
                                            <span><?php echo e($dentalLabels[$item]['icon']); ?></span>
                                            <?php echo e($dentalLabels[$item]['label']); ?>

                                        </span>
                                    <?php elseif(!empty($item)): ?>
                                        <span
                                            class="bg-sky-50 border border-sky-100 text-sky-800 text-xs px-2.5 py-1 rounded shadow-sm"><?php echo e($item); ?></span>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>


                    
                    <?php if($currentBranchSpecialty?->isPhysio() && $mi && $mi->physio_chief_complaint): ?>
                        <div class="pt-2 border-t border-emerald-100 space-y-2">
                            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">🏋️ التاريخ
                                التأهيلي</span>
                            <div class="bg-white border border-emerald-100 rounded p-3 text-xs space-y-1.5">
                                <p><span class="font-bold text-gray-600">الشكوى الرئيسية: </span><span
                                        class="text-gray-800"><?php echo e($mi->physio_chief_complaint); ?></span></p>
                                <?php if($mi->physio_injury_date): ?>
                                    <p><span class="font-bold text-gray-600">تاريخ الإصابة: </span><span
                                            class="text-gray-800"><?php echo e($mi->physio_injury_date->format('Y-m-d')); ?></span></p>
                                <?php endif; ?>
                                <?php if($mi->physio_previous_treatments): ?>
                                    <p><span class="font-bold text-gray-600">علاجات سابقة: </span><span
                                            class="text-gray-800"><?php echo e($mi->physio_previous_treatments); ?></span></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($currentBranchSpecialty?->isNutrition() && $mi && $mi->nutrition_goal): ?>
                        <?php
                            $nutritionGoalLabel = match ($mi->nutrition_goal) {
                                'lose_weight' => 'خسارة الوزن',
                                'gain_muscle' => 'بناء العضلات',
                                'maintain' => 'الحفاظ على الوزن',
                                'therapeutic' => 'تغذية علاجية',
                                'other' => 'أخرى',
                                default => $mi->nutrition_goal,
                            };
                        ?>
                        <div class="pt-2 border-t border-lime-100 space-y-2">
                            <span class="text-xs font-bold text-lime-700 uppercase tracking-wider block">🥗 الهدف
                                التغذوي</span>
                            <span
                                class="inline-flex text-xs bg-lime-50 border border-lime-200 text-lime-800 px-3 py-1 rounded-full font-bold">🎯
                                <?php echo e($nutritionGoalLabel); ?></span>
                            <?php if(!empty($mi->nutrition_dietary_restrictions)): ?>
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 block mb-1">نظام غذائي مُقيَّد:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php $__currentLoopData = $mi->nutrition_dietary_restrictions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span
                                                class="text-xs bg-lime-50 border border-lime-100 text-lime-700 px-2 py-0.5 rounded"><?php echo e($r); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if(!empty($mi->nutrition_food_allergies)): ?>
                                <div>
                                    <span class="text-xs font-semibold text-red-500 block mb-1">حساسية أطعمة:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php $__currentLoopData = $mi->nutrition_food_allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span
                                                class="text-xs bg-red-50 border border-red-100 text-red-700 px-2 py-0.5 rounded font-bold"><?php echo e($fa); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if(empty($chronicDiseases) && empty($allergies) && empty($mi?->current_medications) && empty($mi?->previous_surgeries) && empty($mi?->family_medical_history)): ?>
                        <p class="text-sm text-gray-500 italic">لا يوجد تاريخ مرضي مسجل.</p>
                    <?php endif; ?>
                </div>

                
                <div class="mt-4 pt-3 border-t border-blue-100">
                    <a href="<?php echo e(route('patients.edit', $patient)); ?>"
                        class="btn btn-secondary w-full text-xs font-bold py-2 text-center text-blue-700 border-blue-200 hover:bg-blue-100 flex items-center justify-center gap-1.5">
                        ✏️ تعديل التاريخ المرضي
                    </a>
                </div>
            </div>

            
            <?php if(!empty($patient->extra_data)): ?>
                <div class="card border-indigo-100 bg-gradient-to-br from-indigo-50/40 to-white">
                    <h3 class="font-bold text-indigo-900 border-b border-indigo-100 pb-2 mb-4 flex items-center gap-2">
                        <span
                            class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm">📊</span>
                        بيانات إضافية مستوردة من الملف
                    </h3>
                    <div class="grid grid-cols-1 gap-2">
                        <?php $__currentLoopData = $patient->extra_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($value !== null && $value !== ''): ?>
                                <div
                                    class="flex items-start justify-between gap-3 py-1.5 border-b border-indigo-50/80 last:border-0">
                                    <span class="text-xs text-indigo-500 font-bold shrink-0 min-w-[80px]"><?php echo e($field); ?></span>
                                    <span
                                        class="text-xs text-gray-800 font-medium text-left break-all"><?php echo e(is_array($value) ? implode(', ', $value) : $value); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Medications History -->
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    سجل الأدوية
                </h3>
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->prescriptions()->latest()->take(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="text-sm border-b border-gray-50 pb-2 last:border-0">
                            <div class="font-bold text-gray-900"><?php echo e($presc->medication_name); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e($presc->dosage); ?> - <?php echo e($presc->frequency); ?></div>
                            <div class="text-[10px] text-gray-400 mt-1">وصف بتاريخ:
                                <?php echo e($presc->prescription_date->format('Y-m-d')); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic">لا توجد أدوية مسجلة سابقاً.</p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card">
                <h3 class="font-bold text-gray-900 border-b pb-2 mb-4 flex items-center gap-2">
                    <span class="text-lg">🩻</span>
                    الأشعة والتحاليل
                </h3>
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->radiologies()->with('files')->latest('radiology_date')->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="text-sm border-b border-gray-50 pb-2 last:border-0">
                            <div class="flex items-center justify-between">
                                <a href="<?php echo e(route('radiologies.show', $rad)); ?>"
                                    class="font-bold text-gray-900 hover:text-blue-600 transition-colors flex items-center gap-1.5">
                                    <span><?php echo e($rad->type_icon); ?></span>
                                    <?php echo e($rad->title); ?>

                                </a>
                                <?php
                                    $statusClass = match ($rad->status->value) {
                                        'normal' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                        'abnormal' => 'bg-red-50 text-red-700 border-red-100',
                                        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        default => 'bg-gray-50 text-gray-600 border-gray-100'
                                    };
                                ?>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border <?php echo e($statusClass); ?>">
                                    <?php echo e($rad->status_label); ?>

                                </span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                <?php echo e($rad->type_label); ?> — <?php echo e($rad->radiology_date->format('Y-m-d')); ?>

                                <?php if($rad->files->count() > 0): ?>
                                    <span class="text-gray-400">• <?php echo e($rad->files->count()); ?> ملف</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-gray-400 italic">لا توجد أشعة أو تحاليل مسجلة.</p>
                    <?php endif; ?>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2">
                    <a href="<?php echo e(route('radiologies.index', $patient)); ?>"
                        class="btn btn-secondary w-full text-xs font-bold py-2 text-center text-blue-600 border-blue-200 hover:bg-blue-50">
                        📋 عرض كل الأشعة والتحاليل
                    </a>
                    <a href="<?php echo e(route('radiologies.create', $patient)); ?>"
                        class="btn btn-primary w-full text-xs font-bold py-2 text-center">
                        + إضافة أشعة
                    </a>
                </div>

                <?php if(auth()->user()->hasFeature('service_providers')): ?>
                    <div class="mt-2 pt-2 border-t border-dashed border-slate-100 flex items-center gap-2">
                        <a href="<?php echo e(route('medical-requests.index', $patient)); ?>"
                            class="btn btn-secondary w-full text-[10px] font-bold py-1.5 text-center text-indigo-600 border-indigo-200 hover:bg-indigo-50">
                            📋 الطلبات الخارجية
                        </a>
                        <a href="<?php echo e(route('medical-requests.create', $patient)); ?>"
                            class="btn btn-primary bg-indigo-600 hover:bg-indigo-700 w-full text-[10px] font-bold py-1.5 text-center text-white">
                            + طلب فحص خارجي
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php $currentBranchSpecialty = app(\App\Support\CurrentBranch::class)->branch()?->specialty; ?>
            <?php if($currentBranchSpecialty?->isDental()): ?>
                <div
                    class="card relative overflow-hidden bg-gradient-to-br from-sky-50/70 to-blue-50/30 border-sky-100/80 shadow-md shadow-sky-900/5 group hover:border-sky-300 transition-all duration-300 hover:shadow-lg">
                    
                    <div class="absolute inset-0 opacity-5 pointer-events-none"
                        style="background-image: radial-gradient(#0284c7 1px, transparent 1px); background-size: 10px 10px;">
                    </div>

                    <div class="flex items-center justify-between border-b border-sky-100/80 pb-3 mb-4 relative z-10">
                        <h3 class="font-bold text-sky-950 flex items-center gap-2">
                            <span
                                class="w-8 h-8 rounded-xl bg-sky-100/80 text-sky-600 flex items-center justify-center text-sm shadow-inner group-hover:scale-110 transition-transform">🦷</span>
                            خريطة الأسنان الذكية
                        </h3>
                        <span
                            class="flex items-center gap-1.5 text-[10px] font-bold text-sky-600 bg-sky-100/50 px-2 py-0.5 rounded-full">
                            <span class="relative flex h-1.5 w-1.5">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-sky-500"></span>
                            </span>
                            نظام الأسنان
                        </span>
                    </div>

                    <?php
                        $dentalCount = $patient->dentalTeeth()->where('doctor_id', auth()->id())->count();
                        $needsTreatment = $patient->dentalTeeth()->where('doctor_id', auth()->id())
                            ->whereNotIn('condition', ['healthy', 'filled', 'crown', 'implant'])->count();
                    ?>

                    <div class="grid grid-cols-2 gap-3 mb-4 relative z-10">
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-sky-100/50 text-center shadow-xs">
                            <div class="text-2xl font-black text-sky-700"><?php echo e($dentalCount); ?></div>
                            <div class="text-[10px] text-gray-500 font-bold mt-0.5">أسنان تم فحصها</div>
                        </div>
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-sky-100/50 text-center shadow-xs">
                            <div
                                class="text-2xl font-black <?php echo e($needsTreatment > 0 ? 'text-rose-600 animate-pulse' : 'text-emerald-600'); ?>">
                                <?php echo e($needsTreatment); ?>

                            </div>
                            <div class="text-[10px] text-gray-500 font-bold mt-0.5">تحتاج تدخل علاجي</div>
                        </div>
                    </div>

                    <a href="<?php echo e(route('dental.chart', $patient)); ?>"
                        class="btn btn-primary w-full text-xs font-bold py-3 text-center flex items-center justify-center gap-2 shadow-sm relative z-10 transition-all group-hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                        </svg>
                        فتح وفحص ملف الأسنان
                    </a>
                </div>

                
                <?php
                    $orthoCase = $patient->orthodonticCases()->where('doctor_id', auth()->id())->first();
                ?>
                <?php if($orthoCase): ?>
                    <div
                        class="card relative overflow-hidden bg-gradient-to-br from-indigo-50/70 to-blue-50/30 border-indigo-100/80 shadow-md shadow-indigo-900/5 group hover:border-indigo-300 transition-all duration-300 hover:shadow-lg">
                        <div class="absolute inset-0 opacity-5 pointer-events-none"
                            style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 10px 10px;">
                        </div>

                        <div class="flex items-center justify-between border-b border-indigo-100/80 pb-3 mb-4 relative z-10">
                            <h3 class="font-bold text-indigo-955 flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-xl bg-indigo-100/80 text-indigo-650 flex items-center justify-center text-sm shadow-inner group-hover:scale-110 transition-transform">😬</span>
                                ملف تقويم الأسنان النشط
                            </h3>
                            <span
                                class="flex items-center gap-1.5 text-[10px] font-bold border px-2.5 py-0.5 rounded-full <?php echo e($orthoCase->status->bgClass()); ?>">
                                <?php echo e($orthoCase->status->label()); ?>

                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4 relative z-10 text-xs text-gray-700">
                            <div class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-indigo-100/50 shadow-xs">
                                <div class="font-bold text-indigo-800"><?php echo e($orthoCase->brace_type->label()); ?></div>
                                <div class="text-[9px] text-gray-400 mt-1">نوع التقويم</div>
                            </div>
                            <div class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-indigo-100/50 shadow-xs">
                                <div class="font-bold text-indigo-800"><?php echo e(number_format($orthoCase->remaining_amount, 2)); ?> ج.م
                                </div>
                                <div class="text-[9px] text-gray-400 mt-1">الرصيد المتبقي</div>
                            </div>
                        </div>

                        <a href="<?php echo e(route('ortho.cases.show', $orthoCase)); ?>"
                            class="btn btn-primary w-full text-xs font-bold py-3 text-center flex items-center justify-center gap-2 shadow-sm relative z-10 transition-all bg-indigo-600 hover:bg-indigo-500 border-indigo-600 group-hover:-translate-y-0.5">
                            ⚙️ الدخول لملف ومتابعة التقويم
                        </a>
                    </div>
                <?php else: ?>
                    <div
                        class="card relative overflow-hidden bg-gradient-to-br from-indigo-50/20 to-slate-50 border-gray-200/80 shadow-xs hover:border-indigo-300 transition-all duration-300">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <span class="text-lg">😬</span>
                                تقويم الأسنان
                            </h3>
                            <span class="text-[10px] font-bold text-indigo-500 bg-indigo-50 px-2 py-0.5 rounded-full">غير
                                مفعل</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4 leading-relaxed">المريض ليس لديه ملف تقويم أسنان نشط في هذا الفرع
                            حالياً.</p>
                        <a href="<?php echo e(route('ortho.cases.create', ['patient_id' => $patient->id])); ?>"
                            class="btn btn-secondary w-full text-xs font-bold py-2.5 text-center flex items-center justify-center gap-1.5 text-indigo-700 bg-indigo-50/50 border-indigo-100 hover:bg-indigo-100">
                            ➕ بدء حالة تقويم جديدة
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            
            <?php if($currentBranchSpecialty?->isPhysio()): ?>
                <div
                    class="card relative overflow-hidden bg-gradient-to-br from-emerald-50/70 to-teal-50/30 border-emerald-100/80 shadow-md shadow-emerald-900/5 group hover:border-emerald-300 transition-all duration-300 hover:shadow-lg">
                    
                    <div class="absolute inset-0 opacity-5 pointer-events-none"
                        style="background-image: radial-gradient(#059669 1px, transparent 1px); background-size: 10px 10px;">
                    </div>

                    <div class="flex items-center justify-between border-b border-emerald-100/80 pb-3 mb-4 relative z-10">
                        <h3 class="font-bold text-emerald-950 flex items-center gap-2">
                            <span
                                class="w-8 h-8 rounded-xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center text-sm shadow-inner group-hover:scale-110 transition-transform">🏋️</span>
                            جلسات العلاج الطبيعي
                        </h3>
                        <span
                            class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600 bg-emerald-100/50 px-2 py-0.5 rounded-full">
                            <span class="relative flex h-1.5 w-1.5">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                            </span>
                            التعافي الحركي
                        </span>
                    </div>

                    <?php
                        $sessionCount = $patient->physioSessions()->where('doctor_id', auth()->id())->count();
                        $lastSession = $patient->physioSessions()->where('doctor_id', auth()->id())->latest('session_number')->first();
                    ?>

                    <div class="grid grid-cols-2 gap-3 mb-4 relative z-10">
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-emerald-100/50 text-center shadow-xs">
                            <div class="text-2xl font-black text-emerald-700"><?php echo e($sessionCount); ?></div>
                            <div class="text-[10px] text-gray-500 font-bold mt-0.5">عدد الجلسات</div>
                        </div>
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-emerald-100/50 text-center shadow-xs flex flex-col justify-center items-center">
                            <?php if($lastSession?->pain_scale !== null): ?>
                                <div class="text-2xl font-black <?php echo e($lastSession->pain_color); ?>">
                                    <?php echo e($lastSession->pain_scale); ?>/10</div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">آخر مؤشر ألم</div>
                            <?php else: ?>
                                <div class="text-2xl font-black text-gray-300">—</div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">لا قياسات بعد</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex gap-2 relative z-10">
                        <a href="<?php echo e(route('physio.sessions.index', $patient)); ?>"
                            class="btn btn-secondary flex-1 text-xs font-bold py-3 text-center text-emerald-700 bg-emerald-50/80 border-emerald-100 hover:bg-emerald-100 hover:border-emerald-200 transition-all">
                            تاريخ الجلسات
                        </a>
                        <a href="<?php echo e(route('physio.sessions.create', $patient)); ?>"
                            class="btn btn-primary flex-1 text-xs font-bold py-3 text-center shadow-sm hover:-translate-y-0.5 transition-all">
                            + جلسة جديدة
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if($currentBranchSpecialty?->isNutrition()): ?>
                <div
                    class="card relative overflow-hidden bg-gradient-to-br from-lime-50/70 to-emerald-50/30 border-emerald-100/80 shadow-md shadow-emerald-900/5 group hover:border-emerald-300 transition-all duration-300 hover:shadow-lg">
                    
                    <div class="absolute inset-0 opacity-5 pointer-events-none"
                        style="background-image: radial-gradient(#10b981 1px, transparent 1px); background-size: 10px 10px;">
                    </div>

                    <div class="flex items-center justify-between border-b border-emerald-100/80 pb-3 mb-4 relative z-10">
                        <h3 class="font-bold text-emerald-950 flex items-center gap-2">
                            <span
                                class="w-8 h-8 rounded-xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center text-sm shadow-inner group-hover:scale-110 transition-transform">🥗</span>
                            متابعة التغذية العلاجية
                        </h3>
                        <span
                            class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600 bg-emerald-100/50 px-2 py-0.5 rounded-full">
                            <span class="relative flex h-1.5 w-1.5">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                            </span>
                            تنسيق الجسم والوزن
                        </span>
                    </div>

                    <?php
                        $nutritionSessionCount = $patient->nutritionSessions()->where('doctor_id', auth()->id())->count();
                        $lastNutritionSession = $patient->nutritionSessions()->where('doctor_id', auth()->id())->latest('session_number')->first();
                    ?>

                    <div class="grid grid-cols-2 gap-3 mb-4 relative z-10">
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-emerald-100/50 text-center shadow-xs">
                            <div class="text-2xl font-black text-emerald-700"><?php echo e($nutritionSessionCount); ?></div>
                            <div class="text-[10px] text-gray-500 font-bold mt-0.5">عدد الزيارات</div>
                        </div>
                        <div
                            class="bg-white/80 backdrop-blur-xs rounded-xl p-3 border border-emerald-100/50 text-center shadow-xs flex flex-col justify-center items-center">
                            <?php if($lastNutritionSession?->weight !== null): ?>
                                <div class="text-xl font-black text-emerald-700"><?php echo e($lastNutritionSession->weight); ?> <span
                                        class="text-[10px]">كجم</span></div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">الوزن الأخير (BMI:
                                    <?php echo e($lastNutritionSession->bmi ?? '—'); ?>)</div>
                            <?php else: ?>
                                <div class="text-2xl font-black text-gray-300">—</div>
                                <div class="text-[10px] text-gray-500 font-bold mt-0.5">لا قياسات بعد</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex gap-2 relative z-10">
                        <a href="<?php echo e(route('nutrition.sessions.index', $patient)); ?>"
                            class="btn btn-secondary flex-1 text-xs font-bold py-3 text-center text-emerald-700 bg-emerald-50/80 border-emerald-100 hover:bg-emerald-100 hover:border-emerald-200 transition-all">
                            تاريخ المتابعة
                        </a>
                        <a href="<?php echo e(route('nutrition.sessions.create', $patient)); ?>"
                            class="btn btn-primary flex-1 text-xs font-bold py-3 text-center shadow-sm hover:-translate-y-0.5 transition-all">
                            + جلسة جديدة
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <!-- Right Column: Appointments & Follow-ups -->
        <div class="lg:col-span-2 space-y-6">

            <!-- AI Clinical Decision Support: Health Risk Monitoring -->
            <?php echo $__env->make('patients.partials._health-risk-analysis', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- AI Smart Summary -->
            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 text-white overflow-hidden relative border border-slate-700">
                <div class="relative z-10">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg flex items-center gap-2">
                            <span class="p-1.5 bg-blue-500 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </span>
                            الملخص الذكي (AI Insight)
                        </h3>
                        <div class="flex items-center gap-3">
                            <?php if($aiSummary): ?>
                                <span class="text-[10px] text-slate-400 font-medium tracking-widest uppercase">آخر تحديث:
                                    <?php echo e($aiSummary->created_at->diffForHumans()); ?></span>
                                <form action="<?php echo e(route('patients.ai-summary.send', $patient)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                        class="p-1.5 bg-green-600 hover:bg-green-500 rounded-lg transition-colors text-white"
                                        title="إرسال عبر واتساب">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.445 0 .081 5.363.079 11.966c0 2.113.543 4.178 1.577 6.045L0 24l6.15-1.612a11.834 11.834 0 005.891 1.579h.005c6.59 0 11.97-5.367 11.973-11.971 0-3.202-1.248-6.212-3.513-8.473" />
                                        </svg>
                                    </button>
                                </form>
                            <?php endif; ?>
                            <form action="<?php echo e(route('patients.ai-summary.refresh', $patient)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="p-1.5 bg-slate-700 hover:bg-slate-600 rounded-lg transition-colors text-slate-300"
                                    title="تحديث الملخص">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="prose prose-invert max-w-none">
                        <?php if($aiSummary): ?>
                            <p class="text-slate-200 leading-relaxed text-sm">
                                <?php echo nl2br(e($aiSummary->summary)); ?>

                            </p>

                            
                            <?php if(!empty($aiSummary->risk_factors)): ?>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <?php if(is_array($aiSummary->risk_factors)): ?>
                                        <?php $__currentLoopData = $aiSummary->risk_factors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span
                                                class="bg-red-500/20 text-red-400 text-[10px] font-bold px-2 py-1 rounded border border-red-500/30">⚠️
                                                <?php echo e($risk); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <span
                                            class="bg-red-500/20 text-red-400 text-[10px] font-bold px-2 py-1 rounded border border-red-500/30">⚠️
                                            <?php echo e($aiSummary->risk_factors); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->contraindicated_medications)): ?>
                                <div class="mt-5 bg-red-900/30 border border-red-500/40 rounded-xl p-4">
                                    <h4 class="text-red-400 font-bold text-sm flex items-center gap-2 mb-3">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                        ⛔ أدوية ممنوعة / خطرة على هذا المريض
                                    </h4>
                                    <div class="space-y-2">
                                        <?php if(is_array($aiSummary->contraindicated_medications)): ?>
                                            <?php $__currentLoopData = $aiSummary->contraindicated_medications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(is_array($med)): ?>
                                                    <div
                                                        class="flex items-start gap-3 p-2.5 rounded-lg <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? 'bg-red-800/30 border border-red-600/30' : 'bg-yellow-800/20 border border-yellow-600/30'); ?>">
                                                        <span
                                                            class="shrink-0 mt-0.5 text-xs font-bold px-1.5 py-0.5 rounded <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? 'bg-red-600 text-white' : 'bg-yellow-600 text-white'); ?>">
                                                            <?php echo e(($med['severity'] ?? 'warning') === 'critical' ? '🔴 ممنوع' : '🟡 تحذير'); ?>

                                                        </span>
                                                        <div class="flex-1 min-w-0">
                                                            <div class="font-bold text-white text-sm"><?php echo e($med['medication'] ?? 'غير محدد'); ?>

                                                            </div>
                                                            <div class="text-xs text-slate-300 mt-0.5"><?php echo e($med['reason'] ?? ''); ?></div>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="p-2.5 rounded-lg bg-yellow-800/20 border border-yellow-600/30 text-white text-sm">
                                                        <?php echo e($med); ?>

                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <div class="p-2.5 rounded-lg bg-yellow-800/20 border border-yellow-600/30 text-white text-sm">
                                                <?php echo e($aiSummary->contraindicated_medications); ?>

                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->warnings)): ?>
                                <div class="mt-4 bg-yellow-900/20 border border-yellow-500/30 rounded-xl p-4">
                                    <h4 class="text-yellow-400 font-bold text-sm flex items-center gap-2 mb-3">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        ⚠️ تحذيرات مهمة
                                    </h4>
                                    <ul class="space-y-1.5">
                                        <?php if(is_array($aiSummary->warnings)): ?>
                                            <?php $__currentLoopData = $aiSummary->warnings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="text-xs text-yellow-200 flex items-start gap-2">
                                                     <span class="text-yellow-500 mt-0.5">•</span>
                                                     <?php echo e($warning); ?>

                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <li class="text-xs text-yellow-200 flex items-start gap-2">
                                                 <span class="text-yellow-500 mt-0.5">•</span>
                                                 <?php echo e($aiSummary->warnings); ?>

                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            
                            <?php if(!empty($aiSummary->recommendations)): ?>
                                <div class="mt-4 bg-blue-900/20 border border-blue-500/30 rounded-xl p-4">
                                    <h4 class="text-blue-400 font-bold text-sm flex items-center gap-2 mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                        </svg>
                                        💡 توصيات AI
                                    </h4>
                                    <p class="text-xs text-blue-200 leading-relaxed">
                                        <?php echo nl2br(e($aiSummary->recommendations)); ?>

                                    </p>
                                </div>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center py-4 text-slate-500">
                                <svg class="w-12 h-12 mb-2 opacity-20" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                                <p class="text-xs">جاري جمع البيانات لإنشاء ملخص ذكي...</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
            </div>

            
            <?php
                $conversations = $patient->aiConversations->sortBy('created_at');
                $latestConversation = $conversations->last();
                $allMessages = [];
                $hasEscalation = false;
                $hasDoctorReplied = false;

                foreach ($conversations as $conv) {
                    if ($conv->escalated_to_human) {
                        $hasEscalation = true;
                    }
                    if ($conv->doctor_replied) {
                        $hasDoctorReplied = true;
                    }
                    foreach ($conv->messages ?? [] as $msg) {
                        $allMessages[] = $msg;
                    }
                }
            ?>

            <div class="card border-sky-100 bg-white shadow-xs">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between border-b border-gray-100 pb-3 mb-4 gap-3">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2 text-sm sm:text-base">
                        <span class="p-2 rounded-xl bg-sky-50 text-sky-600 text-lg shrink-0">💬</span>
                        <span>محادثات المساعد الذكي (البوابة الرقمية)</span>
                    </h3>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if($hasEscalation): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                ⚠️ تم التصعيد للطبيب
                            </span>
                        <?php endif; ?>
                        <?php if($hasDoctorReplied): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                ✅ تم رد الطبيب
                            </span>
                        <?php endif; ?>
                        <span class="text-xs font-bold text-gray-500 bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                            <?php echo e(count($allMessages)); ?> رسائل
                        </span>
                    </div>
                </div>

                <?php if(count($allMessages) > 0): ?>
                    
                    <div class="space-y-3 max-h-96 overflow-y-auto p-3 sm:p-4 mb-4 bg-slate-50/70 rounded-2xl border border-gray-100 shadow-inner flex flex-col gap-3">
                        <?php $__currentLoopData = $allMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex flex-col <?php echo e($msg['role'] === 'user' ? 'items-start' : 'items-end'); ?>">
                                <div class="rounded-2xl px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm max-w-[90%] sm:max-w-[85%] shadow-2xs <?php echo e($msg['role'] === 'user' ? 'bg-white text-slate-900 border border-gray-100 rounded-br-none' : (
                                    $msg['role'] === 'doctor' ? 'bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-950 border border-emerald-200 font-semibold rounded-bl-none' : 
                                    'bg-sky-50 text-sky-900 border border-sky-100 rounded-bl-none')); ?>">
                                    <div class="text-[10px] font-bold opacity-70 mb-1">
                                        <?php echo e($msg['role'] === 'user' ? '👤 ' . $patient->name : ($msg['role'] === 'doctor' ? '👨‍⚕️ د. ' . (auth()->user()->name ?? 'الطبيب') : '🤖 المساعد الذكي')); ?>

                                    </div>
                                    <p class="m-0 leading-relaxed whitespace-pre-wrap"><?php echo e($msg['content']); ?></p>
                                </div>
                                <span class="text-[9px] text-gray-400 mt-1 px-1">
                                    <?php echo e(isset($msg['timestamp']) ? \Carbon\Carbon::parse($msg['timestamp'])->diffForHumans() : ''); ?>

                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <?php if($latestConversation): ?>
                        <form action="<?php echo e(route('ai-conversations.doctor-reply', $latestConversation)); ?>" method="POST" class="mt-2 bg-slate-50/60 p-3 sm:p-4 rounded-2xl border border-gray-100">
                            <?php echo csrf_field(); ?>
                            <div class="flex flex-col gap-2">
                                <label for="unified_doctor_reply" class="text-xs font-bold text-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                    <span>إرسال رد الطبيب المباشر بداخل المحادثة:</span>
                                    <?php if($latestConversation->doctor_replied): ?>
                                        <span class="text-[10px] text-emerald-600 font-semibold">✓ يمكنك إضافة ردود إضافية للمريض متى شئت</span>
                                    <?php endif; ?>
                                </label>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <textarea 
                                        id="unified_doctor_reply" 
                                        name="reply" 
                                        rows="2" 
                                        required 
                                        placeholder="اكتب ردك المباشر هنا... سيظهر فوراً للمريض بداخل نافذة محادثة الشات ✉️"
                                        class="flex-1 rounded-xl border border-gray-300 p-3 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-white shadow-2xs"
                                    ></textarea>
                                    <button type="submit" class="btn btn-primary bg-emerald-600 hover:bg-emerald-700 border-transparent px-5 sm:px-6 self-stretch sm:self-end h-11 flex items-center justify-center font-bold text-white text-xs sm:text-sm rounded-xl shadow-sm cursor-pointer transition-all hover:scale-[1.02] shrink-0">
                                        إرسال الرد ✉️
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="p-6 text-center text-gray-400 text-xs italic">
                        لا توجد محادثات سابقة للمريض مع المساعد الذكي في البوابة الرقمية.
                    </div>
                <?php endif; ?>
            </div>

            <div class="card p-0 overflow-hidden" id="appointments-section">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-900">سجل الزيارات والمواعيد</h3>
                </div>

                <div class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $patient->appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3 pb-2 border-b border-gray-100/60">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                        class="font-bold text-blue-600 hover:underline hover:text-blue-800 flex items-center gap-1.5 whitespace-nowrap text-sm"
                                        dir="ltr">
                                        <span>📅</span> <?php echo e($apt->appointment_date->format('Y-m-d')); ?>

                                    </a>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $apt->status,'label' => $apt->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apt->status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600 whitespace-nowrap">
                                        <?php echo e($apt->type_label); ?>

                                    </span>
                                </div>
                                <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                    class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline shrink-0 flex items-center gap-1 whitespace-nowrap self-start sm:self-auto">
                                    <span>🔍</span> تفاصيل الزيارة
                                </a>
                            </div>

                            <?php if($apt->chief_complaint): ?>
                                <p class="text-sm text-gray-700 mb-2"><span class="font-semibold">الشكوى:</span>
                                    <?php echo e($apt->chief_complaint); ?></p>
                            <?php endif; ?>

                            <?php if($apt->diagnosis): ?>
                                <div class="bg-green-50/50 border border-green-100 rounded p-3 mt-2 text-sm">
                                    <span class="font-bold text-green-800 block mb-1">التشخيص:</span>
                                    <p class="text-green-900"><?php echo e($apt->diagnosis); ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="mt-3 flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                                <a href="<?php echo e(route('appointments.show', $apt)); ?>"
                                    class="btn btn-secondary btn-sm text-blue-600 border-blue-200 hover:bg-blue-50/50 flex items-center justify-center gap-1 font-bold w-full sm:w-auto whitespace-nowrap shadow-2xs">
                                    👁️ تفاصيل الموعد والروشتة
                                </a>
                                <?php if($apt->status === 'scheduled'): ?>
                                    <form action="<?php echo e(route('appointments.complete', $apt)); ?>" method="POST"
                                        class="w-full sm:w-auto">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="diagnosis" value="تم الفحص بنجاح">
                                        <button
                                            class="btn btn-secondary btn-sm text-green-600 hover:text-green-700 hover:bg-green-50 border-green-200 w-full whitespace-nowrap text-center justify-center shadow-2xs cursor-pointer">إكمال
                                            الزيارة</button>
                                    </form>
                                    <form action="<?php echo e(route('appointments.cancel', $apt)); ?>" method="POST"
                                        class="w-full sm:w-auto">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="reason" value="تم الإلغاء بناء على طلب المريض">
                                        <button
                                            class="btn btn-secondary btn-sm text-red-600 hover:text-red-700 hover:bg-red-50 border-red-200 w-full whitespace-nowrap text-center justify-center shadow-2xs cursor-pointer">إلغاء
                                            الموعد</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-gray-500">
                            لا يوجد سجل زيارات سابق لهذا المريض.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/show.blade.php ENDPATH**/ ?>