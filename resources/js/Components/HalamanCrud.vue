<script setup>
/**
 * Halaman CRUD kongsi: ringkasan, borang tambah/edit, carian, tab, jadual, pagination.
 * Setiap halaman hanya beri `medan` (borang) dan `lajur` (jadual).
 *
 * Beri `kad` = senarai jadi kad di telefon (SenaraiTelefon.vue). Tanpa `kad`, telefon guna jadual yang sama dengan desktop.
 *
 * Slot `atas` = kandungan di atas borang. Ubah rupa satu sel jadual dengan slot: <template #sel-status="{ baris }">...</template>
 */
import { computed, nextTick, ref, watch } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AppLayout from '../Layouts/AppLayout.vue'
import CountUp from './CountUp.vue'
import Pagination from './Pagination.vue'
import SenaraiTelefon from './SenaraiTelefon.vue'
import { useIsMobile } from '../composables/useIsMobile.js'

const props = defineProps({
    tajuk: { type: String, required: true },
    url: { type: String, required: true },         // contoh: /panel/pelajar
    senarai: { type: Object, required: true },     // hasil paginate()
    tapis: { type: Object, required: true },       // { cari, status }
    ringkasan: { type: Array, default: () => [] }, // [{ label, nilai }]
    tab: { type: Array, default: () => [] },       // [{ kunci, label, bil }]
    lajur: { type: Array, required: true },        // [{ kunci, label }]
    // jenis 'banyak' = beberapa kotak semak, nilai ialah senarai
    // [{ kunci, label, jenis, pilihan: [{ nilai, label }], wajib, separuh, asal, bantuan, tambahSahaja }]
    // jenis 'pil' = pilih satu butang. tambahSahaja = tidak dipaparkan semasa edit
    medan: { type: Array, required: true },
    petunjukCari: { type: String, default: 'Cari...' },
    kad: { type: Function, default: null },        // baris -> { tajuk, sub, kanan, butir }
})

const telefon = useIsMobile()
const gayaTelefon = computed(() => telefon.value && !!props.kad)

// ---------- Gaya (sama dengan sistem laporan pegawai bertugas) ----------
const kadClass = 'rounded-2xl bg-white ring-1 ring-[#EEEAF6] dark:bg-[#1A1826] dark:ring-white/[.06]'
const inputAsas = 'w-full rounded-xl border border-[#E4DCF7] bg-white/70 px-4 text-[#29233F] shadow-sm outline-none transition focus:border-purple-400 focus:ring-2 focus:ring-purple-200 dark:border-white/10 dark:bg-[#232033] dark:text-[#EEEBFA]'
// 16px di telefon: iPhone zum masuk jika tulisan lebih kecil
const inputClass = computed(() => `${inputAsas} ${gayaTelefon.value ? 'min-h-[52px] !px-3 py-3 text-base' : 'py-2.5 text-sm'}`)
const tabAktif = 'border-purple-800 bg-purple-800 text-white shadow-md shadow-purple-900/20'
const tabBiasa = 'border-[#E4DCF7] bg-white/70 text-gray-600 hover:border-purple-300 hover:text-purple-700 dark:border-white/10 dark:bg-white/5 dark:text-[#C9C4DE]'

// ---------- Carian & tab ----------
const cari = ref(props.tapis.cari)
const status = ref(props.tapis.status ?? 'semua')

