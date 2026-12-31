<script setup>
import ClickSpark from '../../Components/VueBits/ClickSpark.vue'
import KadPilihan from './KadPilihan.vue'
import JalurMinggu from './JalurMinggu.vue'

// Langkah 1: pilih kelas
defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    senaraiKelas: { type: Array, required: true },
    sesi: { type: Number, required: true },
    sudahLogin: { type: Boolean, default: false },
})
</script>

<template>
    <!-- Vue Bits ClickSpark: percikan bintang di tempat kad ditekan -->
    <ClickSpark :spark-color="['#FFD84D', '#373A96']" shape="star" :spark-size="12" :spark-radius="34" :spark-count="8">
        <p v-if="!sudahLogin" class="squircle [--jejari:18px] bg-[#FFF3C4] p-4 text-sm">
            Borang ini untuk pelajar baru. Sudah belajar di sini?
            <a href="/login" class="font-semibold underline underline-offset-4">Log masuk</a>,
            atau minta link akaun daripada admin.
        </p>

        <fieldset class="mt-8">
            <legend class="mb-3 text-sm font-medium">Pilih Kelas</legend>
            <p v-if="ralat.kelas" role="alert" class="mb-3 text-sm text-[#B3243F]">{{ ralat.kelas }}</p>

            <div class="grid gap-3 sm:grid-cols-2">
                <KadPilihan v-for="k in senaraiKelas" :key="k.nama" v-model="form.kelas" nama="kelas" :nilai="k.nama">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-semibold tracking-[-.015em]">{{ k.nama }}</h3>
                            <p class="text-sm text-[#55588A]">Sesi {{ sesi }}</p>
                        </div>
                        <p class="text-xl font-semibold tabular-nums">RM{{ k.jumlah }}</p>
                    </div>

                    <JalurMinggu :hari="k.hari" class="mt-4" />
                    <p class="mt-2 text-sm font-medium">{{ k.masa }}</p>

                    <dl class="mt-4 space-y-1 text-sm">
                        <div class="flex justify-between"><dt class="text-[#55588A]">Pendaftaran</dt><dd class="tabular-nums">RM{{ k.pendaftaran }}</dd></div>
                        <div class="flex justify-between"><dt class="text-[#55588A]">Buku & Modul</dt><dd class="tabular-nums">RM{{ k.modul }}</dd></div>
                        <div class="flex justify-between"><dt class="text-[#55588A]">Yuran Bulanan</dt><dd class="tabular-nums">RM{{ k.yuran }}</dd></div>
                    </dl>
                </KadPilihan>
            </div>
        </fieldset>
    </ClickSpark>
</template>
