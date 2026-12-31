<script setup>
// Helaian dari bawah (telefon) atau kad di tengah (desktop). Buka: ref.buka()
import { ref } from 'vue'

defineProps({ tajuk: { type: String, required: true }, sub: { type: String, default: '' } })

const helaian = ref(null)
const buka = () => helaian.value.showModal()
const tutup = () => helaian.value.close()
const tekanLuar = (e) => {
    if (e.target === helaian.value) tutup()
}
defineExpose({ buka, tutup })
</script>

<template>
    <Teleport to="body">
        <!-- Gaya .helaian-qr dalam NavIbuBapa.vue -->
        <dialog ref="helaian" class="helaian-qr" :aria-label="tajuk" @click="tekanLuar">
            <div class="p-6">
                <h2 class="text-xl font-semibold">{{ tajuk }}</h2>
                <p v-if="sub" class="text-[#5F5A75] dark:text-[#B4AFCA]">{{ sub }}</p>
                <div class="mt-4"><slot /></div>
                <button type="button" class="mt-5 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold active:scale-[.98] dark:bg-white/10" @click="tutup">Tutup</button>
            </div>
        </dialog>
    </Teleport>
</template>
