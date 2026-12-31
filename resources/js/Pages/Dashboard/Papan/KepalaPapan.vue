<script setup>
// Salam, jam dan butang tindakan pantas
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { useJamPapan } from './useJamPapan'

defineProps({
    tindakan: { type: Array, required: true }, // [{ label, href, ikon, gaya: 'butang-ungu' | 'butang-kaca' }]
})

const nama = computed(() => usePage().props.auth.user.name)
const { salam, jam, ampm, jamIso, tarikhHariIni } = useJamPapan()
</script>

<template>
    <header class="flex flex-wrap items-end justify-between gap-4 px-1 pt-1">
        <div>
            <p class="text-[17px]">{{ salam }}, <span class="sorot-nama font-semibold">{{ nama }}</span></p>
            <p class="mt-1 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <time :datetime="jamIso" class="text-[40px] font-semibold leading-none tracking-tight tabular-nums">
                    {{ jam }}<span class="ml-1 text-[20px] text-black dark:text-[#8F8AA8]">{{ ampm }}</span>
                </time>
                <span class="text-[15px] font-medium capitalize text-[#4A4566] dark:text-[#C9C4DE]">{{ tarikhHariIni }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <Link v-for="t in tindakan" :key="t.href" :href="t.href" :aria-label="t.label" class="butang-ikon" :class="t.gaya">
                <FontAwesomeIcon :icon="t.ikon" class="text-[17px]" />
                <span class="tip" role="tooltip">{{ t.label }}</span>
            </Link>
        </div>
    </header>
</template>
