<script setup>
// Butang WhatsApp dalam jadual. Mesej datang siap dari server (App\Services\MesejWasap).
defineProps({
    href: { type: String, default: null }, // null = tiada butang
    label: { type: String, required: true },
})
</script>

<template>
    <a
        v-if="href" :href="href" target="_blank" rel="noopener" :title="`${label} melalui WhatsApp`"
        class="inline-block rounded-lg px-2.5 py-2 text-green-700 hover:bg-green-50 dark:text-green-400 dark:hover:bg-white/5"
    >{{ label }}</a>
</template>
