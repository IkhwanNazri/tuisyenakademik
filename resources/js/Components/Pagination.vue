<script setup>
import { Link } from '@inertiajs/vue3'
defineProps({ links: { type: Array, default: () => [] } })
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap gap-1 mt-4">
        <template v-for="(link, i) in links" :key="i">
            <Link v-if="link.url" :href="link.url" v-html="link.label" preserve-scroll
                :class="['px-3 py-2 text-sm rounded-lg border', link.active ? 'bg-purple-900 text-white border-purple-900' : 'border-gray-200 dark:border-white/10 text-gray-700 dark:text-[#C9C4DE] hover:bg-gray-50 dark:hover:bg-white/10']" />
            <span v-else v-html="link.label" class="px-3 py-2 text-sm rounded-lg border border-gray-200 dark:border-white/10 text-gray-400 dark:text-[#8F8AA8]" />
        </template>
    </div>
</template>
