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
     <?php $__env->slot('title', null, []); ?> تعديل الجلسة رقم <?php echo e($session->session_number); ?> — <?php echo e($patient->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> تعديل جلسة العلاج الطبيعي <?php $__env->endSlot(); ?>

    
    <div class="mb-6 bg-white rounded-3xl border border-gray-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-lg shadow-sm shrink-0">
                    🏋️
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">تعديل جلسة العلاج الطبيعي</h2>
                    <p class="text-xs text-gray-500 mt-0.5"><?php echo e($patient->name); ?> · الجلسة رقم <?php echo e($session->session_number); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('physio.sessions.index', $patient)); ?>"
                class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50 w-full sm:w-auto justify-center">
                ← سجل الجلسات
            </a>
        </div>
    </div>

    <div class="max-w-5xl mx-auto" x-data="{
            painScale: <?php echo e((int) old('pain_scale', $session->pain_scale ?? 0)); ?>,
            techniques: <?php echo e(Js::from(old('techniques_used', $session->techniques_used) ?? [])); ?>,
            exercises: <?php echo e(Js::from(old('exercises_prescribed', $session->exercises_prescribed) ?? [])); ?>,
            newTechnique: '',
            newExercise: { name: '', reps: '', sets: '' },
            addTechnique() {
                if (this.newTechnique.trim()) {
                    this.techniques.push(this.newTechnique.trim());
                    this.newTechnique = '';
                }
            },
            removeTechnique(i) { this.techniques.splice(i, 1); },
            addExercise() {
                if (this.newExercise.name.trim()) {
                    this.exercises.push({ ...this.newExercise });
                    this.newExercise = { name: '', reps: '', sets: '' };
                }
            },
            removeExercise(i) { this.exercises.splice(i, 1); },
            get painColor() {
                if (this.painScale <= 3) return 'text-emerald-600';
                if (this.painScale <= 6) return 'text-amber-600';
                return 'text-rose-600';
            },
            get painBg() {
                if (this.painScale <= 3) return 'bg-emerald-50 border-emerald-200';
                if (this.painScale <= 6) return 'bg-amber-50 border-amber-200';
                return 'bg-rose-50 border-rose-250';
            },
            get painLabel() {
                if (this.painScale === 0) return 'لا ألم (سليم)';
                if (this.painScale <= 2) return 'خفيف (محتمل)';
                if (this.painScale <= 4) return 'معتدل (متوسط)';
                if (this.painScale <= 6) return 'شديد (مزعج)';
                if (this.painScale <= 8) return 'قوي جداً (معيق)';
                return 'حاد للغاية (شديد جداً)';
            },
            get painEmoji() {
                if (this.painScale === 0) return '😊';
                if (this.painScale <= 2) return '🙂';
                if (this.painScale <= 4) return '😐';
                if (this.painScale <= 6) return '🙁';
                if (this.painScale <= 8) return '😰';
                return '😫';
            }
         }">

        <form action="<?php echo e(route('physio.sessions.update', [$patient, $session])); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div
                    class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-5 flex items-center justify-between relative overflow-hidden text-white">
                    <h3 class="font-bold flex items-center gap-2 relative z-10 text-sm">
                        <span class="p-1 bg-white/20 rounded-lg">📋</span>
                        استمارة الجلسة العلاجية
                    </h3>
                    <span
                        class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10 relative z-10">المؤشرات
                        السريرية</span>
                </div>
                <div class="p-6 space-y-5">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">رقم
                                الجلسة الحالية <span class="text-red-500">*</span></label>
                            <input type="number" name="session_number"
                                value="<?php echo e(old('session_number', $session->session_number)); ?>"
                                class="form-input font-bold text-center text-lg bg-gray-50 border-gray-200 rounded-xl"
                                min="1" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">تاريخ
                                الجلسة <span class="text-red-500">*</span></label>
                            <input type="date" name="session_date"
                                value="<?php echo e(old('session_date', $session->session_date->format('Y-m-d'))); ?>"
                                class="form-input bg-gray-50 border-gray-200 rounded-xl" required>
                        </div>
                    </div>

                    
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">تقييم مستوى
                            الألم الذاتي (VAS Index)</label>
                        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-150">
                            <div class="flex flex-col md:flex-row items-center gap-4">
                                <div class="flex-1 w-full flex items-center gap-3">
                                    <span class="text-xs font-bold text-emerald-600 whitespace-nowrap">لا ألم 😊</span>
                                    <div class="flex-1 relative py-2">
                                        <input type="range" name="pain_scale" min="0" max="10" x-model="painScale"
                                            class="w-full h-3 rounded-full appearance-none cursor-pointer"
                                            style="background: linear-gradient(to left, #10b981, #f59e0b, #ef4444)">
                                    </div>
                                    <span class="text-xs font-bold text-rose-600 whitespace-nowrap">😫 حاد</span>
                                </div>
                                <div class="w-20 h-16 rounded-2xl flex flex-col items-center justify-center font-bold border-2 transition-all shadow-xs bg-white shrink-0"
                                    :class="painBg">
                                    <span class="text-xl leading-none" x-text="painEmoji"></span>
                                    <div dir="ltr" class="flex items-baseline gap-0.5 mt-0.5 justify-center">
                                        <span x-text="painScale" class="text-lg font-black" :class="painColor"></span>
                                        <span class="text-[8px] font-bold text-gray-400">/10</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-2.5">
                                <span
                                    class="text-xs font-bold transition-all px-3 py-1 bg-white border border-gray-150 rounded-full shadow-2xs"
                                    :class="painColor" x-text="painLabel"></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">تقدم
                                المريض</label>
                            <textarea name="patient_progress" class="form-input resize-none" rows="3"
                                placeholder="وصف تقدم المريض في هذه الجلسة..."><?php echo e(old('patient_progress', $session->patient_progress)); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">الأهداف
                                العلاجية</label>
                            <textarea name="goals" class="form-input resize-none" rows="3"
                                placeholder="أهداف الجلسات القادمة..."><?php echo e(old('goals', $session->goals)); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div
                    class="bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-5 flex items-center justify-between relative overflow-hidden text-white">
                    <h3 class="font-bold flex items-center gap-2 relative z-10 text-sm">
                        <span class="p-1 bg-white/20 rounded-lg">⚡</span>
                        التكنيكات والأساليب المتبعة
                    </h3>
                    <span
                        class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10 relative z-10">البروتوكول
                        العلاجي</span>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex gap-2">
                        <input type="text" x-model="newTechnique" class="form-input flex-1"
                            placeholder="TENS، Ultrasound، Manual Therapy، Massage..."
                            x-on:keydown.enter.prevent="addTechnique()">
                        <button type="button" x-on:click="addTechnique()"
                            class="btn btn-primary px-5 cursor-pointer shrink-0">
                            + إضافة
                        </button>
                    </div>
                    <div class="flex flex-wrap gap-2 min-h-[2rem]">
                        <template x-for="(tech, i) in techniques" :key="i">
                            <span
                                class="inline-flex items-center gap-2 bg-teal-50 text-teal-700 border border-teal-200 px-3 py-1.5 rounded-full text-sm font-semibold transition-all">
                                <span x-text="tech"></span>
                                <button type="button" x-on:click="removeTechnique(i)"
                                    class="w-4 h-4 rounded-full bg-teal-200 hover:bg-teal-400 hover:text-white text-teal-600 flex items-center justify-center text-xs font-bold cursor-pointer transition-colors leading-none">×</button>
                                <input type="hidden" :name="`techniques_used[${i}]`" :value="tech">
                            </span>
                        </template>
                        <span x-show="techniques.length === 0"
                            class="text-sm text-gray-400 italic flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            أضف التكنيكات المستخدمة في هذه الجلسة
                        </span>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div
                    class="bg-gradient-to-r from-cyan-600 to-sky-600 px-6 py-5 flex items-center justify-between relative overflow-hidden text-white">
                    <h3 class="font-bold flex items-center gap-2 relative z-10 text-sm">
                        <span class="p-1 bg-white/20 rounded-lg">🏃</span>
                        برنامج التمارين الحركية المنزلية
                    </h3>
                    <span
                        class="text-[9px] font-black bg-white/10 px-2 py-0.5 rounded border border-white/10 relative z-10">الوصفة
                        الحركية</span>
                </div>
                <div class="p-6 space-y-4">
                    
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 sm:gap-2 items-end">
                            <div class="col-span-1 sm:col-span-6">
                                <label class="block text-xs text-gray-400 font-semibold mb-1">اسم التمرين</label>
                                <input type="text" x-model="newExercise.name" class="form-input w-full"
                                    placeholder="مثال: رفع الساق..." x-on:keydown.enter.prevent="addExercise()">
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <label class="block text-xs text-gray-400 font-semibold mb-1">تكرارات</label>
                                <input type="number" x-model="newExercise.reps" class="form-input w-full text-center"
                                    placeholder="10" min="1">
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <label class="block text-xs text-gray-400 font-semibold mb-1">مجموعات</label>
                                <input type="number" x-model="newExercise.sets" class="form-input w-full text-center"
                                    placeholder="3" min="1">
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <button type="button" x-on:click="addExercise()"
                                    class="w-full btn btn-primary cursor-pointer">
                                    + إضافة
                                </button>
                            </div>
                        </div>
                    </div>

                    
                    <div class="space-y-2">
                        <template x-for="(ex, i) in exercises" :key="i">
                            <div
                                class="flex items-center justify-between bg-white border border-gray-100 rounded-2xl px-4 py-3 shadow-xs hover:shadow-sm transition-all group">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-xs font-bold shrink-0"
                                        x-text="i + 1"></div>
                                    <div>
                                        <div class="font-semibold text-gray-800 text-sm" x-text="ex.name"></div>
                                        <div class="text-xs text-gray-400"
                                            x-text="(ex.reps || '—') + ' تكرار × ' + (ex.sets || '1') + ' مجموعة'">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" x-on:click="removeExercise(i)"
                                    class="w-7 h-7 rounded-full flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 transition-all cursor-pointer opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                <input type="hidden" :name="`exercises_prescribed[${i}][name]`" :value="ex.name">
                                <input type="hidden" :name="`exercises_prescribed[${i}][reps]`" :value="ex.reps">
                                <input type="hidden" :name="`exercises_prescribed[${i}][sets]`" :value="ex.sets">
                            </div>
                        </template>
                        <div x-show="exercises.length === 0" class="text-center py-6 text-gray-400 text-sm">
                            <div class="text-3xl mb-2">🏃</div>
                            <p>لم تُضف تمارين بعد</p>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">ملاحظات
                    إضافية</label>
                <textarea name="notes" class="form-input resize-none" rows="3"
                    placeholder="أي ملاحظات إضافية عن الجلسة..."><?php echo e(old('notes', $session->notes)); ?></textarea>
            </div>

            
            <div class="flex flex-col sm:flex-row gap-3 pb-6">
                <a href="<?php echo e(route('physio.sessions.index', $patient)); ?>" class="btn btn-secondary flex-1 text-center">
                    إلغاء
                </a>
                <button type="submit" id="save-session-btn"
                    class="btn btn-primary flex-1 font-bold cursor-pointer flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    حفظ التعديلات
                </button>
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
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/physio/sessions/edit.blade.php ENDPATH**/ ?>