<script setup>
import { computed } from 'vue'
import JalurMinggu from './JalurMinggu.vue'
import KadPilihan from './KadPilihan.vue'

// Satu kelas sahaja: jadual, yuran dan lokasi, kemudian pilihan subjek dan bayaran.
const props = defineProps({
    kelas: { type: Object, required: true },
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    lokasi: { type: Array, required: true },
})
defineEmits(['tukar'])

const subjek = computed(() => Object.values(props.kelas.jadual ?? {}).flat())
const ralatSubjek = computed(() => Object.entries(props.ralat).find(([kunci]) => kunci.startsWith('subjek'))?.[1])
const penuh = computed(() => props.form.subjek.length >= props.kelas.pilih_subjek)
</script>

<template>
    <div>
        <section class="squircle [--jejari:24px] bg-[#F3F4FC] p-5" aria-label="Maklumat kelas">
            <div class="flex items-center justify-between gap-3">
                <h2 tabindex="-1" class="tajuk-kelas text-xl font-semibold tracking-[-.015em] outline-none">{{ kelas.nama }}</h2>
                <button type="button" class="-my-2 min-h-11 shrink-0 text-sm font-semibold underline underline-offset-4" @click="$emit('tukar')">Tukar kelas</button>
            </div>

            <JalurMinggu :hari="kelas.hari" class="mt-4" />
            <dl class="mt-4 space-y-1.5 text-sm">
                <div v-for="(senarai, hari) in kelas.jadual" :key="hari" class="flex justify-between gap-4">
                    <dt class="text-[#55588A]">{{ hari }}</dt><dd class="text-right font-medium">{{ senarai.join(' & ') }}</dd>
                </div>
                <div class="flex justify-between gap-4"><dt class="text-[#55588A]">Masa</dt><dd class="text-right font-medium">{{ kelas.masa }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-[#55588A]">Lokasi</dt><dd class="text-right font-medium">{{ lokasi.join(', ') }}</dd></div>
            </dl>

            <dl class="mt-4 space-y-1.5 border-t border-[#D3D7EE] pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-[#55588A]">Pendaftaran (sekali sahaja)</dt><dd class="font-medium tabular-nums">RM{{ kelas.pendaftaran }}</dd></div>
                <div class="flex justify-between"><dt class="text-[#55588A]">Buku & Modul</dt><dd class="font-medium tabular-nums">RM{{ kelas.modul }}</dd></div>
                <div class="flex justify-between"><dt class="text-[#55588A]">Yuran Bulanan</dt><dd class="font-medium tabular-nums">RM{{ kelas.yuran }}</dd></div>
            </dl>
        </section>

        <fieldset v-if="kelas.pilih_subjek" class="mt-8">
            <legend class="mb-3 text-sm font-medium">Pilih {{ kelas.pilih_subjek }} subjek</legend>
            <p v-if="ralatSubjek && !penuh" role="alert" tabindex="-1" class="mb-3 text-sm text-[#B3243F]">{{ ralatSubjek }}</p>
            <div class="grid grid-cols-2 gap-3">
                <label v-for="s in subjek" :key="s" class="relative block cursor-pointer has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50">
                    <input v-model="form.subjek" type="checkbox" :value="s" :disabled="penuh && !form.subjek.includes(s)" class="peer sr-only">
                    <span
                        class="squircle [--jejari:18px] flex min-h-14 items-center border-2 px-4 py-2 text-sm font-medium peer-focus-visible:ring-4 peer-focus-visible:ring-[#373A96]/30"
                        :class="form.subjek.includes(s) ? 'border-[#373A96] bg-[#E6E9F8]' : 'border-transparent bg-[#F3F4FC]'"
                    >{{ s }}</span>
                </label>
            </div>
        </fieldset>

        <fieldset v-if="kelas.pendaftaran > 0" class="mt-8">
            <legend class="mb-3 text-sm font-medium">Bayar sekarang</legend>
            <div class="grid gap-3 sm:grid-cols-2">
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="penuh">
                    <p class="flex items-start justify-between gap-3 font-semibold"><span>Bayaran penuh</span><span class="text-xl tabular-nums">RM{{ kelas.jumlah }}</span></p>
                    <p class="mt-1 text-sm text-[#55588A]">Pendaftaran, modul dan yuran bulan pertama.</p>
                </KadPilihan>
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="pendaftaran">
                    <p class="flex items-start justify-between gap-3 font-semibold"><span>Pendaftaran sahaja</span><span class="text-xl tabular-nums">RM{{ kelas.pendaftaran }}</span></p>
                    <p class="mt-1 text-sm text-[#55588A]">Modul RM{{ kelas.modul }} dan yuran RM{{ kelas.yuran }} sebulan dibayar kemudian.</p>
                </KadPilihan>
            </div>
        </fieldset>
    </div>
</template>
