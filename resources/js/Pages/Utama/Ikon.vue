<script setup>
import { garis, subjek as senaraiSubjek } from './ikon.js'
defineProps({ nama: String, subjek: String })
</script>

<template>
    <svg v-if="$props.subjek" class="iks" viewBox="0 0 48 48" aria-hidden="true" v-html="senaraiSubjek[$props.subjek]" />
    <svg v-else class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" v-html="garis[nama]" />
</template>
