<script setup>
// Alert: No. MyKid, IC penjaga atau email sudah didaftarkan. Buka: ref.buka('mykid', '150102101234')
import { computed, ref } from 'vue'

const props = defineProps({ sudahLogin: { type: Boolean, default: false } })
const emit = defineEmits(['tutup']) // (medan, mesej ralat untuk medan itu)

const MESEJ = {
    mykid: {
        tajuk: 'No. MyKid ini sudah didaftarkan',
        teks: 'Pelajar ini sudah ada dalam sistem. Semak nombor jika tersalah taip, atau log masuk untuk lihat rekodnya.',
        betulkan: 'Semak nombor',
        ralat: 'No. MyKid ini sudah didaftarkan.',
    },
    guardian_ic: {
        tajuk: 'No. IC ini sudah ada akaun',
        teks: 'Log masuk dahulu, kemudian tekan "Daftar anak lain" supaya semua anak berada dalam satu akaun.',
        betulkan: 'Semak nombor',
        ralat: 'No. IC ini sudah ada akaun.',
    },
    guardian_email: {
        tajuk: 'Email ini sudah ada akaun',
        teks: 'Log masuk dahulu, kemudian tekan "Daftar anak lain" supaya semua anak berada dalam satu akaun.',
        betulkan: 'Guna email lain',
        ralat: 'Email ini sudah ada akaun.',
    },
}

const dialog = ref(null)
const medan = ref('mykid')
const nilai = ref('')
const mesej = computed(() => MESEJ[medan.value])

const buka = (namaMedan, isi) => {
    medan.value = namaMedan
    nilai.value = isi
    dialog.value.showModal()
}
defineExpose({ buka })
</script>

<template>
    <dialog ref="dialog" role="alertdialog" class="alert-daftar" aria-labelledby="tajuk-pendua" aria-describedby="teks-pendua" @close="emit('tutup', medan, mesej.ralat)">
        <div class="p-6 text-center">
            <svg viewBox="0 0 64 64" class="mx-auto size-16" aria-hidden="true"><circle cx="32" cy="32" r="30" fill="#FFD328" /><path d="M32 17v20" stroke="#24124F" stroke-width="6" stroke-linecap="round" /><circle cx="32" cy="47" r="3.8" fill="#24124F" /></svg>
            <h2 id="tajuk-pendua" class="mt-4 text-balance text-xl font-semibold leading-tight">{{ mesej.tajuk }}</h2>
            <p class="mt-2 break-all font-medium">{{ nilai }}</p>
            <p id="teks-pendua" class="mt-2 text-pretty text-[#5C5280]">{{ mesej.teks }}</p>
            <div class="mt-6 grid gap-2">
                <a :href="props.sudahLogin ? '/dashboard' : '/login'" class="squircle [--jejari:20px] grid h-12 place-items-center bg-[#43209C] font-semibold text-white">{{ props.sudahLogin ? 'Ke dashboard' : 'Log masuk' }}</a>
                <button type="button" class="squircle [--jejari:20px] h-12 bg-[#E4DBF8] font-semibold" @click="dialog.close()">{{ mesej.betulkan }}</button>
            </div>
        </div>
    </dialog>
</template>

<style scoped>
.alert-daftar { width: min(100% - 32px, 400px); margin: auto; padding: 0; border: 0; border-radius: 32px; background: #fff; color: #24124F; }
.alert-daftar[open] { animation: muncul .3s cubic-bezier(.2, .9, .3, 1); }
.alert-daftar::backdrop { background: rgba(35, 37, 107, .55); }
.alert-daftar :is(a, button):focus-visible { outline: 3px solid #FFD328; outline-offset: 2px; }
@keyframes muncul { from { opacity: 0; transform: translateY(20px) scale(.96); } }
@media (prefers-reduced-motion: reduce) { .alert-daftar[open] { animation: none; } }
</style>
