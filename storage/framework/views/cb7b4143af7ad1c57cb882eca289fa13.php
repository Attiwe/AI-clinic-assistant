<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['patient']));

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

foreach (array_filter((['patient']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ 
    loading: false, 
    insights: null,
    loaded: false,
    fetchInsights() {
        if (this.loaded && this.insights) return;
        this.loading = true;
        fetch('<?php echo e(route('intelligence.patient-insights', $patient->id)); ?>')
            .then(res => res.json())
            .then(data => {
                this.insights = data.insights;
                this.loading = false;
                this.loaded = true;
            })
            .catch(() => { this.loading = false; });
    }
}" x-intersect.once="fetchInsights()" class="bg-white overflow-hidden shadow rounded-lg border border-indigo-100">
    <div class="p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                <svg class="h-5 w-5 text-indigo-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                رؤى الذكاء الاصطناعي (AI Insights)
            </h3>
            <button @click="loaded = false; fetchInsights()" class="text-sm text-indigo-600 hover:text-indigo-900 cursor-pointer">تحديث</button>
        </div>


        <template x-if="loading">
            <div class="flex justify-center py-4">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-500"></div>
            </div>
        </template>

        <template x-if="!loading && insights">
            <div class="space-y-4">
                <!-- Trend Warnings -->
                <template x-if="insights.trends.has_trends">
                    <div class="space-y-2">
                        <template x-for="warning in insights.trends.trend_warnings" :key="warning.type">
                            <div :class="warning.severity === 'warning' ? 'bg-yellow-50 border-yellow-200 text-yellow-800' : 'bg-red-50 border-red-200 text-red-800'"
                                class="p-3 rounded-md border flex items-start">
                                <svg class="h-5 w-5 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span class="text-sm font-medium" x-text="warning.message"></span>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!insights.trends.has_trends">
                    <p class="text-sm text-gray-500 italic">لا توجد مخاطر مكتشفة حالياً في اتجاهات المريض.</p>
                </template>

                <div class="pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400" x-text="insights.summary"></p>
                </div>
            </div>
        </template>
    </div>
</div><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/ai-insights-card.blade.php ENDPATH**/ ?>