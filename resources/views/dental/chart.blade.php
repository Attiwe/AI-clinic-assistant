<x-app-layout>
    <x-slot name="title">خريطة الأسنان — {{ $patient->name }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white text-lg shadow-sm animate-pulse">
                    🦷
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        خريطة الأسنان التفاعلية
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">فحص نشط</span>
                    </h2>
                    <p class="text-xs text-gray-500">{{ $patient->name }} · انقر على أي سن لتسجيل الإجراء الطبي أو الحالة الحالية</p>
                </div>
            </div>
            <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary text-xs font-bold border border-gray-200 shadow-xs hover:bg-gray-50">← ملف المريض</a>
        </div>
    </x-slot>

    {{-- Legend --}}
    <div class="bg-gray-55/40 backdrop-blur-xs rounded-2xl border border-gray-100 p-4 mb-5">
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2.5">دليل الحالات السريرية (Legend)</div>
        <div class="flex flex-wrap gap-2">
            @foreach($conditions as $cond)
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border shadow-xs transition-transform hover:scale-102 {{ $cond->bgClass() }}">
                    <span class="w-2.5 h-2.5 rounded-full inline-block shadow-inner" style="background-color: {{ $cond->color() }}"></span>
                    {{ $cond->label() }}
                </span>
            @endforeach
        </div>
    </div>

    {{-- Alpine.js component must be defined BEFORE x-data is evaluated --}}
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dentalChart', (teethData) => ({
            selectedTooth: null,
            teethData: teethData,

            selectTooth(number) {
                this.selectedTooth = number;
            },

            getToothData(number) {
                return this.teethData[number] ?? {
                    condition: 'healthy',
                    notes: '',
                    treatment_plan: '',
                    treatment_status: null,
                };
            },

            getToothColor(number) {
                const colors = {
                    healthy:    '#22c55e',
                    caries:     '#ef4444',
                    filled:     '#3b82f6',
                    crown:      '#f59e0b',
                    missing:    '#6b7280',
                    implant:    '#8b5cf6',
                    root_canal: '#f97316',
                    fractured:  '#dc2626',
                    extraction: '#9ca3af',
                };
                const condition = this.getToothData(number).condition;
                return colors[condition] ?? colors.healthy;
            },

            toothPosition(number) {
                if (number >= 1 && number <= 8)  return 'علوي أيمن';
                if (number >= 9 && number <= 16) return 'علوي أيسر';
                if (number >= 17 && number <= 24) return 'سفلي أيسر';
                if (number >= 25 && number <= 32) return 'سفلي أيمن';
                if (number <= 37) return 'علوي أيمن (لبني)';
                if (number <= 42) return 'علوي أيسر (لبني)';
                if (number <= 47) return 'سفلي أيسر (لبني)';
                return 'سفلي أيمن (لبني)';
            },

            toothCode(number) {
                return number >= 33 ? String.fromCharCode(65 + number - 33) : number;
            }
        }));
    });
    </script>

    <div class="relative overflow-hidden bg-white rounded-3xl shadow-sm border border-gray-100 p-8 hover:border-gray-200 transition-all"
         x-data="dentalChart({{ json_encode($teeth->map(fn($t) => ['condition' => $t->condition->value, 'notes' => $t->notes, 'treatment_plan' => $t->treatment_plan, 'treatment_status' => $t->treatment_status?->value])->toArray()) }})">
        
        {{-- Technical grid overlay background to look like a medical dashboard screen --}}
        <div class="absolute inset-0 opacity-2 pointer-events-none" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 15px 15px;"></div>

        {{-- Upper Jaw --}}
        <div class="mb-4 text-center">
            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sky-700 bg-sky-50 border border-sky-100 px-4 py-1.5 rounded-full shadow-inner">
                ↑ الفك العلوي (Maxillary Arch)
            </span>
        </div>
        
        {{-- Sector Labels (Upper) --}}
        <div class="flex justify-between max-w-2xl mx-auto text-[9px] font-bold text-gray-400 px-6 mb-2">
            <span>أضراس (1-3) · ضواحك (4-5) · ناب (6) · قواطع (7-8)</span>
            <span>قواطع (9-10) · ناب (11) · ضواحك (12-13) · أضراس (14-16)</span>
        </div>

        <div class="flex justify-center gap-2 mb-2 relative z-10 overflow-x-auto py-3 px-2 rounded-2xl bg-slate-50/30 border border-slate-100/50">
            @php
                $upperRight = range(1, 8);
                $upperLeft  = range(9, 16);
            @endphp
            @foreach($upperRight as $num)
                <x-dental-tooth :number="$num" />
            @endforeach
            <div class="w-px bg-gray-200 mx-2 self-stretch"></div>
            @foreach($upperLeft as $num)
                <x-dental-tooth :number="$num" />
            @endforeach
        </div>

        {{-- Jaw Separator with pulse design --}}
        <div class="my-6 border-t-2 border-dashed border-sky-100 relative">
            <span class="absolute left-1/2 -translate-x-1/2 -top-2.5 bg-white px-4 text-[10px] text-sky-400 font-black tracking-widest flex items-center gap-1 border border-sky-100 rounded-full">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-sky-400 animate-ping"></span>
                خط التقسيم الإطباقي
            </span>
        </div>

        {{-- Sector Labels (Lower) --}}
        <div class="flex justify-between max-w-2xl mx-auto text-[9px] font-bold text-gray-400 px-6 mb-2">
            <span>أضراس (17-19) · ضواحك (20-21) · ناب (22) · قواطع (23-24)</span>
            <span>قواطع (25-26) · ناب (27) · ضواحك (28-29) · أضراس (30-32)</span>
        </div>

        {{-- Lower Jaw --}}
        @php
            $lowerRight = range(17, 24);
            $lowerLeft  = range(25, 32);
        @endphp
        <div class="flex justify-center gap-2 mt-1 relative z-10 overflow-x-auto py-3 px-2 rounded-2xl bg-slate-50/30 border border-slate-100/50">
            @foreach($lowerRight as $num)
                <x-dental-tooth :number="$num" />
            @endforeach
            <div class="w-px bg-gray-200 mx-2 self-stretch"></div>
            @foreach($lowerLeft as $num)
                <x-dental-tooth :number="$num" />
            @endforeach
        </div>
        <div class="mt-4 text-center">
            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-slate-700 bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full shadow-inner">
                ↓ الفك السفلي (Mandibular Arch)
            </span>
        </div>

        {{-- Primary teeth, Universal letters A-T --}}
        <details class="mt-6 relative z-10" @if($teeth->keys()->contains(fn ($n) => $n >= 33)) open @endif>
            <summary class="cursor-pointer text-xs font-extrabold text-sky-700 text-center">الأسنان اللبنية (للأطفال)</summary>
            @foreach([[range(33, 37), range(38, 42)], [range(52, 48), range(47, 43)]] as [$right, $left])
                <div class="flex justify-center gap-2 mt-2 overflow-x-auto py-3 px-2">
                    @foreach($right as $num) <x-dental-tooth :number="$num" /> @endforeach
                    <div class="w-px bg-gray-200 mx-2 self-stretch"></div>
                    @foreach($left as $num) <x-dental-tooth :number="$num" /> @endforeach
                </div>
            @endforeach
        </details>

        {{-- Tooth Detail Modal (Redesigned like clinical monitor) --}}
        <div x-show="selectedTooth" x-transition
             class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             x-on:click.self="selectedTooth = null"
             style="display: none;">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-100" x-on:click.stop>
                {{-- Modal Header with pulse line SVG --}}
                <div class="bg-gradient-to-r from-sky-600 to-blue-700 px-6 py-5 flex items-center justify-between relative overflow-hidden">
                    {{-- ECG pulse line drawing --}}
                    <svg class="w-24 h-10 text-sky-200/25 absolute left-6 top-3 pointer-events-none" viewBox="0 0 100 30" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M0 15 h30 l5 -10 l5 20 l5 -15 l5 5 h50" />
                    </svg>
                    <div class="relative z-10">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <span>🦷 فحص السن رقم:</span>
                            <span class="bg-white/20 px-2 py-0.5 rounded-lg font-black text-white" x-text="toothCode(selectedTooth)"></span>
                        </h3>
                        <p class="text-sky-100 text-xs mt-1" x-text="'الموقع: ' + toothPosition(selectedTooth)"></p>
                    </div>
                    <button x-on:click="selectedTooth = null"
                            class="relative z-10 w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/25 text-white font-bold text-lg transition-colors cursor-pointer border border-white/10">
                        ×
                    </button>
                </div>

                <form :action="`/patients/{{ $patient->id }}/dental-teeth/upsert`" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="tooth_number" :value="selectedTooth">

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">تشخيص حالة السن الحالية</label>
                        <select name="condition" class="form-input bg-gray-50 border-gray-200 rounded-xl font-semibold text-gray-800" x-model="getToothData(selectedTooth).condition">
                            @foreach($conditions as $cond)
                                <option value="{{ $cond->value }}">{{ $cond->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">خطة الإجراء العلاجي</label>
                        <input type="text" name="treatment_plan" class="form-input bg-gray-50 border-gray-200 rounded-xl"
                               placeholder="مثال: سحب عصب، خلع، حشو تجميلي..."
                               :value="getToothData(selectedTooth).treatment_plan">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">حالة التقدم العلاجي</label>
                        <select name="treatment_status" class="form-input bg-gray-50 border-gray-200 rounded-xl font-semibold text-gray-800" x-model="getToothData(selectedTooth).treatment_status">
                            <option value="">— لا يوجد إجراء حالياً —</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">ملاحظات الفحص والعيادة</label>
                        <textarea name="notes" class="form-input bg-gray-50 border-gray-200 rounded-xl resize-none" rows="2"
                                  placeholder="أي ملاحظات سريرية تخص السن..."
                                  x-text="getToothData(selectedTooth).notes"></textarea>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="btn btn-primary flex-1 font-bold cursor-pointer rounded-xl py-3 shadow-md hover:-translate-y-0.5 transition-all">
                            حفظ تقرير الفحص
                        </button>
                        <button type="submit"
                                :form="`reset-form-${selectedTooth}`"
                                class="btn btn-secondary text-rose-600 border-rose-250 bg-rose-50/50 hover:bg-rose-50 font-bold cursor-pointer rounded-xl px-5"
                                onclick="return confirm('هل تريد بالتأكيد إعادة السن لحالته الطبيعية السليمة؟')">
                            إعادة ضبط
                        </button>
                    </div>
                </form>
                
                {{-- Separate forms for resetting to bypass select fields easily --}}
                <template x-for="num in Array.from({ length: 52 }, (_, i) => i + 1)">
                    <form :id="`reset-form-${num}`" :action="`/patients/{{ $patient->id }}/dental-teeth/reset`" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="tooth_number" :value="num">
                    </form>
                </template>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    @php
        $byCondition = $teeth->groupBy(fn($t) => $t->condition->value);
        $needsTreatmentCount = $teeth->filter(fn($t) => !in_array($t->condition->value, ['healthy', 'filled', 'crown', 'implant']))->count();
    @endphp
    <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-gray-800">{{ $teeth->count() }}</div>
            <div class="text-[10px] text-gray-400 mt-1 font-bold">إجمالي المشاكل المسجلة</div>
        </div>
        <div class="bg-rose-50/60 rounded-2xl border border-rose-100/80 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-rose-600 animate-pulse">{{ $needsTreatmentCount }}</div>
            <div class="text-[10px] text-rose-500 mt-1 font-bold">تحتاج رعاية / علاج</div>
        </div>
        <div class="bg-emerald-50/60 rounded-2xl border border-emerald-100/80 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-emerald-600">{{ $byCondition->get('healthy', collect())->count() }}</div>
            <div class="text-[10px] text-emerald-500 mt-1 font-bold">أسنان سليمة بالكامل</div>
        </div>
        <div class="bg-slate-50/60 rounded-2xl border border-slate-100/85 shadow-xs p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all">
            <div class="text-3xl font-black text-slate-500">{{ $byCondition->get('missing', collect())->count() }}</div>
            <div class="text-[10px] text-slate-400 mt-1 font-bold">أسنان مفقودة</div>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-2xl border border-gray-100 p-4">
        <h3 class="text-sm font-bold text-gray-800 mb-3">سجل التعديلات (آخر 50)</h3>
        @forelse($history as $entry)
            <div class="py-2 border-t border-gray-100 text-xs text-gray-600">
                <span class="font-bold" dir="ltr">{{ $entry->created_at->format('Y-m-d H:i') }}</span>
                · السن {{ \App\Models\DentalTooth::toothCode($entry->tooth_number) }}
                · {{ $entry->action === 'reset' ? 'إعادة ضبط، وكانت الحالة: ' : '' }}{{ $entry->condition->label() }}
                @if($entry->treatment_status) · {{ $entry->treatment_status->label() }} @endif
                @if($entry->treatment_plan) · {{ $entry->treatment_plan }} @endif
                @if($entry->notes) · {{ $entry->notes }} @endif
            </div>
        @empty
            <p class="text-xs text-gray-400">لا يوجد سجل بعد.</p>
        @endforelse
    </div>
</x-app-layout>
