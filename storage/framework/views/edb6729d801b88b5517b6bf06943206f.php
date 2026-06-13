<?php
    $quickPhysioPatients = \App\Models\Patient::where('doctor_id', auth()->id())->orderBy('name')->get();
?>

<div x-data="{
    open: false,
    searchQuery: '',
    patients: [
        <?php $__currentLoopData = $quickPhysioPatients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            { 
                id: '<?php echo e($p->id); ?>', 
                name: '<?php echo e(addslashes($p->name)); ?>', 
                phone: '<?php echo e($p->phone); ?>', 
                age: '<?php echo e($p->age ? $p->age . " سنة" : "العمر غير محدد"); ?>', 
                gender: '<?php echo e($p->gender === "male" ? "ذكر" : ($p->gender === "female" ? "أنثى" : "-")); ?>',
                create_url: '<?php echo e(route('physio.sessions.create', $p->id)); ?>'
            },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ],
    get filteredPatients() {
        if (!this.searchQuery) {
            return this.patients;
        }
        const q = this.searchQuery.toLowerCase();
        return this.patients.filter(p => p.name.toLowerCase().includes(q) || p.phone.includes(q));
    }
}"
@open-physio-modal.window="open = true; searchQuery = ''; $nextTick(() => $refs.physioSearchInput.focus())"
@keydown.escape.window="open = false"
x-show="open"
class="fixed inset-0 z-50"
style="display: none;">

    
    <div class="fixed inset-0 bg-black/45 backdrop-blur-md transition-opacity"
         x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false"></div>

    
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-start justify-center p-4 md:p-8">
            
            <div class="relative bg-white w-full max-w-lg rounded-[2.5rem] shadow-[0_25px_60px_-12px_rgba(0,0,0,0.15)] text-right my-8 md:my-16 overflow-hidden border border-gray-100"
                 x-show="open"
                 @click.stop
                 x-transition:enter="transition ease-out duration-400 transform"
                 x-transition:enter-start="opacity-0 translate-y-12 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-12 scale-95">

                
                <div class="relative bg-gradient-to-l from-indigo-600 via-indigo-700 to-purple-800 px-8 py-7 overflow-hidden">
                    
                    <div class="absolute top-0 left-0 w-32 h-32 bg-white/5 rounded-full -translate-x-12 -translate-y-12"></div>
                    <div class="absolute bottom-0 right-0 w-24 h-24 bg-white/5 rounded-full translate-x-8 translate-y-8"></div>

                    
                    <button type="button" @click="open = false"
                            class="absolute top-5 left-5 w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white/70 hover:text-white flex items-center justify-center transition-all backdrop-blur-sm cursor-pointer z-20 border border-white/10">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="relative z-10 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center text-2xl shrink-0 border border-white/10 shadow-lg">
                            <span>🏋️</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-white tracking-tight">بدء جلسة علاج طبيعي جديدة</h2>
                            <p class="text-xs text-indigo-100 mt-1 font-medium">اختر المريض المناسب للانتقال لتسجيل الجلسة مباشرة</p>
                        </div>
                    </div>
                </div>

                
                <div class="p-6 space-y-5">
                    
                    <div class="relative">
                        <input type="text" 
                               x-model="searchQuery" 
                               x-ref="physioSearchInput"
                               placeholder="ابحث عن المريض بالاسم أو رقم الهاتف..." 
                               class="w-full pl-4 pr-11 py-3.5 text-sm rounded-2xl border border-gray-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all duration-300 placeholder-gray-400 bg-white" 
                               autocomplete="off">
                        <span class="absolute right-4 top-4 text-gray-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>

                    
                    <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                        <template x-for="p in filteredPatients" :key="p.id">
                            <div class="flex items-center justify-between p-3.5 rounded-2xl border border-gray-100 hover:border-indigo-100 hover:bg-indigo-50/20 transition-all duration-200 group">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-extrabold text-sm border border-indigo-100/50 group-hover:scale-105 transition-transform shrink-0">
                                        <span x-text="p.name.substring(0, 1)"></span>
                                    </div>
                                    <div class="flex flex-col min-w-0 text-right">
                                        <span class="font-bold text-gray-800 text-sm truncate" x-text="p.name"></span>
                                        <span class="text-xs text-gray-400 mt-0.5" dir="ltr">
                                            <span x-text="p.phone"></span> • <span x-text="p.age"></span> (<span x-text="p.gender"></span>)
                                        </span>
                                    </div>
                                </div>
                                <a :href="p.create_url" 
                                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md shadow-indigo-600/10 hover:shadow-lg transition-all shrink-0 cursor-pointer">
                                    <span>بدء الجلسة</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </template>

                        
                        <div x-show="filteredPatients.length === 0" 
                             class="flex flex-col items-center justify-center py-10 text-center gap-3">
                            <div class="w-16 h-16 rounded-3xl bg-indigo-50/50 flex items-center justify-center border border-indigo-100/30 text-2xl shrink-0">
                                🔍
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-sm">لا يوجد نتائج مطابقة</p>
                                <p class="text-xs text-gray-400 mt-1">تأكد من كتابة الاسم أو رقم الهاتف بشكل صحيح</p>
                            </div>
                            <a href="<?php echo e(route('patients.create')); ?>" 
                               class="mt-2 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-100 transition-all cursor-pointer">
                                <span>إضافة مريض جديد</span>
                                <span>+</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/physio/partials/quick-session-modal.blade.php ENDPATH**/ ?>