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
    jenis: { type: String, default: '' },
    sudahLogin: { type: Boolean, default: false },
})
defineEmits(['tukar'])
</script>

<template>
    <div>
        <InfoKelas v-if="kelas && kelasDisahkan"
         :kelas="kelas" :jenis="jenis"
        :form="form"
         :ralat="ralat"
          :lokasi="lokasi" @tukar="$emit('tukar')" />

        <fieldset v-else>
            <legend class="sr-only">Pilih kelas</legend>
            <p v-if="ralat.kelas" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralat.kelas }}</p>
            <!-- Jubin besar 2 lajur: semua kelas dalam jangkauan ibu jari, tanpa scroll -->
            <div class="grid grid-cols-2 gap-3 lg:gap-4 xl:grid-cols-3">
                <KadPilihan v-for="k in senaraiKelas" :key="k.nama" v-model="form.kelas" nama="kelas" :nilai="k.nama">
                    <span class="flex min-h-[7rem] w-full flex-col justify-between py-1 lg:min-h-[6.5rem] [@media(min-width:1024px)_and_(min-height:900px)]:min-h-[9rem]">
                        <span class="flex items-center justify-between gap-1">
                            <IkonWarna :nama="k.nama" class="size-10 shrink-0 lg:size-12" />
                            <span class="text-xl font-bold leading-none lg:text-2xl"><small v-if="k.harga_subjek" class="mr-1 text-sm font-medium">dari</small>RM{{ jenis === 'lama' ? k.jumlah - k.pendaftaran : k.jumlah }}</span>
                        </span>
                        <span class="mt-3 block lg:mt-2">
                            <span class="block text-[1.0625rem] font-bold leading-tight max-[359px]:text-[.9375rem] lg:text-xl">{{ k.nama }}</span>
                            <span class="mt-1 block text-sm leading-snug lg:text-base">{{ k.hari.join(' & ') || k.masa }}</span>
                        </span>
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