const muatSemula = () => {
    router.get(props.url, { cari: cari.value, status: status.value }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

let pemasa
watch(cari, () => {
    clearTimeout(pemasa)
    pemasa = setTimeout(muatSemula, 300) // tunggu pengguna berhenti menaip
})

const pilihTab = (kunci) => {
    status.value = kunci
    muatSemula()
}

// ---------- Borang ----------
const medanPapar = computed(() => props.medan.filter((m) => !(m.tambahSahaja && idEdit.value)))
const nilaiKosong = () => Object.fromEntries(props.medan.map((m) => [m.kunci, m.asal ?? '']))
const form = useForm(nilaiKosong())
const idEdit = ref(null) // null = mod tambah
const terbuka = ref(false) // true = halaman borang, senarai disorok

const isiBorang = (nilai) => {
    form.clearErrors()
    props.medan.forEach((m) => { form[m.kunci] = nilai[m.kunci] ?? '' })
}

// Yang skrol ialah kandungan AppLayout, bukan window. Balik dari borang = balik ke kad yang sama
const akar = ref(null)
const ruangSkrol = () => akar.value?.closest('.overflow-y-auto')
let kedudukan = 0

const bukaBorang = async (id, nilai) => {
    kedudukan = ruangSkrol()?.scrollTop ?? 0
    idEdit.value = id
    isiBorang(nilai)
    terbuka.value = true
    window.scrollTo({ top: 0 })
    if (!gayaTelefon.value) return
    await nextTick()
    ruangSkrol()?.scrollTo({ top: 0 })
}

const mulaTambah = () => bukaBorang(null, nilaiKosong())
const mulaEdit = (baris) => bukaBorang(baris.id, baris)

const batal = async () => {
    terbuka.value = false
    idEdit.value = null
    isiBorang(nilaiKosong())
    window.scrollTo({ top: 0 })
    if (!gayaTelefon.value) return
    await nextTick()
    ruangSkrol()?.scrollTo({ top: kedudukan })
}

// Fail tidak boleh dihantar dengan PUT, jadi guna POST + _method
const adaGambar = props.medan.some((m) => m.jenis === 'gambar')
const pilihGambar = (kunci, e) => { form[kunci] = e.target.files[0] ?? '' }

const simpan = () => {
    const pilihan = { preserveScroll: true, onSuccess: batal }

    if (adaGambar) {
        form.transform((data) => ({
            ...data,
            // Teks = URL gambar lama, tidak perlu dihantar semula
            ...Object.fromEntries(props.medan.filter((m) => m.jenis === 'gambar' && !(data[m.kunci] instanceof File)).map((m) => [m.kunci, null])),
            ...(idEdit.value && { _method: 'put' }),
        })).post(idEdit.value ? `${props.url}/${idEdit.value}` : props.url, { ...pilihan, forceFormData: true })
        return
    }

    if (idEdit.value) form.put(`${props.url}/${idEdit.value}`, pilihan)
    else form.post(props.url, pilihan)
}

const padam = (baris) => {
    if (!confirm('Padam rekod ini?')) return

    router.delete(`${props.url}/${baris.id}`, {
        preserveScroll: true,
        onSuccess: () => { if (idEdit.value === baris.id) batal() },
    })
}

const teksButang = computed(() => {
    if (form.processing) return 'Menyimpan...'
    return idEdit.value ? 'Kemas kini' : 'Simpan'
})
</script>

<template>
    <Head :title="tajuk" />

    <AppLayout :title="tajuk" :penuh="gayaTelefon && !terbuka" :fokus="gayaTelefon && terbuka">
        <div v-if="gayaTelefon && !terbuka" ref="akar" class="min-h-full">
            <SenaraiTelefon
                v-model:cari="cari" :tajuk="tajuk" :senarai="senarai" :ringkasan="ringkasan" :tab="tab" :status="status" :lajur="lajur" :kad="kad" :petunjuk-cari="petunjukCari"
                @tab="pilihTab" @tambah="mulaTambah" @edit="mulaEdit" @padam="padam"
            >
                <template v-for="(_, nama) in $slots" :key="nama" #[nama]="data"><slot :name="nama" v-bind="data ?? {}" /></template>
            </SenaraiTelefon>
        </div>
        <div v-else ref="akar" class="space-y-5 text-[#29233F] dark:text-[#EEEBFA]">
            <!-- RINGKASAN -->
            <dl v-show="!terbuka" class="flex flex-wrap items-baseline gap-x-8 gap-y-2 px-1 text-[13px]">
                <div v-for="r in ringkasan" :key="r.label" class="flex items-baseline gap-2">
                    <dt class="text-[#6B6680] dark:text-[#8F8AA8]">{{ r.label }}</dt>
                    <dd class="text-[16px] font-semibold">{{ r.awalan }}<CountUp :ke="r.nilai" /></dd>
                </div>
            </dl>

            <div v-show="!terbuka" class="space-y-5">
                <slot name="atas" />
            </div>

            <div>
                <!-- HALAMAN TAMBAH / EDIT -->
                <section v-if="terbuka" :class="gayaTelefon ? 'kad-kilat mb-28 p-4' : [kadClass, 'p-6']" class="mx-auto w-full max-w-2xl">
                    <button v-if="!gayaTelefon" type="button" class="-ml-2 mb-3 flex h-11 items-center gap-2 rounded-full px-3 text-sm font-semibold text-purple-800 hover:bg-[#F3EFFA] dark:text-purple-300 dark:hover:bg-white/5" @click="batal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
                        Kembali ke senarai
                    </button>
                    <h3 class="mb-5 text-[16px] font-semibold">{{ idEdit ? 'Edit rekod' : 'Tambah rekod' }}</h3>

                    <form class="grid grid-cols-2 gap-4" @submit.prevent="simpan">
                        <div v-for="m in medanPapar" :key="m.kunci" :class="m.separuh ? 'col-span-1' : 'col-span-2'">
                            <label :for="['banyak', 'pil'].includes(m.jenis) ? undefined : m.kunci" class="mb-1.5 block text-sm font-semibold">{{ m.label }}</label>

                            <div v-if="m.jenis === 'banyak'" role="group" :aria-label="m.label" class="space-y-1">
                                <label v-for="p in m.pilihan" :key="p.nilai" class="flex min-h-10 cursor-pointer items-center gap-3 rounded-xl px-2 text-sm hover:bg-[#F3EFFA] dark:hover:bg-white/5">
                                    <input v-model="form[m.kunci]" type="checkbox" :value="p.nilai" class="size-5 rounded-md border-[#CFC4F2] text-purple-800 focus:ring-purple-300 dark:border-white/20 dark:bg-[#232033]">
                                    {{ p.label }}
                                </label>
                            </div>

                            <div v-else-if="m.jenis === 'pil'" role="radiogroup" :aria-label="m.label" class="flex flex-wrap gap-2">
                                <label v-for="p in m.pilihan" :key="p.nilai" class="cursor-pointer">
                                    <input v-model="form[m.kunci]" type="radio" :name="m.kunci" :value="p.nilai" class="peer sr-only">
                                    <span class="flex min-h-11 items-center rounded-full bg-[#F3EFFA] px-5 text-sm font-semibold peer-checked:bg-purple-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-violet-400 dark:bg-white/5 dark:peer-checked:bg-violet-600">{{ p.label }}</span>
                                </label>
                            </div>

                            <select v-else-if="m.pilihan" :id="m.kunci" v-model="form[m.kunci]" :required="m.wajib" :class="inputClass">
                                <option value="">Pilih</option>
                                <option v-for="p in m.pilihan" :key="p.nilai" :value="p.nilai">{{ p.label }}</option>
                            </select>

                            <input
                                v-else-if="m.jenis === 'gambar'" :id="m.kunci" :key="`${m.kunci}-${idEdit}-${form.wasSuccessful}`"
                                type="file" accept="image/jpeg,image/png,image/webp" :class="inputClass" @change="pilihGambar(m.kunci, $event)"
                            >
                            <input
                                v-else
                                :id="m.kunci" v-model="form[m.kunci]"
                                :type="m.jenis ?? 'text'" :autocomplete="m.jenis === 'password' ? 'new-password' : undefined" :step="m.jenis === 'number' ? '0.01' : undefined"
                                :required="m.wajib" :class="inputClass"
                            />

                            <p v-if="m.bantuan" class="mt-1 text-xs text-[#6B6680] dark:text-[#A9A4C0]">{{ m.bantuan }}</p>
                            <p v-if="form.errors[m.kunci]" class="mt-1 text-xs text-red-600">{{ form.errors[m.kunci] }}</p>
                        </div>

                        <!-- Telefon: melekat di bawah skrin, dalam zon ibu jari -->
                        <div :class="gayaTelefon ? 'bar-simpan fixed inset-x-0 bottom-0 z-40 flex-row-reverse bg-white px-4 pt-3 dark:bg-[#232033]' : 'col-span-2 pt-1'" class="flex gap-2">
                            <button
                                type="submit" :disabled="form.processing"
                                :class="gayaTelefon ? 'h-[52px] text-base' : 'h-11 text-sm'" class="flex-1 rounded-full bg-purple-900 px-5 font-medium text-white transition hover:bg-purple-800 disabled:opacity-50"
                            >
                                {{ teksButang }}
                            </button>
                            <button
                                type="button"
                                :class="gayaTelefon ? 'h-[52px] text-base' : 'h-11 text-sm'" class="rounded-full px-5 font-medium text-[#6B6680] ring-1 ring-[#E4DCF7] hover:bg-[#F3EFFA] dark:text-[#C9C4DE] dark:ring-white/10 dark:hover:bg-white/5"
                                @click="batal"
                            >
                                Batal
                            </button>
                        </div>
                    </form>
                </section>

                <div v-show="!terbuka" class="min-w-0 space-y-5">
                    <button type="button" class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-purple-900 px-6 text-sm font-semibold text-white transition hover:bg-purple-800 active:scale-[.98] sm:ml-auto sm:w-auto" @click="mulaTambah">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="size-4" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                        Tambah rekod
                    </button>
                    <!-- CARIAN & TAB -->
                    <section :class="kadClass" class="p-5">
                        <input v-model="cari" type="search" :placeholder="petunjukCari" :aria-label="petunjukCari" :class="inputClass" />

                        <div v-if="tab.length" class="mt-4 flex flex-wrap gap-2">
                            <button
                                v-for="t in tab" :key="t.kunci" type="button"
                                class="rounded-xl border px-3.5 py-2.5 text-xs font-semibold transition"
                                :class="status === t.kunci ? tabAktif : tabBiasa"
                                @click="pilihTab(t.kunci)"
                            >
                                {{ t.label }} <span class="ml-1 opacity-70">({{ t.bil }})</span>
                            </button>
                        </div>
                    </section>

                    <!-- JADUAL -->
                    <section :class="kadClass" class="overflow-hidden">
                        <div class="flex items-center justify-between border-b border-purple-100/70 px-5 py-4 dark:border-white/[.06]">
                            <h3 class="font-bold">Rekod {{ tajuk.toLowerCase() }}</h3>
                            <span class="rounded-lg bg-purple-100 px-3 py-1.5 text-xs font-bold text-purple-800">{{ senarai.total }} Rekod</span>
                        </div>

                        <div class="tanpa-skrol overflow-x-auto">
                            <table class="w-full table-auto text-left text-sm">
                                <thead>
                                    <tr class="border-b border-purple-100/70 text-[11px] uppercase tracking-wider text-gray-500 dark:border-white/[.06] dark:text-[#8F8AA8]">
                                        <th v-for="l in lajur" :key="l.kunci" class="whitespace-nowrap px-4 py-3.5">{{ l.label }}</th>
                                        <th class="px-4 py-3.5 text-right">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-purple-100/50 dark:divide-white/[.06]">
                                    <tr v-for="baris in senarai.data" :key="baris.id" class="transition hover:bg-purple-50/40 dark:hover:bg-white/5">
                                        <td v-for="l in lajur" :key="l.kunci" class="px-4 py-4">
                                            <slot :name="`sel-${l.kunci}`" :baris="baris">{{ baris[l.kunci] ?? '-' }}</slot>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-xs font-semibold">
                                            <slot name="tindakan" :baris="baris" />
                                            <button type="button" class="rounded-lg px-2.5 py-2 text-purple-700 hover:bg-purple-50 dark:text-purple-300 dark:hover:bg-white/5" @click="mulaEdit(baris)">Edit</button>
                                            <button type="button" class="rounded-lg px-2.5 py-2 text-red-500 hover:bg-red-50 hover:text-red-700 dark:hover:bg-white/5" @click="padam(baris)">Padam</button>
                                        </td>
                                    </tr>
                                    <tr v-if="!senarai.data.length">
                                        <td :colspan="lajur.length + 1" class="px-4 py-10 text-center text-gray-500">Tiada rekod.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-5 pb-4"><Pagination :links="senarai.links" /></div>
                    </section>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.bar-simpan { padding-bottom: max(env(safe-area-inset-bottom), 14px); border-radius: 26px 26px 0 0; box-shadow: 0 -10px 26px -18px rgba(60, 35, 130, .5); }
</style>
