<script setup>
// Profil: nama, emel, password, log keluar. Semua peranan.
import { computed } from 'vue'
import { Head, router, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

const user = computed(() => usePage().props.auth.user)
const anak = computed(() => usePage().props.anakSaya ?? [])

const maklumat = useForm({ name: user.value.name, email: user.value.email })
const kataLaluan = useForm({ current_password: '', password: '', password_confirmation: '' })

const simpanMaklumat = () => maklumat.patch('/profile', { preserveScroll: true })
const simpanPassword = () => kataLaluan.put('/password', {
    errorBag: 'updatePassword',
    preserveScroll: true,
    onSuccess: () => kataLaluan.reset(),
})

const MEDAN_PASSWORD = [
    { kunci: 'current_password', label: 'Password sekarang', auto: 'current-password' },
    { kunci: 'password', label: 'Password baru', auto: 'new-password' },
    { kunci: 'password_confirmation', label: 'Taip semula password baru', auto: 'new-password' },
]
const input = 'h-12 w-full rounded-2xl border-0 bg-[#F3EFFA] px-4 text-base focus:ring-2 focus:ring-violet-500 dark:bg-white/10'
const butang = 'h-12 rounded-full bg-purple-900 px-6 font-semibold text-white active:scale-[.98] disabled:opacity-50 dark:bg-violet-600'
</script>

<template>
    <Head title="Profil" />

    <AppLayout title="Profil">
        <div class="mx-auto grid max-w-5xl items-start gap-5 text-[#2A2440] dark:text-[#EEEBFA] lg:grid-cols-2">
            <form class="kad-kaca space-y-4 p-5 sm:p-6" @submit.prevent="simpanMaklumat">
                <h2 class="text-lg font-semibold">Maklumat akaun</h2>
                <div v-for="m in [{ kunci: 'name', label: 'Nama', jenis: 'text' }, { kunci: 'email', label: 'Emel', jenis: 'email' }]" :key="m.kunci">
                    <label :for="m.kunci" class="mb-1.5 block text-sm font-medium">{{ m.label }}</label>
                    <input :id="m.kunci" v-model="maklumat[m.kunci]" :type="m.jenis" :autocomplete="m.kunci" required :class="input">
                    <p v-if="maklumat.errors[m.kunci]" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ maklumat.errors[m.kunci] }}</p>
                </div>
                <button type="submit" :disabled="maklumat.processing" :class="butang">{{ maklumat.recentlySuccessful ? 'Disimpan' : 'Simpan' }}</button>
            </form>

            <form class="kad-kaca space-y-4 p-5 sm:p-6" @submit.prevent="simpanPassword">
                <h2 class="text-lg font-semibold">Tukar password</h2>
                <div v-for="m in MEDAN_PASSWORD" :key="m.kunci">
                    <label :for="m.kunci" class="mb-1.5 block text-sm font-medium">{{ m.label }}</label>
                    <input :id="m.kunci" v-model="kataLaluan[m.kunci]" type="password" :autocomplete="m.auto" required :class="input">
                    <p v-if="kataLaluan.errors[m.kunci]" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ kataLaluan.errors[m.kunci] }}</p>
                </div>
                <button type="submit" :disabled="kataLaluan.processing" :class="butang">{{ kataLaluan.recentlySuccessful ? 'Password ditukar' : 'Tukar password' }}</button>
            </form>

            <section v-if="anak.length" class="kad-kaca p-5 sm:p-6">
                <h2 class="text-lg font-semibold">Anak saya</h2>
                <ul class="mt-2 divide-y divide-[#EEEAF6] dark:divide-white/10">
                    <li v-for="a in anak" :key="a.daftar_id" class="py-3">
                        <p class="font-medium">{{ a.nama }}</p>
                        <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ a.kelas }}</p>
                    </li>
                </ul>
                <a href="/daftar" class="mt-2 inline-flex h-11 items-center font-semibold text-purple-800 underline underline-offset-4 dark:text-purple-300">Daftar anak lain</a>
            </section>

            <button type="button" class="h-12 rounded-full bg-white/85 font-semibold text-rose-600 active:scale-[.98] dark:bg-white/10 dark:text-rose-400" @click="router.post('/logout')">Log keluar</button>
        </div>
    </AppLayout>
</template>
