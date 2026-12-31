<script setup>
// iPhone tidak benarkan butang pasang, jadi ibu bapa ikut langkah ini
import { ref } from 'vue'
import Helaian from './Helaian.vue'

const helaian = ref(null)
defineExpose({ buka: () => helaian.value.buka() })

const LANGKAH = ['Buka laman ini dalam Safari', 'Tekan butang Share (kotak dengan anak panah ke atas)', 'Pilih Add to Home Screen, kemudian Add', 'Buka app dari Home Screen dan hidupkan notification']
</script>

<template>
    <Helaian ref="helaian" tajuk="Pasang di iPhone">
        <ol class="space-y-4">
            <li v-for="(l, i) in LANGKAH" :key="l" class="flex items-center gap-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#FFD02E] text-lg font-bold text-[#3A2600]">{{ i + 1 }}</span>
                <span class="font-medium">{{ l }}</span>
            </li>
        </ol>
    </Helaian>
</template>
