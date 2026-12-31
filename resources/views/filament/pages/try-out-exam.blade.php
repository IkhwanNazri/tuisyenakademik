<x-filament-panels::page>
    @if(count($questions) > 0)
    <div x-data="{ 
        time: 120 * 60,
        init() {
            // Check kalau dah ada masa dalam storage
            let endTime = sessionStorage.getItem('exam_end_time');
            if (!endTime) {
                endTime = Math.floor(Date.now() / 1000) + this.time;
                sessionStorage.setItem('exam_end_time', endTime);
            }
            
            setInterval(() => {
                let now = Math.floor(Date.now() / 1000);
                let remaining = endTime - now;
                if (remaining >= 0) {
                    let mins = Math.floor(remaining / 60);
                    let secs = remaining % 60;
                    $refs.timer.innerText = mins + ':' + (secs < 10 ? '0' : '') + secs;
                }
            }, 1000);
        }
    }" 
    class="">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-2 space-y-6">
            <div class=" wire:ignore bg-gray-800 p-4 rounded-xl flex justify-between items-center text-white border border-gray-700">
                <div class="flex items-center gap-4">
                    <span x-ref="timer" class="bg-orange-500 px-3 py-1 rounded font-bold text-lg tabular-nums">120:00</span>
                    <span class="text-sm text-gray-400">Sisa Waktu</span>
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-400 text-xs">Progress</span>
                    <div class="font-bold text-xl">{{ collect($answers)->filter()->count() }}/{{ count($questions) }}</div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 p-6 rounded-xl shadow-sm">
                <div class="flex justify-between text-blue-500 font-medium text-sm mb-4">
                    <span>Soalan {{ $currentStep + 1 }} dari {{ count($questions) }}</span>
                    <span>5 poin</span>
                </div>
                
                <h2 class="text-xl font-bold mb-6 text-gray-800 leading-relaxed">
                   {!! $questions[$currentStep]->pertanyaan !!}
                </h2>

                <div class="space-y-4">
                   @php 
    
  $options = $questions[$currentStep]->pilihan_jawaban ?? [];
@endphp

@if(count($options) > 0)
    @foreach($options as $key => $value)
        @php
            $isSelected = ($answers[$questions[$currentStep]->id] ?? null) == $key;
            $displayText = is_array($value) ? ($value['text'] ?? ($value['teks_jawaban'] ?? '')) : $value;
        @endphp
        <label 
            class="flex items-center p-4 gap-4 border-2 rounded-xl cursor-pointer transition-all duration-200 group
            {{ $isSelected 
                ? 'bg-amber-500 border-amber-600 text-gray-800 shadow-md' 
                : 'bg-white border-gray-200 text-gray-700 hover:border-orange-500 hover:bg-orange-50' 
            }}">
            
            <input type="radio" 
              wire:model.live="answers.{{ $questions[$currentStep]->id }}" 
                                        value="{{ $key }}" 
                                        class="hidden">
            
            <div class="w-10 h-10 flex-shrink-0 flex items-center justify-center rounded-full border-2 font-bold transition-colors
                {{ $isSelected 
                    ? 'bg-danger-500 text-white border-zinc-500' 
                    : 'border-danger-500 text-danger-500 group-hover:bg-danger-500 group-hover:text-white group-hover:border-white' 
                }}">
           {{ is_numeric($key) ? chr(65 + $key) : strtoupper($key) }}
 
            </div>

           <span class="text-lg font-medium">
   {{ $displayText }}
</span>
        </label>
    @endforeach
@else
    <div class="p-4 bg-red-50 text-red-600 rounded-lg border border-red-200">
        ⚠️ Alamak! Pilihan jawapan untuk soalan ini tidak dijumpai dalam sistem.
    </div>
@endif
                </div>

                <div class="flex justify-between mt-10 pt-6 border-t border-gray-100">
                    <x-filament::button 
                        color="gray" 
                        wire:click="previousQuestion" 
                        :disabled="$currentStep == 0" 
                        icon="heroicon-m-chevron-left">
                        Sebelumnya
                    </x-filament::button>
                    
                    <x-filament::button 
                        color="warning" 
                        wire:click="nextQuestion" 
                        :disabled="$currentStep == count($questions) - 1" 
                        icon="heroicon-m-chevron-right" 
                        icon-position="after">
                        Selanjutnya
                    </x-filament::button>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 p-6 rounded-xl h-fit shadow-sm sticky top-6">
            <h3 class="dark:text-white text-gray-800 font-bold mb-4 border-b pb-2">Navigasi Soalan</h3>
            
            <div class="grid grid-cols-5 gap-2 mb-6">
                @foreach($questions as $index => $q)
                    <button 
                        wire:click="goToQuestion({{ $index }})"
                        class="w-10 h-10 rounded-lg flex items-center justify-center font-bold transition-all
                        {{ $currentStep == $index 
                            ? 'bg-blue-600 text-white shadow-lg ring-2 ring-offset-2 ring-blue-500 scale-110' 
                            : ($answers[$q->id] ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200') 
                        }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
            
            <div class="space-y-3 pt-4 border-t mb-6 gap-3">
                <div class="flex items-center text-xs text-gray-500"><span class="w-3 h-3 bg-blue-600 rounded-full mr-2"></span> Soalan Aktif</div>
                <div class="flex items-center text-xs text-gray-500"><span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span> Sudah Dijawab</div>
                <div class="flex items-center text-xs text-gray-500"><span class="w-3 h-3 bg-gray-300 rounded-full mr-2"></span> Belum Dijawab</div>
            </div>

            <x-filament::button 
                color="danger" 
                wire:click="submitExam"
                wire:confirm="Adakah anda pasti mahu menghantar jawapan sekarang?"
                class="w-full py-3 font-bold uppercase tracking-wider shadow-lg">
                Submit Try Out
            </x-filament::button>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gunakan sessionStorage supaya kalau refresh page pun masa tak reset
            let duration = 120 * 60;
            let endTime = sessionStorage.getItem('exam_end_time');

            if (!endTime) {
                endTime = Math.floor(Date.now() / 1000) + duration;
                sessionStorage.setItem('exam_end_time', endTime);
            }

            const display = document.getElementById('timer-display');

            function updateTimer() {
                let now = Math.floor(Date.now() / 1000);
                let remaining = endTime - now;

                if (remaining <= 0) {
                    display.textContent = "00:00";
                    clearInterval(timerInterval);
                    alert('Masa telah tamat!');
                    return;
                }

                let minutes = Math.floor(remaining / 60);
                let seconds = remaining % 60;
                display.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            }

            updateTimer();
            const timerInterval = setInterval(updateTimer, 1000);
        });
    </script>
    @else
        <div class="flex flex-col items-center justify-center p-20 bg-white rounded-xl shadow">
            <h2 class="text-2xl font-bold text-gray-400">Tiada soalan dijumpai.</h2>
            <p class="text-gray-500">Sila masukkan soalan melalui dashboard admin dahulu.</p>
        </div>
    @endif
</x-filament-panels::page>