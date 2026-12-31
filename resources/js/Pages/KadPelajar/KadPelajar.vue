<script setup>
// Satu kad pelajar saiz kad bank (85.6mm x 54mm). Semua ukuran dalam mm supaya cetakan tepat.
import KodQr from '../../Components/KodQr.vue'

defineProps({ pelajar: { type: Object, required: true } }) // { id, nama, kelas }

const logo = '/images/logo-pwa.webp'
</script>

<template>
    <article class="kad">
        <header>
            <img :src="logo" alt="">
            <p>Pusat Tuisyen<br>Akademik Terbilang</p>
        </header>
        <div class="isi">
            <div class="maklumat">
                <p class="nama" :class="{ panjang: pelajar.nama.length > 28 }">{{ pelajar.nama }}</p>
                <p class="kelas">{{ pelajar.kelas || 'Tiada kelas' }}</p>
                <p class="nombor">No. pelajar {{ pelajar.id }}</p>
            </div>
            <KodQr :pelajar-id="pelajar.id" :nama="pelajar.nama" class="qr" />
        </div>
    </article>
</template>

<style scoped>
.kad {
    display: flex;
    flex-direction: column;
    width: 85.6mm;
    height: 54mm;
    overflow: hidden;
    border: .2mm solid #B9BCDD; /* garis potong */
    border-radius: 3.2mm;
    background: #fff;
    color: #23256B;
    font-family: 'Poppins', sans-serif;
    break-inside: avoid;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
header {
    display: flex;
    flex: none;
    align-items: center;
    gap: 2.5mm;
    height: 14mm;
    padding: 0 4mm;
    background: #373A96;
    color: #fff;
    font-size: 8.5pt;
    font-weight: 600;
    line-height: 1.25;
}
header img { height: 11mm; filter: brightness(0) invert(1); }
.isi { display: flex; flex: 1; align-items: center; gap: 3mm; min-height: 0; padding: 0 3mm 0 4mm; }
.maklumat { flex: 1; min-width: 0; }
.nama {
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 5;
    font-size: 11.5pt;
    font-weight: 700;
    line-height: 1.2;
    overflow-wrap: anywhere;
}
.nama.panjang { font-size: 9.5pt; }
.kelas { display: inline-block; margin-top: 2mm; padding: .6mm 2.2mm; border-radius: 1.4mm; background: #FFD84D; font-size: 8.5pt; font-weight: 600; }
.nombor { margin-top: 1.6mm; color: #55588A; font-size: 7.5pt; }
.qr { flex: none; width: 34mm; padding: 0; border-radius: 0; }
</style>
