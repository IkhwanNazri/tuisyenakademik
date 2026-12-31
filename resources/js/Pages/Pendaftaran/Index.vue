<script setup>
import { computed, ref, watch } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import CountUp from '../../Components/CountUp.vue'
import Pagination from '../../Components/Pagination.vue'

// Data datang dari Admin\PendaftaranController@index
const props = defineProps({
    senarai: Object,      // paginate: { data, links, total }
    tapis: Object,        // { cari, status }
    jumlah: Object,       // { semua, paid }
    senaraiKelas: Array,  // nama kelas untuk dropdown
})

// ---------- Gaya (sama dengan sistem laporan pegawai bertugas) ----------
const kadClass = 'rounded-2xl bg-white ring-1 ring-[#EEEAF6] dark:bg-[#1A1826] dark:ring-white/[.06]'
const inputClass = 'w-full rounded-xl border border-white/80 bg-white/70 px-4 py-2.5 text-sm text-[#29233F] shadow-sm outline-none transition focus:border-purple-400 focus:ring-2 focus:ring-purple-200 dark:border-white/10 dark:bg-white/5 dark:text-[#EEEBFA]'

// ---------- Carian & tapis (dihantar ke server, sambung URL) ----------
const cari = ref(props.tapis.cari)
const status = ref(props.tapis.status)

const muatSemula = () => router.get('/panel/pendaftaran', { cari: cari.value, status: status.value }, {
    preserveState: true, preserveScroll: true, replace: true,
})

let pemasa
watch(cari, () => { clearTimeout(pemasa); pemasa = setTimeout(muatSemula, 300) }) // tunggu user berhenti menaip
const pilihStatus = (nilai) => { status.value = nilai; muatSemula() }

const tab = computed(() => [
    { kunci: 'semua', label: 'Semua', bil: props.jumlah.semua },
    { kunci: 'paid', label: 'Sudah bayar', bil: props.jumlah.paid },
    { kunci: 'belum', label: 'Belum bayar', bil: props.jumlah.semua - props.jumlah.paid },
])

// ---------- Borang tambah / edit (satu borang untuk dua kegunaan) ----------
const kosong = {
    student_name: '', mykid: '', gender: '', kelas: '', umur: '', jumlah: '', harga_kelas: '', alamat: '',
    guardian_first_name: '', guardian_email: '', guardian_mobile: '', status: 'pending',
}
const form = useForm({ ...kosong })
const idEdit = ref(null) // null = mod tambah

const mulaEdit = (d) => {
    idEdit.value = d.id
    form.defaults({ ...kosong, ...d }).reset()
    window.scrollTo({ top: 0, behavior: 'smooth' })
}
const batal = () => {
    idEdit.value = null
    form.defaults({ ...kosong }).reset()
    form.clearErrors()
}

const simpan = () => {
    const pilihan = { preserveScroll: true, onSuccess: batal }
    if (idEdit.value) form.put(`/panel/pendaftaran/${idEdit.value}`, pilihan)
    else form.post('/panel/pendaftaran', pilihan)
}

const padam = (d) => {
    if (!confirm(`Padam pendaftaran ${d.student_name}?`)) return
    router.delete(`/panel/pendaftaran/${d.id}`, { preserveScroll: true })
}

const rm = (n) => `RM ${Number(n || 0).toFixed(2)}`
</script>

