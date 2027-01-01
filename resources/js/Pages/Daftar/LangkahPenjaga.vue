<script setup>
import MedanInput from './MedanInput.vue'

// Langkah 3: maklumat penjaga dan akaun login
defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    passwordMinimum: { type: Number, default: 8 },
    akaun: { type: Object, default: null },
})
</script>

<template>
    <div class="grid gap-5 sm:grid-cols-2">
        <MedanInput v-model="form.guardian_first_name" label="Nama Penuh Penjaga" autocomplete="name" placeholder="Nama penuh" :ralat="ralat.guardian_first_name" />
        <MedanInput v-model="form.guardian_mobile" label="No. Telefon (WhatsApp)" jenis="tel" autocomplete="tel" placeholder="Contoh: 0123456789" :ralat="ralat.guardian_mobile" />
        <div class="sm:col-span-2">
            <MedanInput v-model="form.alamat" label="Alamat / Kediaman Pelajar" jenis="teks-panjang" autocomplete="street-address" placeholder="Alamat lengkap" :ralat="ralat.alamat" />
        </div>
        <p v-if="akaun" class="squircle [--jejari:18px] bg-[#EDE7FB] p-4 sm:col-span-2">
            Anak ini akan masuk ke akaun <strong class="break-words font-semibold">{{ akaun.email }}</strong>.
        </p>
        <template v-else>
            <MedanInput v-model="form.guardian_ic" label="No. IC Penjaga (untuk log masuk)" inputmode="numeric" maxlength="14" autocomplete="username" placeholder="Contoh: 850102101234" :ralat="ralat.guardian_ic" />
            <MedanInput v-model="form.guardian_email" label="Email (untuk resit)" jenis="email" autocomplete="email" placeholder="Contoh: ali@gmail.com" :ralat="ralat.guardian_email" />
            <MedanInput v-model="form.password" label="Password" jenis="password" autocomplete="new-password" :placeholder="`Minimum ${passwordMinimum} aksara`" :ralat="ralat.password" />
            <MedanInput v-model="form.password_confirmation" label="Pengesahan Password" jenis="password" autocomplete="new-password" placeholder="Taip semula password" :ralat="ralat.password_confirmation" />
        </template>
    </div>
</template>
