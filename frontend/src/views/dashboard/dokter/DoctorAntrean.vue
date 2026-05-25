<!--
  HALAMAN ANTREAN PASIEN - DOKTER
  Sesuai Figma node 295-1468.
  Tabel antrean pasien hari ini dengan stat cards, filter, dan pagination.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Antrean Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Daftar pasien hari ini: 12 Oktober 2023</p>
      </div>
      <div class="flex gap-3">
        <div class="relative">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input v-model="searchQuery" type="text" placeholder="Cari nama atau no antrean..." class="pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50 w-64" />
        </div>
        <button class="w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">
          <Plus class="w-5 h-5" />
        </button>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Total Antrean</p>
          <UsersRound class="w-5 h-5 text-primary" />
        </div>
        <p class="text-3xl font-bold text-dark">42</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Menunggu</p>
          <Hourglass class="w-5 h-5 text-amber-500" />
        </div>
        <p class="text-3xl font-bold text-dark">15</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Sedang Diperiksa</p>
          <Stethoscope class="w-5 h-5 text-primary" />
        </div>
        <p class="text-3xl font-bold text-dark">3</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Selesai</p>
          <CircleCheck class="w-5 h-5 text-action" />
        </div>
        <p class="text-3xl font-bold text-dark">24</p>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <!-- Filter Bar -->
      <div class="p-5 border-b border-light-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="flex gap-2">
          <span class="text-sm font-medium text-gray-text mr-1">Filter:</span>
          <button v-for="f in filters" :key="f" @click="activeFilter = f" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all" :class="activeFilter === f ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-gray-100 text-gray-text hover:bg-gray-200'">{{ f }}</button>
        </div>
        <select class="px-3 py-2 text-sm border border-light-border rounded-xl bg-white text-dark font-medium">
          <option>Semua Poli</option>
          <option>Poli Penyakit Dalam</option>
          <option>Poli Umum</option>
        </select>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">No</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama Pasien</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">L/P</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Usia</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Jenis</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Waktu</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="row in filteredQueue" :key="row.id" class="hover:bg-mint/30 transition-colors">
              <td class="px-5 py-4 font-bold text-primary text-lg">{{ row.no }}</td>
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white" :class="row.avatarColor">{{ row.initials }}</div>
                  <div>
                    <p class="font-semibold text-dark">{{ row.name }}</p>
                    <p class="text-xs text-gray-text">{{ row.rm }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-center text-dark">{{ row.gender }}</td>
              <td class="px-5 py-4 text-center text-dark">{{ row.age }}</td>
              <td class="px-5 py-4 text-center">
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold" :class="row.jenis === 'BPJS' ? 'bg-primary/10 text-primary' : row.jenis === 'Umum' ? 'bg-action/10 text-action' : 'bg-amber-50 text-amber-600'">{{ row.jenis }}</span>
              </td>
              <td class="px-5 py-4 text-center text-dark font-medium">{{ row.time }}</td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold" :class="statusClass(row.status)">
                  <span class="w-1.5 h-1.5 rounded-full" :class="statusDot(row.status)"></span>
                  {{ row.status }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <button v-if="row.status === 'Menunggu'" class="px-4 py-1.5 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-primary-dark transition-colors">Panggil</button>
                <button v-else-if="row.status === 'Selesai'" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><Eye class="w-4 h-4 text-gray-text" /></button>
                <button v-else class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><MoreVertical class="w-4 h-4 text-gray-text" /></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-5 py-4 border-t border-light-border flex items-center justify-between">
        <p class="text-sm text-gray-text">Menampilkan 1-4 dari 42 antrean</p>
        <div class="flex gap-1.5">
          <button class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50"><ChevronLeft class="w-4 h-4" /></button>
          <button class="w-9 h-9 rounded-lg bg-primary text-white text-sm font-semibold shadow-md shadow-primary/20">1</button>
          <button class="w-9 h-9 rounded-lg border border-light-border text-gray-text text-sm font-semibold hover:bg-gray-100">2</button>
          <button class="w-9 h-9 rounded-lg border border-light-border text-gray-text text-sm font-semibold hover:bg-gray-100">3</button>
          <button class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50"><ChevronRight class="w-4 h-4" /></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Search, Plus, UsersRound, Hourglass, Stethoscope, CircleCheck, Eye, MoreVertical, ChevronLeft, ChevronRight } from 'lucide-vue-next'

const searchQuery = ref('')
const activeFilter = ref('Semua')
const filters = ['Semua', 'Menunggu', 'Sedang Diperiksa', 'Selesai']

const queueData = ref([
  { id: 1, no: 'A01', name: 'Budi Santoso', rm: 'RM-098234', initials: 'B', avatarColor: 'bg-primary', gender: 'L', age: '45 th', jenis: 'BPJS', time: '08:15', status: 'Sedang Diperiksa' },
  { id: 2, no: 'A02', name: 'Siti Aminah', rm: 'RM-098235', initials: 'S', avatarColor: 'bg-action', gender: 'P', age: '32 th', jenis: 'Umum', time: '08:20', status: 'Menunggu' },
  { id: 3, no: 'A03', name: 'Agus Pratama', rm: 'RM-098236', initials: 'A', avatarColor: 'bg-gray-400', gender: 'L', age: '58 th', jenis: 'BPJS', time: '08:45', status: 'Menunggu' },
  { id: 4, no: 'B12', name: 'Rina Wijaya', rm: 'RM-098200', initials: 'R', avatarColor: 'bg-primary', gender: 'P', age: '28 th', jenis: 'Asuransi', time: '07:30', status: 'Selesai' }
])

const filteredQueue = computed(() => {
  return queueData.value.filter(q => {
    const matchFilter = activeFilter.value === 'Semua' || q.status === activeFilter.value
    const matchSearch = q.name.toLowerCase().includes(searchQuery.value.toLowerCase()) || q.no.toLowerCase().includes(searchQuery.value.toLowerCase())
    return matchFilter && matchSearch
  })
})

const statusClass = (s) => {
  if (s === 'Sedang Diperiksa') return 'bg-primary/10 text-primary'
  if (s === 'Menunggu') return 'bg-amber-50 text-amber-600'
  return 'bg-action/10 text-action'
}
const statusDot = (s) => {
  if (s === 'Sedang Diperiksa') return 'bg-primary'
  if (s === 'Menunggu') return 'bg-amber-500'
  return 'bg-action'
}
</script>
