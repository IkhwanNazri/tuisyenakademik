<script setup>
// Akaun lama belum ada No. IC. Keluar di Home sehingga diisi, supaya boleh log masuk guna IC.
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const belumAda = computed(() => !usePage().props.auth.user.ic)
</script>

<template>
    <section v-if="belumAda" class="flex flex-wrap items-center justify-between gap-x-5 gap-y-3 rounded-3xl bg-[#FFE9A6] p-4 text-[#3A2600]">
        <div class="min-w-0 flex-1 basis-52">
            <h2 class="text-[17px] font-semibold leading-snug">Isi No. IC anda</h2>
            <p class="text-sm">Lepas ini boleh log masuk guna No. IC, tidak perlu taip email.</p>
        </div>
        <Link href="/profile?isi=ic" class="grid h-11 place-items-center rounded-full bg-[#4A1A96] px-5 text-[15px] font-semibold text-white active:scale-[.97]">Isi sekarang</Link>
    </section>
</template>
