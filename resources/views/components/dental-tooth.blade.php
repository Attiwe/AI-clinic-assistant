@props(['number'])

@php
    $isMolar = in_array($number, [1, 2, 3, 14, 15, 16, 17, 18, 19, 30, 31, 32, 33, 34, 41, 42, 43, 44, 51, 52]);
    $isUpper = $number <= 16 || ($number >= 33 && $number <= 42);
    $code = \App\Models\DentalTooth::toothCode($number);
@endphp

<div class="flex flex-col items-center gap-1 cursor-pointer select-none group"
     x-on:click="selectTooth({{ $number }})"
     title="السن {{ $code }}"
>
    <div class="relative w-9 flex flex-col items-center transition-transform duration-200 group-hover:scale-105">
        @if($isUpper)
            {{-- Upper Jaw: Roots on top pointing up, Crown below --}}
            {{-- Roots --}}
            <div class="flex gap-0.5 justify-center h-3 w-full">
                @if($isMolar)
                    <div class="w-1.5 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                    <div class="w-1.5 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                @else
                    <div class="w-2 h-3 rounded-t-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                @endif
            </div>

            {{-- Crown --}}
            <div class="w-8 h-6 rounded-b-xl rounded-t-xs border-2 border-white/90 shadow-sm transition-all duration-205 flex items-center justify-center relative overflow-hidden"
                 x-bind:style="'background-color:' + getToothColor({{ $number }})"
                 x-bind:class="selectedTooth === {{ $number }} ? 'ring-2 ring-sky-500 ring-offset-1 scale-110 shadow-md z-10' : 'group-hover:shadow-md'">
                
                {{-- Anatomical groove overlay --}}
                <div class="absolute inset-0.5 border border-white/20 rounded-b-lg rounded-t-xs pointer-events-none"></div>
                <div class="absolute inset-x-2 top-1 h-px bg-white/10 pointer-events-none"></div>

                <template x-if="getToothData({{ $number }}).condition === 'missing'">
                    <span class="text-white text-xs font-black leading-none drop-shadow-sm">✕</span>
                </template>
                
                {{-- Treatment status indicator --}}
                <template x-if="getToothData({{ $number }}).treatment_status === 'completed'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-emerald-400 border border-white"></span>
                </template>
                <template x-if="getToothData({{ $number }}).treatment_status === 'in_progress'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-amber-400 border border-white"></span>
                </template>
                <template x-if="getToothData({{ $number }}).treatment_status === 'planned'">
                    <span class="absolute bottom-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-sky-400 border border-white"></span>
                </template>
            </div>
        @else
            {{-- Lower Jaw: Crown on top, Roots below pointing down --}}
            {{-- Crown --}}
            <div class="w-8 h-6 rounded-t-xl rounded-b-xs border-2 border-white/90 shadow-sm transition-all duration-205 flex items-center justify-center relative overflow-hidden"
                 x-bind:style="'background-color:' + getToothColor({{ $number }})"
                 x-bind:class="selectedTooth === {{ $number }} ? 'ring-2 ring-sky-500 ring-offset-1 scale-110 shadow-md z-10' : 'group-hover:shadow-md'">
                
                {{-- Anatomical groove overlay --}}
                <div class="absolute inset-0.5 border border-white/20 rounded-t-lg rounded-b-xs pointer-events-none"></div>
                <div class="absolute inset-x-2 bottom-1 h-px bg-white/10 pointer-events-none"></div>

                <template x-if="getToothData({{ $number }}).condition === 'missing'">
                    <span class="text-white text-xs font-black leading-none drop-shadow-sm">✕</span>
                </template>
                
                {{-- Treatment status indicator --}}
                <template x-if="getToothData({{ $number }}).treatment_status === 'completed'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-emerald-400 border border-white"></span>
                </template>
                <template x-if="getToothData({{ $number }}).treatment_status === 'in_progress'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-amber-400 border border-white"></span>
                </template>
                <template x-if="getToothData({{ $number }}).treatment_status === 'planned'">
                    <span class="absolute top-0.5 left-0.5 w-1.5 h-1.5 rounded-full bg-sky-400 border border-white"></span>
                </template>
            </div>

            {{-- Roots --}}
            <div class="flex gap-0.5 justify-center h-3 w-full">
                @if($isMolar)
                    <div class="w-1.5 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                    <div class="w-1.5 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                @else
                    <div class="w-2 h-3 rounded-b-full transition-all duration-300"
                         x-bind:style="'background-color:' + getToothColor({{ $number }}) + 'aa'"></div>
                @endif
            </div>
        @endif
    </div>

    {{-- Number --}}
    <span class="text-[10px] font-black leading-none transition-colors"
          x-bind:class="selectedTooth === {{ $number }} ? 'text-sky-600 font-extrabold' : 'text-gray-400 group-hover:text-gray-700'">
        {{ $code }}
    </span>
</div>
