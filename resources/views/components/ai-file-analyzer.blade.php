@props(['fileId', 'existingAnalysis' => null])

<div x-data="{ 
    loading: false, 
    analysis: @js($existingAnalysis),
    error: null,
    analyze() {
        this.loading = true;
        this.error = null;
        fetch('{{ route('intelligence.analyze-file', $fileId) }}', {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
            } else {
                throw new Error(data.message || 'فشل التحليل');
            }
            this.loading = false;
        })
        .catch(err => {
            console.error(err);
            this.error = err.message;
            this.loading = false;
            alert('خطأ في التحليل: ' + err.message);
        });
    }
}" class="mt-2">
    <template x-if="!analysis">
        <button @click="analyze()" :disabled="loading" class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <span x-show="!loading">تحليل ذكي بالذكاء الاصطناعي</span>
            <span x-show="loading">جاري التحليل...</span>
        </button>
        <template x-if="error">
            <p class="text-[10px] text-red-600 mt-1 font-bold" x-text="error"></p>
        </template>
    </template>

    <template x-if="analysis">
        <div class="bg-indigo-50 p-3 rounded-md border border-indigo-100 mt-2">
            <h4 class="text-xs font-bold text-indigo-800 mb-1">نتائج التحليل الذكي:</h4>
            <p class="text-xs text-indigo-700 mb-2" x-text="analysis.impression || analysis.raw_result"></p>
            
            <template x-if="analysis.parameters">
                <div class="grid grid-cols-2 gap-2">
                    <template x-for="param in analysis.parameters">
                        <div class="text-[10px] bg-white p-1 rounded border border-indigo-50">
                            <span class="font-bold" x-text="param.name"></span>: 
                            <span x-text="param.value"></span> <span x-text="param.unit"></span>
                            <span :class="param.status === 'high' ? 'text-red-500' : (param.status === 'low' ? 'text-blue-500' : 'text-green-500')" x-text="'(' + param.status + ')'"></span>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </template>
</div>
