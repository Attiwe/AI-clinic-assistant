<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['fileId', 'existingAnalysis' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['fileId', 'existingAnalysis' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ 
    loading: false, 
    analysis: <?php echo \Illuminate\Support\Js::from($existingAnalysis)->toHtml() ?>,
    error: null,
    showModal: false,
    analyze() {
        this.loading = true;
        this.error = null;
        fetch('<?php echo e(route('intelligence.analyze-file', $fileId)); ?>', {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(async res => {
            const text = await res.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Non-JSON response:', text);
                throw new Error('الخادم أعاد استجابة غير صالحة (ليس JSON). تأكد من الـ Console.');
            }
            if (!res.ok) throw new Error(data.message || 'خطأ HTTP: ' + res.status);
            return data;
        })
        .then(data => {
            if(data.status === 'success') {
                this.analysis = data.data;
                this.showModal = true;
            } else {
                throw new Error(data.message || 'فشل التحليل');
            }
            this.loading = false;
        })
        .catch(err => {
            console.error(err);
            this.error = err.message;
            this.loading = false;
        });
    },
    getFollowUpColor() {
        if (!this.analysis || !this.analysis.follow_up_level) return '';
        const colors = {
            normal: 'text-green-600',
            routine: 'text-yellow-600',
            review: 'text-orange-600',
            urgent: 'text-red-600'
        };
        return colors[this.analysis.follow_up_level] || '';
    },
    getFollowUpIcon() {
        if (!this.analysis || !this.analysis.follow_up_level) return '';
        const icons = { normal: '🟢', routine: '🟡', review: '🟠', urgent: '🔴' };
        return icons[this.analysis.follow_up_level] || '';
    }
}" class="mt-2">

    
    <div class="flex items-center gap-2">
        
        <template x-if="!analysis">
            <div>
                <button @click="analyze()" :disabled="loading" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
                    <template x-if="!loading">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                            تحليل ذكي بالذكاء الاصطناعي
                        </span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-1">
                            <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            جاري التحليل...
                        </span>
                    </template>
                </button>
                <template x-if="error">
                    <p class="text-[10px] text-red-600 mt-1 font-bold" x-text="error"></p>
                </template>
            </div>
        </template>

        
        <template x-if="analysis">
            <button @click="showModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md shadow-sm border transition-all duration-200 hover:shadow-md"
                :class="{
                    'bg-green-50 text-green-700 border-green-300 hover:bg-green-100': analysis.follow_up_level === 'normal',
                    'bg-yellow-50 text-yellow-700 border-yellow-300 hover:bg-yellow-100': analysis.follow_up_level === 'routine',
                    'bg-orange-50 text-orange-700 border-orange-300 hover:bg-orange-100': analysis.follow_up_level === 'review',
                    'bg-red-50 text-red-700 border-red-300 hover:bg-red-100': analysis.follow_up_level === 'urgent',
                    'bg-indigo-50 text-indigo-700 border-indigo-300 hover:bg-indigo-100': !analysis.follow_up_level
                }">
                <span x-text="getFollowUpIcon() || '🧬'"></span>
                <span>عرض نتائج التحليل الذكي</span>
            </button>
        </template>
    </div>

    
    <template x-if="analysis">
        <div x-show="showModal" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto" 
            style="display: none;">
            
            
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="showModal = false"></div>
            
            
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="showModal"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                    class="relative bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[85vh] overflow-hidden"
                    @click.away="showModal = false"
                    @keydown.escape.window="showModal = false">
                    
                    
                    <div class="bg-gradient-to-l from-indigo-600 to-indigo-800 px-6 py-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-white font-bold text-sm flex items-center gap-2">
                                🧬 نتائج التحليل الذكي
                            </h3>
                            <template x-if="analysis.test_name">
                                <p class="text-indigo-200 text-xs mt-0.5" x-text="analysis.test_name"></p>
                            </template>
                        </div>
                        <button @click="showModal = false" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    
                    <div class="overflow-y-auto max-h-[calc(85vh-8rem)] p-6 space-y-4">

                        
                        <template x-if="analysis.follow_up_level">
                            <div class="p-3 rounded-lg text-sm font-bold text-center"
                                :class="{
                                    'bg-green-50 text-green-800 border-2 border-green-300': analysis.follow_up_level === 'normal',
                                    'bg-yellow-50 text-yellow-800 border-2 border-yellow-300': analysis.follow_up_level === 'routine',
                                    'bg-orange-50 text-orange-800 border-2 border-orange-300': analysis.follow_up_level === 'review',
                                    'bg-red-50 text-red-800 border-2 border-red-300': analysis.follow_up_level === 'urgent'
                                }">
                                <span class="text-lg" x-text="getFollowUpIcon()"></span>
                                <span class="mr-1" x-text="analysis.follow_up_label || 'مستوى المتابعة: ' + analysis.follow_up_level"></span>
                            </div>
                        </template>

                        
                        <template x-if="analysis.general_condition">
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                                <h4 class="text-xs font-bold text-slate-700 mb-2 flex items-center gap-1">
                                    📋 الحالة العامة
                                </h4>
                                <p class="text-sm text-slate-600 leading-relaxed" x-text="analysis.general_condition"></p>
                            </div>
                        </template>

                        
                        <template x-if="analysis.observations && analysis.observations.length">
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                                <h4 class="text-xs font-bold text-amber-800 mb-2 flex items-center gap-1">
                                    ⚡ أبرز الملاحظات
                                </h4>
                                <ul class="space-y-2">
                                    <template x-for="(obs, index) in analysis.observations" :key="index">
                                        <li class="text-sm text-amber-700 flex items-start gap-2">
                                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                                            <span x-text="obs"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        
                        <template x-if="analysis.parameters && analysis.parameters.length">
                            <div>
                                <h4 class="text-xs font-bold text-slate-700 mb-2 flex items-center gap-1">
                                    📊 تفاصيل القيم
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <template x-for="(param, index) in analysis.parameters" :key="index">
                                        <div class="bg-white p-3 rounded-lg border flex items-center justify-between"
                                            :class="{
                                                'border-green-200': param.status === 'normal',
                                                'border-red-200': param.status === 'high',
                                                'border-blue-200': param.status === 'low',
                                                'border-yellow-200': param.status === 'needs_follow_up'
                                            }">
                                            <div>
                                                <p class="text-xs font-bold text-slate-700" x-text="param.name"></p>
                                                <p class="text-sm text-slate-500 mt-0.5">
                                                    <span x-text="param.value"></span>
                                                    <span class="text-xs" x-text="param.unit"></span>
                                                </p>
                                            </div>
                                            <span class="text-xs font-bold px-2 py-1 rounded-full"
                                                :class="{
                                                    'bg-green-100 text-green-700': param.status === 'normal',
                                                    'bg-red-100 text-red-700': param.status === 'high',
                                                    'bg-blue-100 text-blue-700': param.status === 'low',
                                                    'bg-yellow-100 text-yellow-700': param.status === 'needs_follow_up'
                                                }"
                                                x-text="param.status === 'normal' ? 'طبيعي' : (param.status === 'high' ? 'مرتفع' : (param.status === 'low' ? 'منخفض' : 'يحتاج متابعة'))">
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                    </div>

                    
                    <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t">
                        <p class="text-[10px] text-gray-400">تم التحليل بواسطة الذكاء الاصطناعي — النتائج استرشادية</p>
                        <button @click="showModal = false" class="px-4 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            إغلاق
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/ai-file-analyzer.blade.php ENDPATH**/ ?>