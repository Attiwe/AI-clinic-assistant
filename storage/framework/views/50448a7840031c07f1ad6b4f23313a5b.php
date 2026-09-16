<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['prescription']));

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

foreach (array_filter((['prescription']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ 
    loading: false, 
    signature: <?php echo \Illuminate\Support\Js::from($prescription->extra_data['digital_signature'] ?? null)->toHtml() ?>,
    sign() {
        this.loading = true;
        fetch('<?php echo e(route('intelligence.sign-prescription', $prescription->id)); ?>', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                this.signature = { hash: data.signature, signed_at: data.signed_at };
            }
            this.loading = false;
        });
    }
}" class="mt-4 border-t pt-4">
    <template x-if="!signature">
        <button @click="sign()" :disabled="loading" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <svg class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
            </svg>
            <span x-show="!loading">توقيع الروشتة رقمياً</span>
            <span x-show="loading">جاري التوقيع...</span>
        </button>
    </template>

    <template x-if="signature">
        <div class="flex items-center space-x-3 bg-gray-50 p-3 rounded-lg border border-dashed border-gray-300">
            <div class="flex-shrink-0">
                <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04c0 4.833 1.89 9.213 4.979 12.423l3.639 3.647 3.639-3.647c3.09-3.21 4.979-7.59 4.979-12.423z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-900">موثقة رقمياً (Digitally Signed)</p>
                <p class="text-[10px] text-gray-500 font-mono" x-text="'ID: ' + signature.hash.substring(0, 16) + '...'"></p>
                <p class="text-[10px] text-gray-400" x-text="'تاريخ التوقيع: ' + signature.signed_at"></p>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/digital-signature-stamp.blade.php ENDPATH**/ ?>