<template>
    <Head title="Pendaftaran" />

    <AppLayout title="Pendaftaran">
        <div class="space-y-5 text-[#29233F] dark:text-[#EEEBFA]">
            <!-- Ringkasan satu baris (nombor mengira naik: gaya Vue Bits CountUp) -->
            <dl class="flex flex-wrap items-baseline gap-x-8 gap-y-2 px-1 text-[13px]">
                <div class="flex items-baseline gap-2">
                    <dt class="text-[#6B6680] dark:text-[#8F8AA8]">Jumlah pendaftaran</dt>
                    <dd class="text-[16px] font-semibold"><CountUp :ke="jumlah.semua" /></dd>
                </div>
                <div class="flex items-baseline gap-2">
                    <dt class="text-[#6B6680] dark:text-[#8F8AA8]">Sudah bayar</dt>
                    <dd class="text-[16px] font-semibold text-green-700 dark:text-green-400"><CountUp :ke="jumlah.paid" :tunda="150" /></dd>
                </div>
                <div class="flex items-baseline gap-2">
                    <dt class="text-[#6B6680] dark:text-[#8F8AA8]">Belum bayar</dt>
                    <dd class="text-[16px] font-semibold text-amber-700 dark:text-amber-400"><CountUp :ke="jumlah.semua - jumlah.paid" :tunda="300" /></dd>
                </div>
            </dl>

            <div class="grid grid-cols-1 gap-5 2xl:grid-cols-[minmax(300px,360px)_minmax(0,1fr)]">
                <!-- BORANG TAMBAH / EDIT -->
                <section :class="kadClass" class="h-fit p-6">
                    <h3 class="text-[16px] font-semibold">{{ idEdit ? 'Edit pendaftaran' : 'Tambah pendaftaran' }}</h3>
                    <p class="mb-5 mt-1 text-[13px] text-[#8E89A6]">Maklumat pelajar dan penjaga.</p>

                    <form @submit.prevent="simpan" class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">Nama pelajar</label>
                            <input v-model="form.student_name" type="text" :class="inputClass" required />
                            <p v-if="form.errors.student_name" class="mt-1 text-xs text-red-600">{{ form.errors.student_name }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">MyKid</label>
                                <input v-model="form.mykid" type="text" :class="inputClass" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">Umur</label>
                                <input v-model="form.umur" type="number" min="1" :class="inputClass" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">Jantina</label>
                                <select v-model="form.gender" :class="inputClass">
                                    <option value="">-</option>
                                    <option>Lelaki</option>
                                    <option>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">Kelas</label>
                                <select v-model="form.kelas" :class="inputClass">
                                    <option value="">-</option>
                                    <option v-for="k in senaraiKelas" :key="k" :value="k">{{ k }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">Harga kelas</label>
                                <input v-model="form.harga_kelas" type="number" step="0.01" :class="inputClass" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold">Jumlah bayaran</label>
                                <input v-model="form.jumlah" type="number" step="0.01" :class="inputClass" />
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">Alamat</label>
                            <textarea v-model="form.alamat" rows="2" :class="inputClass"></textarea>
                        </div>

                        <hr class="border-[#ECE8F6] dark:border-white/[.06]" />

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">Nama penjaga</label>
                            <input v-model="form.guardian_first_name" type="text" :class="inputClass" required />
                            <p v-if="form.errors.guardian_first_name" class="mt-1 text-xs text-red-600">{{ form.errors.guardian_first_name }}</p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">Emel penjaga</label>
                            <input v-model="form.guardian_email" type="email" :class="inputClass" required />
                            <p v-if="form.errors.guardian_email" class="mt-1 text-xs text-red-600">{{ form.errors.guardian_email }}</p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">No. telefon penjaga</label>
                            <input v-model="form.guardian_mobile" type="text" :class="inputClass" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold">Status</label>
                            <select v-model="form.status" :class="inputClass">
                                <option value="pending">Belum bayar</option>
                                <option value="paid">Sudah bayar</option>
                            </select>
                        </div>

                        <div class="flex gap-2 pt-1">
                            <button type="submit" :disabled="form.processing"
                                class="h-11 flex-1 rounded-full bg-purple-900 px-5 text-sm font-medium text-white transition hover:bg-purple-800 disabled:opacity-50">
                                {{ form.processing ? 'Menyimpan...' : (idEdit ? 'Kemas kini' : 'Simpan') }}
                            </button>
                            <button v-if="idEdit" type="button" @click="batal"
                                class="h-11 rounded-full px-5 text-sm font-medium text-[#6B6680] ring-1 ring-[#E4DCF7] hover:bg-[#F3EFFA] dark:text-[#C9C4DE] dark:ring-white/10 dark:hover:bg-white/5">
                                Batal
                            </button>
                        </div>
                    </form>
                </section>

                <!-- SENARAI -->
                <div class="min-w-0 space-y-5">
                    <section :class="kadClass" class="p-5">
                        <input v-model="cari" type="search" placeholder="Cari nama pelajar, penjaga, emel atau MyKid..." :class="inputClass" />

                        <div class="mt-4 flex flex-wrap gap-2" role="tablist">
                            <button v-for="t in tab" :key="t.kunci" type="button" @click="pilihStatus(t.kunci)"
                                :class="['rounded-xl border px-3.5 py-2.5 text-xs font-semibold transition',
                                    status === t.kunci
                                        ? 'border-purple-800 bg-purple-800 text-white shadow-md shadow-purple-900/20'
                                        : 'border-white bg-white/70 text-gray-600 hover:border-purple-300 hover:text-purple-700 dark:border-white/10 dark:bg-white/5 dark:text-[#C9C4DE]']">
                                {{ t.label }} <span class="ml-1 opacity-70">({{ t.bil }})</span>
                            </button>
                        </div>
                    </section>

                    <section :class="kadClass" class="overflow-hidden">
                        <div class="flex items-center justify-between border-b border-purple-100/70 px-5 py-4 dark:border-white/[.06]">
                            <h3 class="font-bold">Rekod pendaftaran</h3>
                            <span class="rounded-lg bg-purple-100 px-3 py-1.5 text-xs font-bold text-purple-800">{{ senarai.total }} Rekod</span>
                        </div>

                        <div class="tanpa-skrol overflow-x-auto">
                            <table class="w-full table-auto text-left">
                                <thead>
                                    <tr class="border-b border-purple-100/70 text-[11px] uppercase tracking-wider text-gray-400 dark:border-white/[.06]">
                                        <th class="px-4 py-3.5">Pelajar</th>
                                        <th class="px-4 py-3.5">Penjaga</th>
                                        <th class="px-4 py-3.5">Kelas</th>
                                        <th class="px-4 py-3.5">Status</th>
                                        <th class="px-4 py-3.5 text-right">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-purple-100/50 dark:divide-white/[.06]">
                                    <tr v-for="d in senarai.data" :key="d.id" class="transition hover:bg-purple-50/40 dark:hover:bg-white/5">
                                        <td class="px-4 py-4">
                                            <p class="text-sm font-semibold text-purple-800 dark:text-purple-300">{{ d.student_name }}</p>
                                            <p class="text-xs text-gray-400">{{ d.mykid || '-' }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <p class="text-sm font-medium">{{ d.guardian_first_name }}</p>
                                            <p class="text-xs text-gray-400">{{ d.guardian_email }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm">
                                            {{ d.kelas || '-' }}
                                            <p class="text-xs text-gray-400">{{ rm(d.harga_kelas) }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span :class="['rounded-full px-2.5 py-1 text-xs font-semibold',
                                                d.status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800']">
                                                {{ d.status === 'paid' ? 'Sudah bayar' : 'Belum bayar' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right">
                                            <button @click="mulaEdit(d)" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-purple-700 transition hover:bg-purple-50 dark:text-purple-300 dark:hover:bg-white/5">Edit</button>
                                            <button @click="padam(d)" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-700">Padam</button>
                                        </td>
                                    </tr>
                                    <tr v-if="!senarai.data.length">
                                        <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-400">Tiada rekod.</td>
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
