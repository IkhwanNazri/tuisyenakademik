<script setup>
// Titik penunjuk. Yang aktif terisi selama 5 saat, kemudian minta slaid seterusnya.
defineProps({
    bilangan: { type: Number, required: true },
    semasa: { type: Number, required: true },
    berhenti: { type: Boolean, default: false },
})
defineEmits(['pergi', 'seterusnya'])
</script>

<template>
    <div class="flex">
        <button v-for="n in bilangan" :key="n" type="button" class="grid h-9 place-items-center px-[2.5px]" :aria-label="`Banner ${n} daripada ${bilangan}`" :aria-current="n - 1 === semasa" @click="$emit('pergi', n - 1)">
            <span class="penunjuk block h-1.5 overflow-hidden rounded-full bg-white/40" :class="n - 1 === semasa ? 'w-6' : 'w-1.5'">
                <span v-if="n - 1 === semasa" class="isi block h-full rounded-full bg-white" :class="berhenti && 'jeda'" @animationend="$emit('seterusnya')"></span>
            </span>
        </button>
    </div>
</template>

<style scoped>
.penunjuk { transition: width .3s cubic-bezier(.2, .9, .3, 1); }
.isi { transform-origin: left; animation: terisi 5s linear forwards; }
.jeda { animation-play-state: paused; }
@keyframes terisi { from { transform: scaleX(0); } }
/* Tiada gerakan: tidak bertukar sendiri, leret atau tekan penunjuk */
@media (prefers-reduced-motion: reduce) { .isi { animation: none; } .penunjuk { transition: none; } }
</style>
