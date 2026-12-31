<script setup>
// Ikon ringkas (SVG) untuk menu. Tambah ikon baru dengan menambah kunci dalam LALUAN.
defineProps({ nama: { type: String, required: true } })

const LALUAN = {
    home: 'M12 3 3 10.5V21h6v-6h6v6h6V10.5L12 3Z',
    urus: 'M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z',
    qr: 'M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v3h-3v-3Zm-5 5h3v3h-3v-3Zm5 0h3v3h-3v-3Z',
    bayar: 'M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2H3V6Zm0 4h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8Zm3 4v2h5v-2H6Z',
    sejarah: 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 5v5.4l3.6 2.1-1 1.6L11 13V7h2Z',
    exam: 'M5 3h10l4 4v14H5V3Zm9 1.5V8h3.5L14 4.5ZM8 12h8v1.5H8V12Zm0 3.5h8V17H8v-1.5Z',
    daftar: 'M6 2h8l5 5v15H6V2Zm7 1.5V8h4.5L13 3.5ZM11 11h2v3h3v2h-3v3h-2v-3H8v-2h3v-3Z',
    pelajar: 'M12 3 1 9l11 6 9-4.9V17h2V9L12 3Zm-6 9.2v4L12 20l6-3.8v-4L12 15.5 6 12.2Z',
    kelas: 'M3 4h7a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H3V4Zm18 0h-7a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h7V4Z',
    profil: 'M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5Z',
}
</script>

<template>
    <svg viewBox="0 0 24 24" fill="currentColor" class="size-full" aria-hidden="true">
        <path :d="LALUAN[nama] ?? LALUAN.home" />
    </svg>
</template>
