<!-- Unified Deletion Confirmation Modal (High-End UX/UI Custom Dialog) -->
<div x-data="{
        isOpen: false,
        title: '',
        message: '',
        formToSubmit: null,
        
        init() {
            window.addEventListener('open-global-delete-modal', (e) => {
                this.formToSubmit = e.detail.form;
                this.title = e.detail.title;
                this.message = e.detail.message;
                this.isOpen = true;
            });
        },
        
        submitDelete() {
            if (this.formToSubmit) {
                this.formToSubmit.submit();
            }
            this.isOpen = false;
        }
     }"
     x-show="isOpen"
     @keydown.escape.window="isOpen = false"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto"
     x-cloak
     style="display: none;">
     
     <!-- Backdrop Overlay -->
     <div x-show="isOpen"
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0"
          x-transition:enter-end="opacity-100"
          x-transition:leave="transition ease-in duration-200"
          x-transition:leave-start="opacity-100"
          x-transition:leave-end="opacity-0"
          @click="isOpen = false"
          class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

     <!-- Modal Dialog Content -->
     <div x-show="isOpen"
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave="transition ease-in duration-200"
          x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          class="relative bg-white rounded-3xl max-w-md w-full mx-4 overflow-hidden border border-gray-100 shadow-2xl p-6 md:p-8 z-10 text-center"
          dir="rtl">
          
          <!-- Icon Container -->
          <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 border border-rose-100/50 mb-5">
              <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
          </div>

          <!-- Text Content -->
          <h3 class="text-lg font-bold text-gray-900 text-center mb-2" x-text="title"></h3>
          <p class="text-sm text-gray-500 text-center leading-relaxed mb-6" x-text="message"></p>

          <!-- Action Buttons -->
          <div class="flex items-center gap-3">
              <button type="button" 
                      @click="submitDelete()" 
                      class="flex-1 px-5 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-sm transition-all shadow-md shadow-rose-600/10 hover:shadow-lg cursor-pointer">
                  حذف نهائي
              </button>
              <button type="button" 
                      @click="isOpen = false" 
                      class="flex-1 px-5 py-3 rounded-2xl bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200/80 font-extrabold text-sm transition-all cursor-pointer">
                  إلغاء
              </button>
          </div>
     </div>
</div>

<script>
    window.openDeleteModal = (form, titleText = 'تأكيد الحذف', messageText = '') => {
        window.dispatchEvent(new CustomEvent('open-global-delete-modal', {
            detail: { form, title: titleText, message: messageText }
        }));
    };
</script>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/components/delete-modal.blade.php ENDPATH**/ ?>