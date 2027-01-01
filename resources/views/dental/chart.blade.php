<x-app-layout>
    <x-slot name="title">خريطة الأسنان — {{ $patient->name }}</x-slot>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">{{ $patient->name }}</h2>
                <p class="text-sm text-gray-600">خريطة الأسنان (ترقيم FDI) · <span dir="ltr">{{ $patient->phone }}</span></p>
            </div>
            <nav class="flex flex-wrap gap-2 text-sm font-bold">
                <a class="btn btn-secondary" href="{{ route('patients.show', $patient) }}">ملف المريض</a>
                <a class="btn btn-secondary" href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}">حجز موعد</a>
                <a class="btn btn-secondary" href="{{ route('ortho.cases.create', ['patient_id' => $patient->id]) }}">حالة تقويم جديدة</a>
                <a class="btn btn-secondary" href="{{ route('ortho.dashboard') }}">لوحة التقويم</a>
                <a class="btn btn-secondary" href="{{ route('dental.index') }}">مريض آخر</a>
            </nav>
        </div>
    </x-slot>

    @php
        $data = $teeth->map(fn ($t) => ['condition' => $t->condition->value, 'notes' => $t->notes ?? '', 'plan' => $t->treatment_plan ?? '', 'status' => $t->treatment_status?->value ?? '']);
        $colors = collect($conditions)->mapWithKeys(fn ($c) => [$c->value => $c->color()]);
        $labels = collect($conditions)->mapWithKeys(fn ($c) => [$c->value => $c->label()]);
        $codes = collect(range(1, 52))->mapWithKeys(fn ($n) => [$n => \App\Models\DentalTooth::toothCode($n)]);
        $positions = collect(range(1, 52))->mapWithKeys(fn ($n) => [$n => \App\Models\DentalTooth::toothPosition($n)]);
        $needs = $teeth->reject(fn ($t) => in_array($t->condition->value, ['healthy', 'filled', 'crown', 'implant']));

        // Occlusal outlines, centred on 0,0. The top of each shape faces the cheek.
        $shapes = [
            'molar' => ['w' => 52, 'd' => 'M-23,-20 Q-12,-29 0,-24 Q12,-29 23,-20 Q29,0 23,20 Q10,28 0,24 Q-10,28 -23,20 Q-29,0 -23,-20Z', 'g' => 'M-13,-9 Q0,2 13,-9 M0,-3 L0,13 M-12,11 Q0,3 12,11'],
            'premolar' => ['w' => 40, 'd' => 'M-17,-16 Q0,-29 17,-16 Q22,2 13,20 Q0,27 -13,20 Q-22,2 -17,-16Z', 'g' => 'M-9,0 Q0,6 9,0'],
            'canine' => ['w' => 38, 'd' => 'M0,-27 Q18,-14 17,4 Q14,23 0,24 Q-14,23 -17,4 Q-18,-14 0,-27Z', 'g' => 'M0,-14 L0,8'],
            'incisor' => ['w' => 36, 'd' => 'M-16,-17 Q0,-23 16,-17 Q16,8 9,20 Q0,25 -9,20 Q-16,8 -16,-17Z', 'g' => 'M-10,-11 Q0,-15 10,-11'],
        ];
        $kind = fn ($n) => match (true) {
            in_array($n, [1, 2, 3, 14, 15, 16, 17, 18, 19, 30, 31, 32, 33, 34, 41, 42, 43, 44, 51, 52]) => 'molar',
            in_array($n, [4, 5, 12, 13, 20, 21, 28, 29]) => 'premolar',
            in_array($n, [6, 11, 22, 27, 35, 40, 45, 50]) => 'canine',
            default => 'incisor',
        };
        // Spread teeth along half an ellipse by their widths.
        $arch = function (array $numbers, float $a, float $b, int $cy, int $dir) use ($shapes, $kind) {
            $points = [];
            $length = 0;
            $prev = null;
            for ($i = 0; $i <= 300; $i++) {
                $t = M_PI * $i / 300;
                $p = [350 - $a * cos($t), $cy + $dir * $b * sin($t), $t];
                $length += $prev ? hypot($p[0] - $prev[0], $p[1] - $prev[1]) : 0;
                $points[] = [...$p, $length];
                $prev = $p;
            }
            $total = array_sum(array_map(fn ($n) => $shapes[$kind($n)]['w'], $numbers));
            $done = 0;
            $out = [];
            foreach ($numbers as $n) {
                $w = $shapes[$kind($n)]['w'];
                $target = ($done + $w / 2) / $total * $length;
                $done += $w;
                foreach ($points as [$x, $y, $t, $l]) {
                    if ($l >= $target) {
                        break;
                    }
                }
                $nx = -cos($t) / $a;
                $ny = $dir * sin($t) / $b;
                $m = hypot($nx, $ny);
                $nx /= $m;
                $ny /= $m;
                $out[$n] = ['x' => round($x, 1), 'y' => round($y, 1), 'r' => round(rad2deg(atan2($nx, -$ny)), 1), 'lx' => round($x + $nx * 46, 1), 'ly' => round($y + $ny * 46, 1)];
            }

            return $out;
        };
        $sets = [
            'permanent' => $arch(range(1, 16), 270, 300, 340, -1) + $arch(range(32, 17), 270, 300, 470, 1),
            'primary' => $arch(range(33, 42), 190, 220, 340, -1) + $arch(range(52, 43), 190, 220, 470, 1),
        ];
    @endphp

    <div x-data="{
            data: @js((object) $data->all()), colors: @js($colors), labels: @js($labels), codes: @js($codes), positions: @js($positions),
            set: @js($teeth->isNotEmpty() && $teeth->keys()->min() >= 33 ? 'primary' : 'permanent'),
            selected: null, filter: null,
            form: { condition: 'healthy', plan: '', status: '', notes: '' },
            condition(n) { return this.data[n]?.condition ?? 'healthy'; },
            pick(n) {
                this.selected = n;
                this.set = n >= 33 ? 'primary' : 'permanent';
                this.form = Object.assign({ condition: 'healthy', plan: '', status: '', notes: '' }, this.data[n] ?? {});
            }
        }" class="grid gap-5 lg:grid-cols-3">

        <section class="lg:col-span-2 rounded-3xl border border-gray-200 bg-white p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex gap-2">
                    <button type="button" class="btn text-sm" :class="set === 'permanent' ? 'btn-primary' : 'btn-secondary'" @click="set = 'permanent'; selected = null">أسنان دائمة</button>
                    <button type="button" class="btn text-sm" :class="set === 'primary' ? 'btn-primary' : 'btn-secondary'" @click="set = 'primary'; selected = null">أسنان لبنية</button>
                </div>
                <p class="text-sm text-gray-500">يمين المريض على يسارك</p>
            </div>

            <div class="flex flex-wrap gap-2 mb-2">
                @foreach($conditions as $c)
                    <button type="button" @click="filter = filter === '{{ $c->value }}' ? null : '{{ $c->value }}'"
                            :class="filter === '{{ $c->value }}' ? 'ring-2 ring-sky-500' : ''"
                            class="flex items-center gap-1.5 rounded-full border border-gray-200 px-3 py-1 text-sm font-semibold text-gray-700">
                        <span class="inline-block w-3 h-3 rounded-full" style="background: {{ $c->color() }}"></span>{{ $c->label() }}
                    </button>
                @endforeach
            </div>

            @foreach($sets as $name => $items)
                <svg x-show="set === '{{ $name }}'" viewBox="0 -25 700 860" class="w-full max-w-2xl mx-auto" direction="ltr">
                    <defs>
                        <radialGradient id="enamel-{{ $name }}" cx="40%" cy="35%" r="75%">
                            <stop offset="0" stop-color="#fffef9"/><stop offset="0.65" stop-color="#f3e8cf"/><stop offset="1" stop-color="#cdb894"/>
                        </radialGradient>
                    </defs>
                    {{-- Gums follow the same curve as the teeth --}}
                    @foreach(array_chunk($items, count($items) / 2) as $half)
                        <polyline points="{{ collect($half)->map(fn ($p) => $p['x'].','.$p['y'])->implode(' ') }}" fill="none" stroke="#d9737b" stroke-width="66" stroke-linecap="round" stroke-linejoin="round"/>
                    @endforeach
                    <text x="350" y="300" text-anchor="middle" font-size="20" font-weight="700" fill="#9f1239">الفك العلوي</text>
                    <text x="350" y="520" text-anchor="middle" font-size="20" font-weight="700" fill="#9f1239">الفك السفلي</text>

                    @foreach($items as $n => $p)
                        @php $s = $shapes[$kind($n)]; @endphp
                        <g role="button" tabindex="0" aria-label="السن {{ $codes[$n] }}" class="cursor-pointer"
                           @click="pick({{ $n }})" @keydown.enter="pick({{ $n }})" @keydown.space.prevent="pick({{ $n }})"
                           :opacity="filter && condition({{ $n }}) !== filter ? 0.25 : 1">
                            <g transform="translate({{ $p['x'] }} {{ $p['y'] }}) rotate({{ $p['r'] }})">
                                <path d="{{ $s['d'] }}" fill="url(#enamel-{{ $name }})" stroke="#a8916c" stroke-width="1.5"
                                      :stroke-dasharray="condition({{ $n }}) === 'missing' ? '4 4' : null"
                                      :opacity="condition({{ $n }}) === 'missing' ? 0.3 : 1"/>
                                <path d="{{ $s['d'] }}" fill="transparent" :fill="colors[condition({{ $n }})]" :fill-opacity="condition({{ $n }}) === 'healthy' ? 0 : 0.5"/>
                                <path d="{{ $s['g'] }}" fill="none" stroke="#b49a70" stroke-width="2" stroke-linecap="round"/>
                                <path d="{{ $s['d'] }}" fill="none" stroke="#0284c7" stroke-width="5" x-show="selected === {{ $n }}"/>
                            </g>
                            <text x="{{ $p['lx'] }}" y="{{ $p['ly'] + 6 }}" text-anchor="middle" font-size="19" font-weight="700" :fill="selected === {{ $n }} ? '#0284c7' : '#1f2937'">{{ $codes[$n] }}</text>
                        </g>
                    @endforeach
                </svg>
            @endforeach
        </section>

        <aside class="space-y-4 lg:sticky lg:top-4 self-start">
            <div class="rounded-3xl border border-gray-200 bg-white p-5">
                <p x-show="!selected" class="text-base text-gray-600">اضغط على أي سن لعرض حالته وتعديلها.</p>
                <div x-show="selected" x-cloak>
                    <h3 class="text-xl font-extrabold text-gray-900">السن <span x-text="codes[selected]"></span></h3>
                    <p class="text-sm text-gray-500 mb-3" x-text="positions[selected]"></p>
                    <form method="POST" action="{{ route('dental.teeth.upsert', $patient) }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="tooth_number" :value="selected">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($conditions as $c)
                                <label class="flex items-center gap-2 rounded-xl border px-2 py-2 text-sm font-semibold cursor-pointer"
                                       :class="form.condition === '{{ $c->value }}' ? 'border-sky-500 bg-sky-50' : 'border-gray-200'">
                                    <input type="radio" name="condition" value="{{ $c->value }}" x-model="form.condition">{{ $c->label() }}
                                </label>
                            @endforeach
                        </div>
                        <label class="block text-sm font-bold text-gray-700">خطة العلاج
                            <input type="text" name="treatment_plan" x-model="form.plan" maxlength="500" class="form-input w-full mt-1">
                        </label>
                        <label class="block text-sm font-bold text-gray-700">حالة التنفيذ
                            <select name="treatment_status" x-model="form.status" class="form-input w-full mt-1">
                                <option value="">لا يوجد إجراء</option>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-sm font-bold text-gray-700">ملاحظات
                            <textarea name="notes" x-model="form.notes" rows="3" maxlength="1000" class="form-input w-full mt-1"></textarea>
                        </label>
                        <button type="submit" class="btn btn-primary w-full justify-center text-base">حفظ</button>
                    </form>
                    <form method="POST" action="{{ route('dental.teeth.reset', $patient) }}" class="mt-2" x-show="data[selected]"
                          onsubmit="return confirm('إعادة السن للحالة السليمة؟ سيبقى في السجل.')">
                        @csrf
                        <input type="hidden" name="tooth_number" :value="selected">
                        <button type="submit" class="w-full text-sm font-bold text-rose-600 py-2">إعادة ضبط السن</button>
                    </form>
                </div>
            </div>

            <div class="rounded-3xl border border-gray-200 bg-white p-5">
                <h3 class="text-base font-extrabold text-gray-900 mb-2">تحتاج علاج ({{ $needs->count() }})</h3>
                @forelse($needs as $n => $t)
                    <button type="button" @click="pick({{ $n }})" class="flex w-full justify-between border-t border-gray-100 py-2 text-sm text-gray-700">
                        <span class="font-bold">السن {{ $codes[$n] }}</span><span>{{ $t->condition->label() }}</span>
                    </button>
                @empty
                    <p class="text-sm text-gray-500">لا توجد أسنان مسجلة تحتاج علاج.</p>
                @endforelse
            </div>
        </aside>
    </div>

    <details class="mt-5 rounded-3xl border border-gray-200 bg-white p-5">
        <summary class="cursor-pointer text-base font-extrabold text-gray-900">سجل التعديلات (آخر 50)</summary>
        @forelse($history as $entry)
            <div class="border-t border-gray-100 py-2 text-sm text-gray-700">
                <span dir="ltr">{{ $entry->created_at->format('Y-m-d H:i') }}</span>
                · السن {{ \App\Models\DentalTooth::toothCode($entry->tooth_number) }}
                · {{ $entry->action === 'reset' ? 'إعادة ضبط، وكانت: ' : '' }}{{ $entry->condition->label() }}
                @if($entry->treatment_status) · {{ $entry->treatment_status->label() }} @endif
                @if($entry->treatment_plan) · {{ $entry->treatment_plan }} @endif
                @if($entry->notes) · {{ $entry->notes }} @endif
            </div>
        @empty
            <p class="text-sm text-gray-500 mt-2">لا يوجد سجل بعد.</p>
        @endforelse
    </details>
</x-app-layout>
