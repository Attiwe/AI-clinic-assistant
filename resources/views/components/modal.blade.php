@props(['name', 'title' => ''])

<div x-data="{ open: false }" 
     x-show="open" 
     @keydown.escape.window="open = false"
     @open-modal.window="if ($event.detail === '{{ $name }}') open = true"
     @close-modal.window="if ($event.detail === '{{ $name }}') open = false"
     class="fixed inset-0 z-50 overflow-y-auto" 
     style="display: none;">
     
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 transition-opacity" @click="open = false" x-show="open" x-transition.opacity></div>

    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg transform rounded-2xl bg-white p-6 text-right shadow-xl transition-all"
             x-show="open" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
             
            <div class="flex items-center justify-between border-b pb-4 mb-4">
                <h3 class="text-lg font-bold text-gray-900">{{ $title }}</h3>
                <button @click="open = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <div>
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
