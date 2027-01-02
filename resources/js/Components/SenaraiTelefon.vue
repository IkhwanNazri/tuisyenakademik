<script setup>
/**
 * Senarai admin di telefon, dibuka oleh HalamanCrud: kepala ungu, kad, dan butang dalam zon ibu jari.
 *  - Cari, tapis dan tambah: bar terapung di atas nav bawah
 *  - Tekan kad: helaian dari bawah dengan butiran dan semua tindakan
 * Slot sama dengan HalamanCrud, ditambah `lencana` untuk lencana pada kad.
 */
import { computed, nextTick, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import CountUp from './CountUp.vue'
import Helaian from './Helaian.vue'
import IkonHias from './IkonHias.vue'

const props = defineProps({
    tajuk: { type: String, required: true },
    senarai: { type: Object, required: true },
    ringkasan: { type: Array, required: true },
    tab: { type: Array, required: true },
    status: { type: String, required: true },
    lajur: { type: Array, required: true },
    kad: { type: Function, required: true }, // baris -> { tajuk, sub, kanan, butir: [[label, nilai]] }
    petunjukCari: { type: String, required: true },
})
const cari = defineModel('cari', { type: String })
const emit = defineEmits(['tambah', 'edit', 'padam', 'tab'])

const TEMA = ['ungu', 'jambu', 'kuning', 'biru', 'hijau']
const baris = computed(() => props.senarai.data.map((b, i) => ({ asal: b, tema: TEMA[i % TEMA.length], ...props.kad(b) })))

const tapisan = computed(() => props.tab.find((t) => t.kunci === props.status && t.kunci !== 'semua'))
const helaianTapis = ref(null)
const pilihTab = (kunci) => {
    helaianTapis.value.tutup()
    emit('tab', kunci)
}

// Simpan id, bukan baris: butiran ikut data terbaru selepas server menjawab
const helaian = ref(null)
const idDipilih = ref(null)
const dipilih = computed(() => baris.value.find((b) => b.asal.id === idDipilih.value))
const buka = async (id) => {
    idDipilih.value = id
    await nextTick()
    helaian.value.buka()
}
const tutupDan = (nama) => {
    const asal = dipilih.value.asal
    helaian.value.tutup()
    emit(nama, asal)
}

const sebelum = computed(() => props.senarai.links[0]?.url)
const selepas = computed(() => props.senarai.links.at(-1)?.url)
</script>

<template>
    <div class="latar min-h-full px-4 pb-52 pt-[max(env(safe-area-inset-top),16px)] text-[#2A2440] dark:text-[#EEEBFA]">
        <header class="px-1 text-white">
            <div class="flex items-baseline justify-between gap-3">
                <h1 class="text-[26px] font-bold leading-tight tracking-tight">{{ tajuk }}</h1>
                <p class="text-right text-sm font-semibold" role="status"><template v-if="tapisan">{{ tapisan.label }}: </template>{{ senarai.total }} rekod</p>
            </div>
            <dl class="mt-3 grid gap-x-4 gap-y-2.5" :class="ringkasan.length === 3 ? 'grid-cols-3' : 'grid-cols-2'">
                <div v-for="r in ringkasan" :key="r.label" class="flex flex-col-reverse justify-end">
                    <dt class="text-[13px] leading-snug">{{ r.label }}</dt>
                    <dd class="text-2xl font-bold leading-tight tabular-nums">{{ r.awalan }}<CountUp :ke="r.nilai" /></dd>
                </div>
            </dl>
        </header>

        <div class="atas mt-4 space-y-3"><slot name="atas" /></div>

        <ul class="mt-4 space-y-2.5">
            <li v-for="b in baris" :key="b.asal.id">
                <button type="button" aria-haspopup="dialog" class="kad kad-kilat flex min-h-[76px] w-full items-center gap-3 px-3.5 py-3 text-left" @click="buka(b.asal.id)">
                    <IkonHias :ikon="(b.tajuk ?? '-').trim().charAt(0).toUpperCase()" :tema="b.tema" :saiz="44" bulat class="!text-xl" />
                    <span class="min-w-0 flex-1">
                        <span class="flex justify-between gap-3 text-[15px] leading-snug">
                            <span class="line-clamp-2 min-w-0 break-words font-semibold">{{ b.tajuk ?? '-' }}</span>
                            <span v-if="b.kanan" class="shrink-0 font-bold tabular-nums">{{ b.kanan }}</span>
                        </span>
                        <span class="block truncate text-[13px] text-[#5F5A75] dark:text-[#B4AFCA]">{{ b.sub }}</span>
                        <span v-if="$slots.lencana" class="mt-1 flex flex-wrap gap-1.5 empty:hidden"><slot name="lencana" :baris="b.asal" /></span>
                    </span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="-mr-1 size-4 shrink-0 text-[#8B7BB8]" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                </button>
            </li>
        </ul>
        <p v-if="!baris.length" class="kad-kilat px-5 py-8 text-center font-semibold">{{ cari || tapisan ? 'Tiada rekod yang sepadan.' : 'Tiada rekod lagi.' }}</p>

        <nav v-if="senarai.last_page > 1" aria-label="Muka surat" class="mt-4 grid grid-cols-[1fr_auto_1fr] items-center gap-3 text-sm font-semibold">
            <component :is="sebelum ? Link : 'span'" :href="sebelum" :aria-disabled="!sebelum" class="halaman">Sebelum</component>
            <span class="tabular-nums">{{ senarai.current_page }} / {{ senarai.last_page }}</span>
            <component :is="selepas ? Link : 'span'" :href="selepas" :aria-disabled="!selepas" class="halaman">Seterusnya</component>
        </nav>

        <!-- Zon ibu jari -->
        <div class="bar-alat fixed inset-x-0 z-30 px-3">
            <div class="mx-auto flex max-w-md items-center gap-2">
                <label class="cari flex h-[52px] min-w-0 flex-1 items-center gap-2.5 rounded-full bg-white pl-4 pr-2 dark:bg-[#3A3458]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" class="size-5 shrink-0 text-purple-800 dark:text-purple-300" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                    <input v-model="cari" type="search" enterkeyhint="search" placeholder="Cari" :aria-label="petunjukCari" class="h-full min-w-0 flex-1 border-0 bg-transparent p-0 text-base outline-none placeholder:text-[#6B6680] focus:ring-0 dark:placeholder:text-[#A9A4C0]" @keydown.enter="$event.target.blur()">
                </label>
                <button v-if="tab.length" type="button" aria-haspopup="dialog" :aria-label="tapisan ? `Tapis: ${tapisan.label}` : 'Tapis'" class="bulat" :class="tapisan ? 'bg-[#FFD02E] text-[#3A2600]' : 'bg-white text-purple-800 dark:bg-[#3A3458] dark:text-purple-300'" @click="helaianTapis.buka()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" class="size-6" aria-hidden="true"><path d="M4 7h16M7 12h10M10 17h4" /></svg>
                </button>
                <button type="button" aria-label="Tambah rekod" class="bulat bg-purple-900 text-white dark:bg-violet-600" @click="emit('tambah')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="size-6" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                </button>
            </div>
        </div>

        <Helaian v-if="tab.length" ref="helaianTapis" tajuk="Tapis">
            <div class="space-y-2">
                <button
                    v-for="t in tab" :key="t.kunci" type="button" :aria-pressed="status === t.kunci"
                    class="flex h-[52px] w-full items-center justify-between rounded-2xl px-4 font-semibold active:scale-[.98]"
                    :class="status === t.kunci ? 'bg-purple-900 text-white dark:bg-violet-600' : 'bg-[#F3EFFA] dark:bg-white/5'"
                    @click="pilihTab(t.kunci)"
                >{{ t.label }}<span class="tabular-nums">{{ t.bil }}</span></button>
            </div>
        </Helaian>

        <Helaian ref="helaian" :tajuk="dipilih?.tajuk ?? ''" :sub="dipilih?.sub">
            <template v-if="dipilih">
                <dl class="butiran divide-y divide-[#EEEAF6] text-[15px] dark:divide-white/10">
                    <div v-for="[label, nilai] in (dipilih.butir ?? []).filter(([, n]) => n)" :key="label" class="flex justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-[#5F5A75] dark:text-[#B4AFCA]">{{ label }}</dt><dd class="min-w-0 break-words text-right font-medium">{{ nilai }}</dd>
                    </div>
                    <!-- Lajur pertama ialah nama, sudah ada pada tajuk -->
                    <div v-for="l in lajur.slice(1)" :key="l.kunci" class="flex justify-between gap-4 py-2.5">
                        <dt class="shrink-0 text-[#5F5A75] dark:text-[#B4AFCA]">{{ l.label }}</dt>
                        <dd class="min-w-0 break-words text-right font-medium"><slot :name="`sel-${l.kunci}`" :baris="dipilih.asal">{{ dipilih.asal[l.kunci] ?? '-' }}</slot></dd>
                    </div>
                </dl>
                <div class="tindakan mt-4 grid gap-2" @click="helaian.tutup()"><slot name="tindakan" :baris="dipilih.asal" /></div>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <button type="button" class="h-[52px] rounded-full bg-purple-900 font-semibold text-white active:scale-[.98] dark:bg-violet-600" @click="tutupDan('edit')">Edit</button>
                    <button type="button" class="h-[52px] rounded-full font-semibold text-[#C4183C] ring-1 ring-rose-200 active:scale-[.98] dark:text-rose-300 dark:ring-white/10" @click="tutupDan('padam')">Padam</button>
                </div>
            </template>
        </Helaian>
    </div>
</template>

<style scoped>
/* Sama dengan kepala halaman ibu bapa (HalamanIbuBapa.vue) */
.latar { background: radial-gradient(70% 180px at 80% 0, rgba(255, 255, 255, .3), transparent), linear-gradient(180deg, #5B21B6, #7C4BDB 150px, #F3EDFD 400px); }
.dark .latar { background: linear-gradient(180deg, #4C1D95, #0F0E17 380px); }

.kad { transition: transform .12s ease; }
.kad:active { transform: scale(.98); }
.kad:focus-visible, .bulat:focus-visible, .halaman:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }

/* Duduk di atas butang Imbas yang terkeluar daripada nav bawah */
.bar-alat { bottom: calc(max(env(safe-area-inset-bottom), 14px) + 98px); }
.cari, .bulat { box-shadow: inset 0 0 0 1px rgba(91, 33, 182, .14), 0 12px 24px -10px rgba(45, 16, 120, .6); }
.cari:focus-within { box-shadow: inset 0 0 0 2px #7C3AED, 0 12px 24px -10px rgba(45, 16, 120, .6); }
.dark .cari, .dark .bulat { box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .22), 0 12px 24px -8px #000; }
.dark .cari:focus-within { box-shadow: inset 0 0 0 2px #A78BFA, 0 12px 24px -8px #000; }
.bulat { display: grid; width: 52px; height: 52px; flex-shrink: 0; place-items: center; border-radius: 50%; transition: transform .12s ease; }
.bulat:active { transform: scale(.92); }

.halaman { display: grid; height: 48px; place-items: center; border-radius: 999px; background: #fff; color: #4C1D95; }
.halaman[aria-disabled='true'] { opacity: .45; }
.dark .halaman { background: #2A2640; color: #DDD0FF; }

/* Slot dikongsi dengan jadual desktop: di sini jadi kad dan butang penuh */
.atas :slotted(*) { border-radius: 26px; }
.atas:empty { display: none; }
.butiran :slotted(.text-xs) { font-size: 13px; }
.tindakan :slotted(button), .tindakan :slotted(a) {
    display: grid; min-height: 52px; place-items: center; border-radius: 999px; background: #E5F5EA; color: #14603A; font-size: 16px; font-weight: 600; text-align: center;
}
.dark .tindakan :slotted(button), .dark .tindakan :slotted(a) { background: rgba(52, 211, 153, .15); color: #86EFAC; }
</style>
