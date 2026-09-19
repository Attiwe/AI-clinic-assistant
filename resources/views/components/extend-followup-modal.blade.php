<!-- Unified Extend Follow-Up Duration Modal (High-End UX/UI Custom Dialog) -->
<div x-data="{
        isOpen: false,
        actionUrl: '',
        patientName: '',
        currentExpiresText: '',
        days: 7,
        customDays: '',
        
        init() {
            window.addEventListener('open-global-extend-followup-modal', (e) => {
                this.actionUrl = e.detail.actionUrl;
                this.patientName = e.detail.patientName || 'المريض';
                this.currentExpiresText = e.detail.currentExpiresText || '';
                this.days = e.detail.defaultDays || 7;
                this.customDays = '';
                this.isOpen = true;
            });
        },

        selectDays(d) {
            this.days = d;
            this.customDays = '';
        },

        onCustomInput() {
            if (this.customDays && parseInt(this.customDays) > 0) {
                this.days = parseInt(this.customDays);
            }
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
          class="relative bg-white rounded-2xl sm:rounded-3xl max-w-lg w-full mx-3 sm:mx-4 overflow-hidden border border-gray-100 shadow-2xl p-5 sm:p-7 md:p-8 z-10 text-right"
          dir="rtl">
          
          <form :action="actionUrl" method="POST" class="space-y-4 sm:space-y-5">
              @csrf

              <!-- Header with Icon -->
              <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                  <div class="flex h-11 w-11 sm:h-12 sm:w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0 text-lg sm:text-xl shadow-inner">
                      <x-icon name="hourglass-half" class="w-6 h-6 text-emerald-600" />
                  </div>
                  <div class="min-w-0 flex-1">
                      <h3 class="text-sm sm:text-base font-extrabold text-gray-900 truncate">زيادة مدة المتابعة للمريض</h3>
                      <p class="text-xs text-gray-500 font-medium truncate" x-text="patientName"></p>
                  </div>
                  <button type="button" @click="isOpen = false" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-xl hover:bg-gray-100 transition-colors shrink-0">
                      <x-icon name="x-mark" class="w-5 h-5" />
                  </button>
              </div>

              <!-- Current Expiration Banner -->
              <template x-if="currentExpiresText">
                  <div class="bg-blue-50/60 border border-blue-100/80 rounded-2xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-2 text-xs">
                      <span class="text-blue-700 font-semibold">حالة المتابعة الحالية:</span>
                      <span class="font-bold text-blue-900" x-text="currentExpiresText"></span>
                  </div>
              </template>

              <!-- Quick Days Selection -->
              <div class="space-y-2">
                  <label class="block text-xs font-bold text-gray-700">اختر عدد الأيام الإضافية:</label>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                      <button type="button" 
                              @click="selectDays(3)" 
                              :class="days === 3 && !customDays ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-emerald-50 hover:text-emerald-700'"
                              class="py-2.5 px-2 rounded-xl text-xs font-extrabold border transition-all text-center cursor-pointer">
                          +3 أيام
                      </button>
                      <button type="button" 
                              @click="selectDays(7)" 
                              :class="days === 7 && !customDays ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-emerald-50 hover:text-emerald-700'"
                              class="py-2.5 px-2 rounded-xl text-xs font-extrabold border transition-all text-center cursor-pointer">
                          +7 أيام
                      </button>
                      <button type="button" 
                              @click="selectDays(14)" 
                              :class="days === 14 && !customDays ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-emerald-50 hover:text-emerald-700'"
                              class="py-2.5 px-2 rounded-xl text-xs font-extrabold border transition-all text-center cursor-pointer">
                          +14 يوم
                      </button>
                      <button type="button" 
                              @click="selectDays(30)" 
                              :class="days === 30 && !customDays ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-emerald-50 hover:text-emerald-700'"
                              class="py-2.5 px-2 rounded-xl text-xs font-extrabold border transition-all text-center cursor-pointer">
                          +30 يوم
                      </button>
                  </div>
              </div>

              <!-- Custom Days Input -->
              <div class="space-y-1.5">
                  <label for="modal-custom-days" class="block text-xs font-semibold text-gray-600">أو أدخل عدد أيام مخصص:</label>
                  <div class="relative">
                      <input type="number" 
                             id="modal-custom-days"
                             min="1" 
                             max="180" 
                             placeholder="مثال: 10" 
                             x-model="customDays"
                             @input="onCustomInput"
                             class="w-full rounded-xl border border-gray-200 py-2.5 px-3 text-xs focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none">
                      <span class="absolute left-3 top-2.5 text-xs text-gray-400 pointer-events-none">يوم</span>
                  </div>
              </div>

              <input type="hidden" name="days" :value="days">

              <!-- Summary text -->
              <div class="text-xs text-gray-500 bg-gray-50 rounded-xl p-3 border border-gray-100 flex items-center gap-2">
                  <x-icon name="lightbulb" class="w-4 h-4 text-emerald-600 shrink-0" />
                  <span>
                      سيتم تمديد فترة المتابعة وتفعيل شات المريض بمقدار 
                      <strong class="text-emerald-700 font-bold" x-text="days + ' يوم'"></strong>.
                  </span>
              </div>

              <!-- Action Buttons -->
              <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 pt-2">
                  <button type="button" 
                          @click="isOpen = false" 
                          class="px-5 py-2.5 sm:py-3 rounded-2xl bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200/80 font-extrabold text-xs transition-all cursor-pointer text-center">
                      إلغاء
                  </button>
                  <button type="submit" 
                          class="flex-1 px-5 py-2.5 sm:py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/10 hover:shadow-lg transition-all cursor-pointer text-center inline-flex items-center justify-center gap-2">
                      <x-icon name="clock" class="w-4 h-4 text-white" />
                      تأكيد زيادة المدة
                  </button>
              </div>
          </form>
     </div>
</div>

<script>
    window.openExtendModal = (actionUrl, patientName = '', currentExpiresText = '', defaultDays = 7) => {
        window.dispatchEvent(new CustomEvent('open-global-extend-followup-modal', {
            detail: { actionUrl, patientName, currentExpiresText, defaultDays }
        }));
    };
</script>
