<script setup>
import IkonWarna from './IkonWarna.vue'
import InfoKelas from './InfoKelas.vue'
import KadPilihan from './KadPilihan.vue'

// Langkah 1: pilih kelas dan tekan Teruskan. Selepas itu (atau dari link satu kelas), kelas lain tidak dipaparkan.
defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    senaraiKelas: { type: Array, required: true },
    kelas: { type: Object, default: null },
    kelasDisahkan: { type: Boolean, required: true },
    lokasi: { type: Array, required: true },
    sudahLogin: { type: Boolean, default: false },
})
defineEmits(['tukar'])
</script>

<template>
    <div>
        <InfoKelas v-if="kelas && kelasDisahkan" :kelas="kelas" :form="form" :ralat="ralat" :lokasi="lokasi" @tukar="$emit('tukar')" />

        <fieldset v-else>
            <legend class="sr-only">Pilih kelas</legend>
            <p v-if="ralat.kelas" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralat.kelas }}</p>
            <!-- Jubin besar 2 lajur: semua kelas dalam jangkauan ibu jari, tanpa scroll -->
            <div class="grid grid-cols-2 gap-2.5 xl:grid-cols-3">
                <KadPilihan v-for="k in senaraiKelas" :key="k.nama" v-model="form.kelas" nama="kelas" :nilai="k.nama">
                    <span class="flex w-full flex-col">
                        <span class="flex items-center justify-between gap-1">
                            <IkonWarna :nama="k.nama" class="size-8 shrink-0" />
                            <span class="text-lg font-bold leading-none">RM{{ k.jumlah }}</span>
                        </span>
                        <span class="mt-2 font-bold leading-tight max-[359px]:text-[.9375rem]">{{ k.nama }}</span>
                        <span class="mt-0.5 text-sm leading-snug">{{ k.hari.join(' & ') || k.masa }}</span>
                    </span>
                </KadPilihan>
            </div>
        </fieldset>

        <p v-if="!sudahLogin" class="mt-4 text-center text-[#51477A]">
            Sudah ada akaun?
            <a href="/login" class="inline-block py-2.5 font-semibold text-[#43209C] underline underline-offset-4">Log masuk</a>
        </p>
    </div>
</template>
