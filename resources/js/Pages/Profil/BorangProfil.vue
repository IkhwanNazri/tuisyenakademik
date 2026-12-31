<script setup>
// Borang kecil dalam helaian Profil
defineProps({
    form: { type: Object, required: true }, // useForm()
    medan: { type: Array, required: true }, // [{ kunci, label, jenis, auto, papan, had, pilihan }] pilihan = boleh kosong
    butang: { type: String, required: true },
})
defineEmits(['hantar'])
</script>

<template>
    <form class="space-y-4" @submit.prevent="$emit('hantar')">
        <div v-for="m in medan" :key="m.kunci">
            <label :for="m.kunci" class="mb-1.5 block text-sm font-medium">{{ m.label }}</label>
            <input :id="m.kunci" v-model="form[m.kunci]" :type="m.jenis" :autocomplete="m.auto" :inputmode="m.papan" :maxlength="m.had" :required="!m.pilihan" class="h-12 w-full rounded-2xl border-0 bg-[#F3EFFA] px-4 text-base focus:ring-2 focus:ring-violet-500 dark:bg-white/10">
            <p v-if="form.errors[m.kunci]" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors[m.kunci] }}</p>
        </div>
        <button type="submit" :disabled="form.processing" class="h-12 w-full rounded-full bg-purple-900 font-semibold text-white active:scale-[.98] disabled:opacity-50 dark:bg-violet-600">{{ form.processing ? 'Menyimpan' : butang }}</button>
    </form>
</template>
