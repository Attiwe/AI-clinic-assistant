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
     <?php $__env->slot('title', null, []); ?> استيراد سجلات المرضى <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> استيراد المرضى من Excel / CSV <?php $__env->endSlot(); ?>

    <div class="py-6 px-4 md:px-8 max-w-7xl mx-auto" x-data="importWizard()">
        
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-blue-900/5 border border-gray-100 mb-8">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
                <h2 class="text-xl font-black text-gray-800">معالج استيراد البيانات الذكي</h2>

                
                <div class="flex items-center gap-2 md:gap-4 overflow-x-auto max-w-full pb-2 md:pb-0">
                    <template x-for="(stepItem, idx) in [
                        { name: 'رفع الملف', icon: '📥' },
                        { name: 'مطابقة الأعمدة', icon: '⛓️' },
                        { name: 'المعاينة والتحقق', icon: '🔍' },
                        { name: 'التأكيد', icon: '⚙️' },
                        { name: 'النتيجة', icon: '🎉' }
                    ]">
                        <div class="flex items-center">
                            <div class="flex items-center gap-2.5 px-4 py-2 rounded-2xl transition-all duration-300 border"
                                :class="step === idx + 1 
                                    ? 'bg-blue-50/80 border-blue-200/80 text-blue-600 font-bold shadow-sm shadow-blue-500/5' 
                                    : (step > idx + 1 
                                        ? 'bg-emerald-50/40 border-emerald-100/50 text-emerald-600 font-bold' 
                                        : 'bg-transparent border-transparent text-gray-400')">
                                <span
                                    class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-black transition-all duration-300"
                                    :class="step === idx + 1 
                                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' 
                                        : (step > idx + 1 
                                            ? 'bg-emerald-550 text-white shadow-md bg-emerald-600 shadow-emerald-500/10' 
                                            : 'bg-gray-100 text-gray-450')"
                                    x-text="step > idx + 1 ? '✓' : idx + 1"></span>
                                <span class="text-xs md:text-sm whitespace-nowrap flex items-center gap-1.5 font-bold">
                                    <span x-text="stepItem.icon"></span>
                                    <span x-text="stepItem.name"></span>
                                </span>
                            </div>
                            <template x-if="idx < 4">
                                <div class="flex items-center mx-1 shrink-0">
                                    <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        
        <div
            class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden mb-8 min-h-[400px] flex flex-col">

            
            <div x-show="step === 1" class="p-8 flex-1 flex flex-col justify-center items-center">
                <div class="max-w-2xl w-full text-center">
                    <div class="mb-6 flex justify-center">
                        <div class="relative">
                            <span
                                class="text-6xl p-5 bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 rounded-3xl inline-block shadow-sm animate-bounce duration-1000">📥</span>
                            <div
                                class="absolute -top-1 -right-1 w-4 h-4 bg-blue-550 rounded-full bg-blue-500 animate-ping">
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-800 mb-2">استيراد سجلات المرضى الذكي</h3>
                    <p class="text-sm text-gray-500 mb-8 max-w-lg mx-auto leading-relaxed">
                        قم برفع ملف المرضى الخاص بك (Excel أو CSV) لنقوم بتحليله ومطابقته تلقائياً مع قاعدة بيانات
                        العيادة لتوفير وقتك.
                    </p>

                    
                    <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false"
                        @drop.prevent="handleDrop($event)" :class="dragOver 
                            ? 'border-blue-500 bg-blue-50/30 scale-102 ring-4 ring-blue-500/5' 
                            : 'border-gray-200 hover:border-blue-400 hover:bg-gray-50/50 bg-gray-50/30'"
                        class="border-2 border-dashed rounded-3xl p-10 mb-8 cursor-pointer transition-all duration-300 relative group shadow-sm hover:shadow-md">

                        <input type="file" ref="fileInput" @change="handleFileSelect($event)"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx,.xls,.csv" />

                        <div class="flex flex-col items-center">
                            
                            <div
                                class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-sm border border-gray-100 mb-4 transition-transform group-hover:scale-110 duration-300">
                                <span class="text-4xl" x-text="selectedFile ? '📄' : '📤'"></span>
                            </div>

                            <span class="text-base font-black text-gray-700 group-hover:text-blue-600 transition-colors"
                                x-text="selectedFile ? selectedFile.name : 'اسحب ملف Excel أو CSV هنا'"></span>

                            <span class="text-xs text-gray-400 mt-2"
                                x-text="selectedFile ? formatSize(selectedFile.size) : 'أو انقر لتصفح الملفات من جهازك (الحد الأقصى 5 ميجابايت)'"></span>
                        </div>
                    </div>

                    
                    <div class="flex items-center justify-center gap-6 text-xs text-gray-400 mb-8">
                        <span class="flex items-center gap-1 font-bold">✅ صيغ مدعومة: .xlsx, .xls, .csv</span>
                        <span class="text-gray-300">|</span>
                        <span class="flex items-center gap-1 font-bold">📁 الحجم الأقصى: 5 MB</span>
                    </div>

                    
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                        <button type="button" @click="uploadFile()" :disabled="!selectedFile || uploading"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-sm shadow-md shadow-blue-500/10 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 cursor-pointer">
                            <span x-show="uploading"
                                class="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span>
                            <span
                                x-text="uploading ? 'جاري الرفع والتحليل...' : 'بدء الاستيراد ومطابقة الأعمدة'"></span>
                        </button>

                        <a href="<?php echo e(route('patients.import.template')); ?>"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-all duration-300">
                            <span>📥 تحميل النموذج الاسترشادي</span>
                        </a>
                    </div>
                </div>
            </div>

            
            <div x-show="step === 2" class="p-8 flex-1 flex flex-col" style="display: none;">
                <h3 class="text-xl font-black text-gray-800 mb-2">مطابقة أعمدة الملف مع حقول النظام</h3>

                
                <div
                    class="bg-gradient-to-br from-blue-50/50 via-indigo-50/30 to-transparent border border-blue-100/50 rounded-3xl p-6 mb-8 text-right">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="space-y-2 text-right flex-1">
                            <h4 class="text-base font-black text-blue-900 flex items-center gap-2">
                                <span>💡</span>
                                <span>كيف تعمل مطابقة الأعمدة الذكية؟</span>
                            </h4>
                            <p class="text-xs text-blue-800/80 leading-relaxed">
                                يقوم نظامنا الذكي بمقارنة رؤوس الأعمدة في ملفك مع الحقول المطلوبة في قاعدة بيانات
                                العيادة ومطابقتها تلقائياً.
                                يرجى مراجعة المطابقات أدناه وتعديلها إذا لزم الأمر للتأكد من أن كل عمود يصب في مكانه
                                الصحيح.
                            </p>
                        </div>

                        
                        <div
                            class="flex items-center gap-4 bg-white/85 backdrop-blur-sm border border-blue-100 rounded-2xl p-4 shrink-0 shadow-sm max-w-sm w-full md:w-auto">
                            <div class="text-center flex-1">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">ملف Excel الخاص
                                    بك</span>
                                <span
                                    class="inline-block mt-1 px-2.5 py-1 bg-amber-50 border border-amber-100 text-amber-700 font-black rounded-lg text-xs">📄
                                    الاسم</span>
                            </div>
                            <div class="text-blue-500 font-bold text-lg animate-pulse shrink-0">←</div>
                            <div class="text-center flex-1">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">نظام مساعد
                                    العيادة</span>
                                <span
                                    class="inline-block mt-1 px-2.5 py-1 bg-blue-50 border border-blue-100 text-blue-700 font-black rounded-lg text-xs">👤
                                    الاسم بالكامل</span>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8 flex-1">
                    <template x-for="field in systemFields" :key="field.key">
                        <div class="p-5 rounded-2xl border transition-all duration-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
                            :class="field.required && !mapping[field.key] 
                                ? 'border-rose-200 bg-rose-50/20 shadow-sm shadow-rose-900/5' 
                                : (mapping[field.key] 
                                    ? 'border-emerald-250 bg-emerald-50/10 shadow-sm shadow-emerald-900/5 border-emerald-300' 
                                    : 'border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm')">

                            
                            <div class="flex items-start gap-3.5 flex-1 text-right">
                                <div class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-xl shadow-sm shrink-0"
                                    :class="mapping[field.key] ? 'border-emerald-100' : (field.required ? 'border-rose-100' : '')"
                                    x-text="field.icon"></div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-black text-gray-800" x-text="field.label"></span>

                                        
                                        <span x-show="field.required"
                                            class="px-2 py-0.5 rounded-lg bg-rose-100 border border-rose-200 text-[10px] font-black text-rose-700 leading-none">مطلوب</span>
                                        <span x-show="!field.required"
                                            class="px-2 py-0.5 rounded-lg bg-gray-100 border border-gray-200 text-[10px] font-bold text-gray-500 leading-none">اختياري</span>
                                    </div>

                                    <p class="text-xs text-gray-400 mt-1 leading-relaxed" x-text="field.desc"></p>

                                    
                                    <div class="mt-2.5 flex items-center gap-1.5">
                                        <template x-if="mapping[field.key]">
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-black text-emerald-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                <span>تم الربط مع:</span>
                                                <strong class="underline" x-text="mapping[field.key]"></strong>
                                            </span>
                                        </template>
                                        <template x-if="!mapping[field.key] && field.required">
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-black text-rose-600 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                <span>تنبيه: يجب ربط هذا الحقل لاستكمال الاستيراد</span>
                                            </span>
                                        </template>
                                        <template x-if="!mapping[field.key] && !field.required">
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-bold text-gray-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                                                <span>سيتم تخطي هذا الحقل بالكامل</span>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            
                            <div
                                class="flex items-center gap-2 w-full sm:w-auto shrink-0 border-t sm:border-t-0 pt-3 sm:pt-0">
                                <span class="hidden sm:inline text-gray-300 text-sm font-bold">←</span>
                                <div class="relative w-full sm:w-56">
                                    <select x-model="mapping[field.key]"
                                        :class="field.required && !mapping[field.key] 
                                               ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-100 bg-rose-50/10' 
                                               : (mapping[field.key] ? 'border-emerald-300 focus:border-emerald-500 focus:ring-emerald-100' : 'border-gray-200 focus:border-blue-500 focus:ring-blue-100')"
                                        class="w-full text-xs font-black text-gray-700 py-3 pl-8 pr-3 rounded-xl border focus:ring-4 outline-none transition-all bg-white shadow-sm cursor-pointer appearance-none">
                                        <option value="" class="font-bold text-rose-600">❌ تخطي هذا الحقل (تجاهل
                                            واستمرار)</option>
                                        <template x-for="header in headers" :key="header">
                                            <option :value="header" x-text="'📄 عمود ملفك: ' + header"
                                                :selected="mapping[field.key] === header"
                                                class="font-bold text-gray-850"></option>
                                        </template>
                                    </select>
                                    
                                    <div
                                        class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </template>
                </div>

                
                <div class="flex justify-between items-center border-t border-gray-100 pt-6 mt-auto">
                    <button type="button" @click="step = 1"
                        class="px-6 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-all duration-300">السابق</button>
                    <button type="button" @click="generatePreview()"
                        :disabled="!mapping['name'] || !mapping['phone'] || previewing"
                        class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300">
                        <span x-show="previewing"
                            class="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4 inline-block ml-2 align-middle"></span>
                        <span x-text="previewing ? 'جاري التحقق...' : 'عرض معاينة البيانات'"></span>
                    </button>
                </div>
            </div>

            
            <div x-show="step === 3" class="p-8 flex-1 flex flex-col" style="display: none;">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-black text-gray-800 mb-1 flex items-center gap-2">
                            <span>🔍</span>
                            <span>معاينة البيانات والتحقق من صحتها</span>
                        </h3>
                        <p class="text-xs text-gray-500">نعرض أول 50 صفاً للتحقق والمراجعة. يرجى التأكد من خلو البيانات
                            الأساسية من الأخطاء.</p>
                    </div>

                    
                    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                        <div
                            class="flex-1 lg:flex-initial px-5 py-3 bg-blue-50/50 border border-blue-100 rounded-2xl text-center shadow-sm">
                            <span class="block text-[10px] font-black text-gray-400 uppercase">إجمالي الصفوف</span>
                            <span class="text-2xl font-black text-blue-600 mt-1 block"
                                x-text="preview.total_rows"></span>
                        </div>
                        <div
                            class="flex-1 lg:flex-initial px-5 py-3 bg-emerald-50/50 border border-emerald-100 rounded-2xl text-center shadow-sm">
                            <span class="block text-[10px] font-black text-gray-400 uppercase">سليمة جاهزة</span>
                            <span class="text-2xl font-black text-emerald-600 mt-1 block"
                                x-text="preview.valid_count"></span>
                        </div>
                        <div
                            class="flex-1 lg:flex-initial px-5 py-3 bg-amber-50/50 border border-amber-100 rounded-2xl text-center shadow-sm">
                            <span class="block text-[10px] font-black text-gray-400 uppercase">مكررة بالعيادة</span>
                            <span class="text-2xl font-black text-amber-600 mt-1 block"
                                x-text="preview.duplicate_count"></span>
                        </div>
                        <div
                            class="flex-1 lg:flex-initial px-5 py-3 bg-rose-50/50 border border-rose-100 rounded-2xl text-center shadow-sm">
                            <span class="block text-[10px] font-black text-gray-400 uppercase">تحتوي أخطاء</span>
                            <span class="text-2xl font-black text-rose-600 mt-1 block"
                                x-text="preview.failed_count"></span>
                        </div>
                    </div>
                </div>

                
                <div
                    class="border border-gray-100 rounded-2xl overflow-hidden flex-1 mb-6 max-h-[380px] overflow-y-auto shadow-sm bg-white">
                    <table class="w-full text-right text-xs">
                        <thead class="bg-gray-800 text-white font-bold sticky top-0 z-10">
                            <tr>
                                <th class="px-5 py-4 font-black">رقم الصف</th>
                                <th class="px-5 py-4 font-black">الاسم بالكامل</th>
                                <th class="px-5 py-4 font-black">رقم الهاتف</th>
                                <th class="px-5 py-4 font-black">تاريخ الميلاد / العمر</th>
                                <th class="px-5 py-4 font-black">الرقم القومي</th>
                                <th class="px-5 py-4 font-black">ملاحظات التحقق</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-medium">
                            
                            <template x-for="item in preview.failed_rows" :key="'fail-' + item.row">
                                <tr class="bg-rose-50/40 hover:bg-rose-50/60 transition-colors">
                                    <td class="px-5 py-3.5 font-black text-rose-600" x-text="item.row"></td>
                                    <td class="px-5 py-3.5 text-gray-850 font-bold" x-text="item.name || '--'"></td>
                                    <td class="px-5 py-3.5 text-gray-600 font-bold" x-text="item.phone || '--'"></td>
                                    <td class="px-5 py-3.5 text-gray-400">--</td>
                                    <td class="px-5 py-3.5 text-gray-400">--</td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-col gap-1 text-[11px] font-black text-rose-700">
                                            <template x-for="err in item.errors" :key="err">
                                                <span class="inline-flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    <span x-text="err"></span>
                                                </span>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            
                            <template x-for="row in preview.duplicate_rows" :key="'dup-' + row.rowNumber">
                                <tr class="bg-amber-50/20 hover:bg-amber-50/40 transition-colors">
                                    <td class="px-5 py-3.5 font-black text-amber-600" x-text="row.rowNumber"></td>
                                    <td class="px-5 py-3.5 text-gray-850 font-bold" x-text="row.name"></td>
                                    <td class="px-5 py-3.5 text-gray-600 font-bold" x-text="row.phone"></td>
                                    <td class="px-5 py-3.5 text-gray-500" x-text="row.birthDate || row.age || '--'">
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-500" x-text="row.nationalId || '--'"></td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-black text-[10px] border border-amber-200/50">
                                            ⚠️ مريض مكرر (موجود مسبقاً)
                                        </span>
                                    </td>
                                </tr>
                            </template>

                            
                            <template x-for="(row, idx) in preview.valid_rows" :key="'val-' + idx">
                                <tr class="hover:bg-gray-55 transition-colors">
                                    <td class="px-5 py-3.5 font-black text-gray-400"
                                        x-text="row.rowNumber || (idx + 2)"></td>
                                    <td class="px-5 py-3.5 text-gray-850 font-bold" x-text="row.name || '--'"></td>
                                    <td class="px-5 py-3.5 text-gray-600 font-bold" x-text="row.phone || '--'"></td>
                                    <td class="px-5 py-3.5 text-gray-500" x-text="row.birthDate || row.age || '--'">
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-500" x-text="row.nationalId || '--'"></td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-black text-[10px] border border-emerald-200/50">
                                            ✅ جاهز للاستيراد
                                        </span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                
                <div class="flex justify-between items-center border-t border-gray-100 pt-6 mt-auto">
                    <button type="button" @click="step = 2"
                        class="px-6 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-all duration-300">السابق</button>
                    <button type="button" @click="step = 4"
                        class="px-8 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 transition-all duration-300">الانتقال
                        للتأكيد</button>
                </div>
            </div>

            
            <div x-show="step === 4" class="p-8 flex-1 flex flex-col justify-center items-center"
                style="display: none;">
                <div class="max-w-2xl w-full">
                    <div class="text-center mb-8">
                        <span class="text-5xl p-4 bg-blue-50/50 rounded-full inline-block">⚙️</span>
                        <h3 class="text-2xl font-black text-gray-800 mt-4">تخصيص وتأكيد خيارات الاستيراد</h3>
                        <p class="text-xs text-gray-500 mt-2">اضبط التفضيلات النهائية لطريقة دمج ومعالجة سجلات المرضى
                        </p>
                    </div>

                    <div class="space-y-6 mb-8">

                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                            <div @click="normalizePhones = !normalizePhones"
                                :class="normalizePhones ? 'border-blue-200 bg-blue-50/10 shadow-sm shadow-blue-500/5' : 'border-gray-200 bg-white hover:border-gray-300'"
                                class="flex items-center justify-between p-5 rounded-2xl border cursor-pointer transition-all duration-300 select-none group">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="text-2xl p-2 bg-blue-50/50 rounded-xl group-hover:scale-105 transition-transform">📞</span>
                                    <div>
                                        <h4 class="text-sm font-black text-gray-850 text-gray-800">توحيد أرقام الهواتف
                                            تلقائياً</h4>
                                        <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">تعديل الصيغ لتطابق
                                            أرقام الموبايل المصرية (01x).</p>
                                    </div>
                                </div>
                                <div class="relative inline-flex items-center shrink-0">
                                    <div class="w-11 h-6 rounded-full transition-colors duration-300"
                                        :class="normalizePhones ? 'bg-blue-600' : 'bg-gray-200'"></div>
                                    <div class="absolute w-5 h-5 bg-white rounded-full transition-transform duration-300 top-[2px]"
                                        :class="normalizePhones ? 'translate-x-[-20px] right-[2px]' : 'translate-x-0 right-[2px]'">
                                    </div>
                                </div>
                            </div>

                            
                            <div @click="saveUnmappedToNotes = !saveUnmappedToNotes"
                                :class="saveUnmappedToNotes ? 'border-blue-200 bg-blue-50/10 shadow-sm shadow-blue-500/5' : 'border-gray-200 bg-white hover:border-gray-300'"
                                class="flex items-center justify-between p-5 rounded-2xl border cursor-pointer transition-all duration-300 select-none group">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="text-2xl p-2 bg-blue-50/50 rounded-xl group-hover:scale-105 transition-transform">📝</span>
                                    <div>
                                        <h4 class="text-sm font-black text-gray-850 text-gray-800">حفظ الأعمدة الإضافية
                                        </h4>
                                        <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">دمج أي أعمدة زائدة
                                            بالملف كفقرة في حقل الملاحظات.</p>
                                    </div>
                                </div>
                                <div class="relative inline-flex items-center shrink-0">
                                    <div class="w-11 h-6 rounded-full transition-colors duration-300"
                                        :class="saveUnmappedToNotes ? 'bg-blue-600' : 'bg-gray-200'"></div>
                                    <div class="absolute w-5 h-5 bg-white rounded-full transition-transform duration-300 top-[2px]"
                                        :class="saveUnmappedToNotes ? 'translate-x-[-20px] right-[2px]' : 'translate-x-0 right-[2px]'">
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="bg-gray-50/30 rounded-3xl p-6 border border-gray-100">
                            <h4
                                class="text-sm font-black text-gray-800 mb-4 text-center sm:text-right flex items-center gap-2">
                                <span class="text-lg">🔁</span>
                                <span>سياسة معالجة السجلات المكررة المكتشفة</span>
                            </h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                
                                <div @click="duplicateStrategy = 'skip'"
                                    :class="duplicateStrategy === 'skip' ? 'border-amber-500 bg-white ring-4 ring-amber-500/5 shadow-md shadow-amber-900/5' : 'border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm'"
                                    class="flex flex-col items-center justify-center p-6 rounded-2xl border cursor-pointer transition-all duration-300 text-center select-none group">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-black text-gray-800">تخطي وعدم الاستيراد (موصى به)</span>
                                    <span class="text-[11px] text-gray-400 mt-2 leading-relaxed max-w-[220px]">تجاهل
                                        السجل المكرر بالكامل لعدم الكتابة فوق بيانات المريض القديمة بالعيادة.</span>
                                </div>

                                
                                <div @click="duplicateStrategy = 'update'"
                                    :class="duplicateStrategy === 'update' ? 'border-blue-500 bg-white ring-4 ring-blue-500/5 shadow-md shadow-blue-900/5' : 'border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm'"
                                    class="flex flex-col items-center justify-center p-6 rounded-2xl border cursor-pointer transition-all duration-300 text-center select-none group">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-3 group-hover:scale-105 transition-transform">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-black text-gray-800">تحديث واستبدال البيانات</span>
                                    <span class="text-[11px] text-gray-400 mt-2 leading-relaxed max-w-[220px]">تحديث
                                        وتعديل سجل المريض القديم بأي بيانات جديدة قادمة من الملف.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex justify-between items-center border-t border-gray-100 pt-6">
                        <button type="button" @click="step = 3"
                            class="px-6 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm shadow-sm hover:shadow transition-all duration-300">السابق</button>
                        <button type="button" @click="confirmImport()" :disabled="importing"
                            class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-black text-sm shadow-lg shadow-emerald-500/10 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 flex items-center gap-2 cursor-pointer">
                            <span x-show="importing"
                                class="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span>
                            <span>تأكيد استيراد السجلات وتخزينها</span>
                        </button>
                    </div>
                </div>
            </div>

            
            <div x-show="step === 5" class="p-8 flex-1 flex flex-col justify-center items-center"
                style="display: none;">
                <div class="max-w-xl w-full text-center">

                    
                    <div x-show="importStatus.status === 'processing' || importStatus.status === 'pending'">
                        <div class="mb-6 flex justify-center">
                            <div class="relative">
                                <span class="text-5xl animate-spin inline-block">⚙️</span>
                                <div class="absolute -inset-1 rounded-full bg-blue-500/10 animate-pulse"></div>
                            </div>
                        </div>
                        <h3 class="text-2xl font-black text-gray-800 mb-2">جاري استيراد سجلات المرضى...</h3>
                        <p class="text-sm text-gray-500 mb-8 leading-relaxed">
                            يرجى عدم إغلاق الصفحة أو تحديثها حتى تكتمل العملية بالكامل لضمان سلامة تخزين البيانات.
                        </p>

                        
                        <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden mb-4 shadow-inner relative">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-full rounded-full transition-all duration-500 shadow-md shadow-blue-500/20"
                                :style="'width: ' + (importStatus.total_rows > 0 ? (importStatus.imported_count / importStatus.total_rows * 100) : 0) + '%'">
                            </div>
                        </div>

                        <div class="flex justify-between text-xs font-black text-gray-500 px-1">
                            <span x-text="'تمت معالجة: ' + importStatus.imported_count + ' مريض'"></span>
                            <span x-text="'العدد الكلي: ' + importStatus.total_rows + ' صف'"></span>
                        </div>
                    </div>

                    
                    <div x-show="importStatus.status === 'completed'">
                        <div class="mb-6 flex justify-center">
                            <div class="relative">
                                <span
                                    class="text-6xl p-5 bg-emerald-50 rounded-3xl animate-bounce inline-block shadow-sm">🎉</span>
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-500 rounded-full animate-ping">
                                </div>
                            </div>
                        </div>
                        <h3 class="text-2xl font-black text-gray-800 mb-2">اكتمل استيراد المرضى بنجاح!</h3>
                        <p class="text-sm text-gray-500 mb-8">لقد تم حفظ البيانات وتحديث قائمة المرضى وسجلات الحجز
                            بنجاح.</p>

                        
                        <div
                            class="grid grid-cols-4 gap-4 mb-8 bg-gray-50/50 p-5 rounded-2xl border border-gray-100 shadow-inner">
                            <div class="text-center border-l border-gray-200 last:border-0">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">مستورد</span>
                                <span class="text-xl font-black text-emerald-600 mt-1 block"
                                    x-text="importStatus.imported_count"></span>
                            </div>
                            <div class="text-center border-l border-gray-200 last:border-0">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">مكرر متخطى</span>
                                <span class="text-xl font-black text-amber-600 mt-1 block"
                                    x-text="importStatus.skipped_count"></span>
                            </div>
                            <div class="text-center border-l border-gray-200 last:border-0">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">فشل استيراده</span>
                                <span class="text-xl font-black text-rose-600 mt-1 block"
                                    x-text="importStatus.failed_count"></span>
                            </div>
                            <div class="text-center">
                                <span class="block text-[10px] font-black text-gray-400 uppercase">نسبة النجاح</span>
                                <span class="text-xl font-black text-blue-600 mt-1 block"
                                    x-text="importStatus.success_rate + '%'"></span>
                            </div>
                        </div>

                        
                        <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                            <a href="<?php echo e(route('patients.index')); ?>"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-sm shadow-lg shadow-blue-500/10 hover:shadow-xl transition-all duration-300">
                                <span>👤 الذهاب لقائمة المرضى</span>
                            </a>

                            <template x-if="importStatus.failed_count > 0">
                                <a :href="'/patients/import/' + batchUuid + '/failed-export'"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/60 font-black text-sm shadow-sm transition-all duration-300">
                                    <span>⚠️ تحميل تقرير الأخطاء</span>
                                </a>
                            </template>
                        </div>
                    </div>

                    
                    <div x-show="importStatus.status === 'failed'">
                        <div class="mb-6 flex justify-center">
                            <span class="text-6xl p-5 bg-rose-50 rounded-3xl inline-block shadow-sm">❌</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-800 mb-2">فشل استيراد الملف!</h3>
                        <p class="text-sm text-gray-500 mb-8 leading-relaxed">
                            حدث خطأ غير متوقع أثناء معالجة الملف واستخراج البيانات. يرجى التحقق من صياغة الملف والمحاولة
                            مرة أخرى.
                        </p>

                        <button type="button" @click="resetWizard()"
                            class="px-8 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition-all duration-300 cursor-pointer">إعادة
                            المحاولة</button>
                    </div>

                </div>
            </div>

        </div>

        
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-blue-900/5 border border-gray-100">
            <h3 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
                <span>🕒</span>
                <span>سجل عمليات الاستيراد السابقة</span>
            </h3>

            <?php if($imports->isEmpty()): ?>
                <div class="text-center py-8 text-gray-405 text-sm font-bold">
                    لا توجد عمليات استيراد سابقة مسجلة.
                </div>
            <?php else: ?>
                <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-sm bg-white">
                    <table class="w-full text-right text-xs">
                        <thead class="bg-gray-800 text-white font-bold">
                            <tr>
                                <th class="px-5 py-4 font-black">اسم الملف الأصلي</th>
                                <th class="px-5 py-4 font-black">تاريخ العملية</th>
                                <th class="px-5 py-4 font-black">حجم الملف</th>
                                <th class="px-5 py-4 font-black">إجمالي الصفوف</th>
                                <th class="px-5 py-4 font-black">تم استيراده</th>
                                <th class="px-5 py-4 font-black">أخطاء ومستبعد</th>
                                <th class="px-5 py-4 font-black">حالة الاستيراد</th>
                                <th class="px-5 py-4 font-black text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 font-medium">
                            <?php $__currentLoopData = $imports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-gray-800"><?php echo e($imp->original_filename); ?></td>
                                    <td class="px-5 py-3.5 text-gray-500"><?php echo e($imp->created_at->format('Y-m-d H:i')); ?></td>
                                    <td class="px-5 py-3.5 text-gray-500">
                                        <?php echo e(number_format($imp->file_size_bytes / 1024, 1)); ?> KB
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-700 font-black"><?php echo e($imp->total_rows); ?></td>
                                    <td class="px-5 py-3.5 text-emerald-600 font-black"><?php echo e($imp->imported_count); ?></td>
                                    <td class="px-5 py-3.5 text-rose-500 font-black">
                                        <?php echo e($imp->failed_count + $imp->skipped_count); ?>

                                    </td>
                                    <td class="px-5 py-3.5">
                                        <?php
                                            $badge = $imp->status_badge;
                                        ?>
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black
                                                    <?php echo e($badge['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ''); ?>

                                                    <?php echo e($badge['color'] === 'amber' ? 'bg-amber-50 text-amber-700 border border-amber-100' : ''); ?>

                                                    <?php echo e($badge['color'] === 'blue' ? 'bg-blue-50 text-blue-700 border border-blue-100' : ''); ?>

                                                    <?php echo e($badge['color'] === 'rose' ? 'bg-rose-50 text-rose-700 border border-rose-100' : ''); ?>">
                                            <span><?php echo e($badge['icon']); ?></span>
                                            <span><?php echo e($badge['label']); ?></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <?php if($imp->failed_count > 0): ?>
                                            <a href="<?php echo e(route('patients.import.failed-export', $imp->batch_uuid)); ?>"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-black border border-rose-100 transition-all">
                                                <span>⚠️ تحميل الأخطاء</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400">لا توجد أخطاء</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="mt-4">
                    <?php echo e($imports->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <script>
        function importWizard() {
            return {
                step: 1,
                dragOver: false,
                selectedFile: null,
                uploading: false,
                previewing: false,
                importing: false,
                batchUuid: '',
                headers: [],
                mapping: {},
                normalizePhones: true,
                saveUnmappedToNotes: true,
                duplicateStrategy: 'skip',
                pollingInterval: null,
                preview: {
                    total_rows: 0,
                    valid_count: 0,
                    duplicate_count: 0,
                    failed_count: 0,
                    valid_rows: [],
                    duplicate_rows: [],
                    failed_rows: []
                },
                importStatus: {
                    status: 'pending',
                    total_rows: 0,
                    imported_count: 0,
                    skipped_count: 0,
                    failed_count: 0,
                    duplicate_count: 0,
                    success_rate: 0
                },
                systemFields: [
                    { key: 'name', label: 'الاسم بالكامل', required: true, icon: '👤', desc: 'الاسم الكامل للمريض كما يظهر في سجلات العيادة والحجز' },
                    { key: 'phone', label: 'رقم الهاتف', required: true, icon: '📞', desc: 'رقم الهاتف الأساسي للتواصل ومنع تكرار الحالات' },
                    { key: 'age', label: 'العمر (سنوات)', required: false, icon: '🔢', desc: 'عمر المريض بالسنوات وسيتم تخزينه في ملف المريض' },
                    { key: 'birth_date', label: 'تاريخ الميلاد', required: false, icon: '📅', desc: 'تاريخ الميلاد لحساب عمر المريض تلقائياً وبدقة متجددة' },
                    { key: 'gender', label: 'الجنس (ذكر/أنثى)', required: false, icon: '⚧', desc: 'تحديد جنس المريض لتنظيم البيانات الطبية والإحصائية' },
                    { key: 'blood_type', label: 'فصيلة الدم', required: false, icon: '🩸', desc: 'فصيلة دم المريض للحالات الطبية الطارئة والتحاليل' },
                    { key: 'national_id', label: 'الرقم القومي (14 رقم)', required: false, icon: '💳', desc: 'الرقم القومي للمريض لضمان عدم التكرار والتحقق الفريد' },
                    { key: 'address', label: 'العنوان', required: false, icon: '📍', desc: 'عنوان السكن الحالي للمريض بالتفصيل' },
                    { key: 'chronic_diseases', label: 'الأمراض المزمنة', required: false, icon: '🩺', desc: 'مثل السكري والضغط، لتسجيلها تلقائياً كحالات سريرية نشطة' },
                    { key: 'allergies', label: 'الحساسية', required: false, icon: '🛡️', desc: 'لتنبيه الطبيب عند كتابة الوصفات الطبية والمضادات' },
                    { key: 'notes', label: 'ملاحظات', required: false, icon: '📝', desc: 'ملاحظات إضافية ترغب في إلحاقها بملف المريض' }
                ],

                handleFileSelect(event) {
                    const files = event.target.files;
                    if (files.length > 0) {
                        this.selectedFile = files[0];
                    }
                },

                handleDrop(event) {
                    this.dragOver = false;
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        this.selectedFile = files[0];
                    }
                },

                formatSize(bytes) {
                    if (bytes === 0) return '0 Bytes';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                },

                uploadFile() {
                    if (!this.selectedFile) return;
                    this.uploading = true;

                    const formData = new FormData();
                    formData.append('file', this.selectedFile);

                    fetch('<?php echo e(route("patients.import.upload")); ?>', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                        .then(res => {
                            if (res.status === 419) throw new Error('انتهت صلاحية الجلسة. يرجى تحديث الصفحة والمحاولة مجددًا.');
                            if (res.status === 413) throw new Error('حجم الملف كبير جدًا. الحد الأقصى 5 ميجابايت.');
                            if (!res.ok && res.status !== 422) throw new Error('خطأ في الخادم (' + res.status + '). يرجى المحاولة لاحقاً.');
                            return res.json();
                        })
                        .then(data => {
                            this.uploading = false;
                            if (data.success) {
                                this.batchUuid = data.batch_uuid;
                                this.headers = data.headers;
                                this.mapping = data.detected_mapping || {};

                                // Initialize unmapped system fields empty
                                this.systemFields.forEach(f => {
                                    if (!this.mapping[f.key]) {
                                        this.mapping[f.key] = '';
                                    }
                                });

                                this.step = 2;
                            } else {
                                alert(data.message || 'حدث خطأ أثناء رفع الملف.');
                            }
                        })
                        .catch(err => {
                            this.uploading = false;
                            alert(err.message || 'حدث خطأ أثناء رفع الملف، يرجى المحاولة لاحقاً.');
                        });
                },

                generatePreview() {
                    this.previewing = true;

                    fetch('<?php echo e(route("patients.import.preview")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            batch_uuid: this.batchUuid,
                            mapping: this.mapping,
                            duplicate_strategy: this.duplicateStrategy,
                            normalize_phones: this.normalizePhones,
                            save_unmapped_to_notes: this.saveUnmappedToNotes
                        })
                    })
                        .then(res => {
                            if (res.status === 419) throw new Error('انتهت صلاحية الجلسة. يرجى تحديث الصفحة والمحاولة مجددًا.');
                            if (!res.ok && res.status !== 422) throw new Error('خطأ في الخادم (' + res.status + '). يرجى المحاولة لاحقاً.');
                            return res.json();
                        })
                        .then(data => {
                            this.previewing = false;
                            if (data.success) {
                                this.preview = data;
                                this.step = 3;
                            } else {
                                alert(data.message || 'حدث خطأ أثناء استخراج المعاينة.');
                            }
                        })
                        .catch(err => {
                            this.previewing = false;
                            alert(err.message || 'فشل الاتصال بالخادم لمعاينة البيانات.');
                        });
                },

                confirmImport() {
                    this.importing = true;
                    this.importStatus.status = 'processing';
                    this.step = 5;

                    fetch('<?php echo e(route("patients.import.confirm")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            batch_uuid: this.batchUuid,
                            mapping: this.mapping,
                            duplicate_strategy: this.duplicateStrategy,
                            normalize_phones: this.normalizePhones,
                            save_unmapped_to_notes: this.saveUnmappedToNotes
                        })
                    })
                        .then(res => {
                            if (res.status === 419) throw new Error('انتهت صلاحية الجلسة. يرجى تحديث الصفحة والمحاولة مجددًا.');
                            if (!res.ok && res.status !== 422) throw new Error('خطأ في الخادم (' + res.status + '). يرجى المحاولة لاحقاً.');
                            return res.json();
                        })
                        .then(data => {
                            this.importing = false;
                            if (data.success) {
                                if (data.async) {
                                    // Background job started, poll status
                                    this.startPolling();
                                } else {
                                    // Synchronous import completed immediately
                                    this.importStatus.status = 'completed';
                                    this.importStatus.total_rows = data.summary.total_rows;
                                    this.importStatus.imported_count = data.summary.imported_count;
                                    this.importStatus.skipped_count = data.summary.skipped_count;
                                    this.importStatus.failed_count = data.summary.failed_count;
                                    this.importStatus.duplicate_count = data.summary.duplicate_count;
                                    this.importStatus.success_rate = this.importStatus.total_rows > 0 ?
                                        Math.round((this.importStatus.imported_count / this.importStatus.total_rows) * 100 * 10) / 10 : 0;
                                }
                            } else {
                                this.importStatus.status = 'failed';
                            }
                        })
                        .catch(err => {
                            this.importing = false;
                            this.importStatus.status = 'failed';
                        });
                },

                startPolling() {
                    this.pollStatus();
                    this.pollingInterval = setInterval(() => {
                        this.pollStatus();
                    }, 2000);
                },

                pollStatus() {
                    fetch('<?php echo e(route('patients.import.status', ':uuid')); ?>'.replace(':uuid', this.batchUuid))
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.importStatus = data;
                                if (data.status === 'completed' || data.status === 'failed') {
                                    clearInterval(this.pollingInterval);
                                }
                            }
                        })
                        .catch(err => {
                            clearInterval(this.pollingInterval);
                        });
                },

                resetWizard() {
                    this.step = 1;
                    this.selectedFile = null;
                    this.batchUuid = '';
                    this.headers = [];
                    this.mapping = {};
                    this.importStatus.status = 'pending';
                    if (this.pollingInterval) {
                        clearInterval(this.pollingInterval);
                    }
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/import.blade.php ENDPATH**/ ?>