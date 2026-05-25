<!--
  HALAMAN JADWAL DOKTER - ADMIN
  Kelola jadwal praktik, kuota pasien, dan ketersediaan dokter.
  
  TODO (Backend): 
  - Fetch data jadwal dari API /api/admin/jadwal
  - Endpoint untuk tambah/edit/hapus jadwal
  - Endpoint untuk stat cards (total dokter, jadwal hari ini, dll)
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Jadwal Dokter</h1>
        <p class="text-sm text-gray-text mt-1">Kelola jadwal praktik, kuota pasien, dan ketersediaan dokter.</p>
      </div>
      <button 
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah Jadwal
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <!-- Total Dokter -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-surface flex items-center justify-center shrink-0">
          <Stethoscope class="w-6 h-6 text-primary" />
        </div>
        <div class="min-w-0">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total Dokter</p>
          <div class="flex items-baseline gap-2">
            <p class="text-2xl font-bold text-dark">124</p>
            <span class="text-xs font-semibold text-action">↑12%</span>
          </div>
        </div>
      </div>

      <!-- Jadwal Hari Ini -->
      <div class="bg-primary rounded-2xl p-5 border border-primary shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
          <CalendarCheck class="w-6 h-6 text-white" />
        </div>
        <div class="min-w-0">
          <p class="text-xs font-semibold text-white/70 uppercase tracking-wider">Jadwal Hari Ini</p>
          <div class="flex items-baseline gap-1.5">
            <p class="text-2xl font-bold text-white">48</p>
            <span class="text-xs font-medium text-white/70">Sesi Praktik</span>
          </div>
        </div>
      </div>

      <!-- Dokter Aktif -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-surface flex items-center justify-center shrink-0">
          <UserCheck class="w-6 h-6 text-primary" />
        </div>
        <div class="min-w-0">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Dokter Aktif</p>
          <div class="flex items-baseline gap-1.5">
            <p class="text-2xl font-bold text-dark">86</p>
            <span class="text-sm text-gray-text font-medium">/ 124</span>
          </div>
        </div>
      </div>

      <!-- Jadwal Penuh -->
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
          <AlertTriangle class="w-6 h-6 text-error" />
        </div>
        <div class="min-w-0">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Jadwal Penuh</p>
          <div class="flex items-baseline gap-2">
            <p class="text-2xl font-bold text-dark">12</p>
            <span class="text-xs font-semibold text-error">↑Butuh Perhatian</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <!-- Search + Filter Bar -->
      <div class="p-5 border-b border-light-border flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">
        <div class="flex items-center gap-3 w-full lg:w-auto">
          <div class="relative flex-1 lg:flex-none">
            <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Cari nama atau poli..." 
              class="w-full lg:w-72 pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50"
            />
          </div>
          <button class="p-2.5 border border-light-border rounded-xl hover:bg-gray-50 transition-colors shrink-0">
            <SlidersHorizontal class="w-4 h-4 text-gray-text" />
          </button>
        </div>
        <div class="flex gap-2 overflow-x-auto pb-1 lg:pb-0 w-full lg:w-auto scrollbar-hide">
          <button 
            v-for="cat in categories" 
            :key="cat"
            @click="activeCategory = cat"
            class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all duration-200"
            :class="activeCategory === cat 
              ? 'bg-primary text-white shadow-md shadow-primary/20' 
              : 'bg-gray-50 text-gray-text hover:bg-gray-100 border border-light-border'"
          >
            {{ cat }}
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama Dokter</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Spesialis / Poli</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Hari / Tanggal</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Jam Praktik</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Kuota</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr 
              v-for="doc in paginatedDoctors" 
              :key="doc.id"
              class="hover:bg-mint/30 transition-colors group"
            >
              <!-- Nama Dokter -->
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <img 
                    :src="doc.image" 
                    :alt="doc.name" 
                    class="w-10 h-10 rounded-full object-cover ring-2 ring-gray-100 group-hover:ring-primary/20 transition-all"
                  />
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate">{{ doc.name }}</p>
                    <p class="text-xs text-gray-text">NIP: {{ doc.nip }}</p>
                  </div>
                </div>
              </td>
              <!-- Spesialis / Poli -->
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ doc.spesialis }}</p>
                <p class="text-xs text-gray-text">{{ doc.poliType }}</p>
              </td>
              <!-- Hari / Tanggal -->
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ doc.hari }}</p>
                <p class="text-xs text-gray-text">{{ doc.tanggal }}</p>
              </td>
              <!-- Jam Praktik -->
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ doc.jam }}</p>
              </td>
              <!-- Kuota -->
              <td class="px-5 py-4 text-center">
                <div v-if="doc.kuota" class="flex items-center justify-center gap-1">
                  <div 
                    class="w-1.5 h-1.5 rounded-full"
                    :class="{
                      'bg-action': doc.kuotaTerisi / doc.kuota < 0.7,
                      'bg-amber-500': doc.kuotaTerisi / doc.kuota >= 0.7 && doc.kuotaTerisi / doc.kuota < 1,
                      'bg-error': doc.kuotaTerisi / doc.kuota >= 1
                    }"
                  ></div>
                  <span class="font-medium text-dark">{{ doc.kuotaTerisi }}/{{ doc.kuota }}</span>
                </div>
                <span v-else class="text-gray-text">–</span>
              </td>
              <!-- Status -->
              <td class="px-5 py-4 text-center">
                <span 
                  class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                  :class="statusClass(doc.status)"
                >
                  {{ doc.status }}
                </span>
              </td>
              <!-- Aksi -->
              <td class="px-5 py-4 text-center">
                <div class="relative">
                  <button 
                    @click="toggleMenu(doc.id)"
                    class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                  >
                    <MoreVertical class="w-4 h-4 text-gray-text" />
                  </button>
                  <!-- Dropdown Menu -->
                  <div 
                    v-if="openMenuId === doc.id" 
                    class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-10 w-40 py-1 animate-fade-in"
                  >
                    <button @click="editJadwal(doc)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50 transition-colors">
                      <Pencil class="w-4 h-4 text-gray-text" />
                      Edit Jadwal
                    </button>
                    <button @click="deleteJadwal(doc.id)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50 transition-colors">
                      <Trash2 class="w-4 h-4" />
                      Hapus
                    </button>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="filteredDoctors.length === 0" class="p-12 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
          <Search class="w-8 h-8 text-gray-400" />
        </div>
        <h3 class="text-lg font-bold text-dark mb-1">Tidak ditemukan</h3>
        <p class="text-sm text-gray-500">Tidak ada jadwal dokter yang sesuai dengan pencarian Anda.</p>
      </div>

      <!-- Pagination -->
      <div v-if="filteredDoctors.length > 0" class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">
          Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredDoctors.length }} jadwal
        </p>
        <div class="flex items-center gap-1.5">
          <button 
            @click="currentPage > 1 && currentPage--"
            :disabled="currentPage === 1"
            class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
          >
            <ChevronLeft class="w-4 h-4" />
          </button>
          <button 
            v-for="page in totalPages" 
            :key="page"
            @click="currentPage = page"
            class="w-9 h-9 rounded-lg text-sm font-semibold transition-all"
            :class="currentPage === page 
              ? 'bg-primary text-white shadow-md shadow-primary/20' 
              : 'text-gray-text hover:bg-gray-100 border border-light-border'"
          >
            {{ page }}
          </button>
          <button 
            @click="currentPage < totalPages && currentPage++"
            :disabled="currentPage === totalPages"
            class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
          >
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Teleport to="body">
      <div v-if="showAddModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <!-- Modal Header -->
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">{{ editingDoc ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
              <X class="w-5 h-5 text-gray-text" />
            </button>
          </div>
          <!-- Modal Body -->
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Dokter</label>
              <input v-model="form.name" type="text" placeholder="Masukkan nama dokter..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Spesialis</label>
                <select v-model="form.spesialis" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Spesialis</option>
                  <option v-for="cat in categories.slice(1)" :key="cat" :value="cat">{{ cat }}</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Poli</label>
                <input v-model="form.poliType" type="text" placeholder="cth. Poli Reguler A" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Hari</label>
                <input v-model="form.hari" type="text" placeholder="cth. Senin" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jam Praktik</label>
                <input v-model="form.jam" type="text" placeholder="cth. 08:00 - 12:00" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Kuota Pasien</label>
              <input v-model.number="form.kuota" type="number" placeholder="Jumlah kuota" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
          </div>
          <!-- Modal Footer -->
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">
              Batal
            </button>
            <button @click="saveJadwal" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              {{ editingDoc ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Click outside to close action menu -->
    <div v-if="openMenuId !== null" class="fixed inset-0 z-[5]" @click="openMenuId = null"></div>
  </div>
</template>

<script setup>
/*
 * HALAMAN KELOLA JADWAL DOKTER (ADMIN)
 * Menampilkan tabel jadwal dengan fitur search, filter poli, pagination, dan CRUD.
 */

import { ref, computed, onMounted, onUnmounted } from 'vue'
import { 
  Search, Plus, SlidersHorizontal, MoreVertical, 
  Pencil, Trash2, ChevronLeft, ChevronRight, X,
  Stethoscope, CalendarCheck, UserCheck, AlertTriangle
} from 'lucide-vue-next'

// State pencarian
const searchQuery = ref('')
const activeCategory = ref('Semua Poli')
const categories = ['Semua Poli', 'Penyakit Dalam', 'Anak', 'Kandungan', 'Jantung']

// Pagination
const currentPage = ref(1)
const perPage = 4

// Action menu
const openMenuId = ref(null)

// Modal
const showAddModal = ref(false)
const editingDoc = ref(null)
const form = ref({
  name: '',
  spesialis: '',
  poliType: '',
  hari: '',
  jam: '',
  kuota: null
})

// Data statis jadwal dokter (TODO Backend: Fetch dari API /api/admin/jadwal)
const doctors = ref([
  {
    id: 1,
    name: 'Dr. Sarah Jenkins, Sp.PD',
    nip: '198203042008012011',
    spesialis: 'Penyakit Dalam',
    poliType: 'Poli Reguler B',
    hari: 'Senin',
    tanggal: '12 Okt 2023',
    jam: '08:00 - 12:00',
    kuota: 30,
    kuotaTerisi: 12,
    status: 'Tersedia',
    image: '/assets/dashboard-dokter/Dr. Sarah.png'
  },
  {
    id: 2,
    name: 'Dr. Michael Chen, Sp.A',
    nip: '197511202005011004',
    spesialis: 'Anak',
    poliType: 'Poli Eksekutif',
    hari: 'Senin',
    tanggal: '12 Okt 2023',
    jam: '13:00 - 16:00',
    kuota: 20,
    kuotaTerisi: 17,
    status: 'Hampir Penuh',
    image: '/assets/dashboard-dokter/Dr. Michael.png'
  },
  {
    id: 3,
    name: 'Dr. Anita Rahman, Sp.OG',
    nip: '198805122014042001',
    spesialis: 'Kandungan',
    poliType: 'Poli Reguler A',
    hari: 'Selasa',
    tanggal: '13 Okt 2023',
    jam: '09:00 - 14:00',
    kuota: 25,
    kuotaTerisi: 25,
    status: 'Penuh',
    image: '/images/logo-rs.jpg'
  },
  {
    id: 4,
    name: 'Dr. Budi Santoso, Sp.J',
    nip: '196502281995031002',
    spesialis: 'Jantung',
    poliType: 'Poli Eksekutif',
    hari: 'Selasa',
    tanggal: '13 Okt 2023',
    jam: '',
    kuota: null,
    kuotaTerisi: null,
    status: 'Libur',
    image: '/assets/dashboard-dokter/Dr. Budi.png'
  },
  {
    id: 5,
    name: 'Dr. Lina Permata, Sp.PD',
    nip: '199001152015042003',
    spesialis: 'Penyakit Dalam',
    poliType: 'Poli Reguler A',
    hari: 'Rabu',
    tanggal: '14 Okt 2023',
    jam: '08:00 - 13:00',
    kuota: 30,
    kuotaTerisi: 5,
    status: 'Tersedia',
    image: '/images/logo-rs.jpg'
  },
  {
    id: 6,
    name: 'Dr. Rudi Hartono, Sp.A',
    nip: '198307142010011008',
    spesialis: 'Anak',
    poliType: 'Poli Reguler B',
    hari: 'Rabu',
    tanggal: '14 Okt 2023',
    jam: '09:00 - 12:00',
    kuota: 20,
    kuotaTerisi: 18,
    status: 'Hampir Penuh',
    image: '/images/logo-rs.jpg'
  },
  {
    id: 7,
    name: 'Dr. Maya Sari, Sp.OG',
    nip: '199205182016042001',
    spesialis: 'Kandungan',
    poliType: 'Poli Eksekutif',
    hari: 'Kamis',
    tanggal: '15 Okt 2023',
    jam: '10:00 - 15:00',
    kuota: 15,
    kuotaTerisi: 15,
    status: 'Penuh',
    image: '/images/logo-rs.jpg'
  },
  {
    id: 8,
    name: 'Dr. Andi Pratama, Sp.J',
    nip: '198812032012011005',
    spesialis: 'Jantung',
    poliType: 'Poli Reguler A',
    hari: 'Kamis',
    tanggal: '15 Okt 2023',
    jam: '13:00 - 17:00',
    kuota: 25,
    kuotaTerisi: 10,
    status: 'Tersedia',
    image: '/images/logo-rs.jpg'
  }
])

// Computed: Filter dokter berdasarkan kategori dan pencarian
const filteredDoctors = computed(() => {
  return doctors.value.filter(doc => {
    const matchCategory = activeCategory.value === 'Semua Poli' || doc.spesialis === activeCategory.value
    const query = searchQuery.value.toLowerCase()
    const matchSearch = doc.name.toLowerCase().includes(query) || 
                       doc.spesialis.toLowerCase().includes(query) ||
                       doc.poliType.toLowerCase().includes(query)
    return matchCategory && matchSearch
  })
})

// Computed: Pagination
const totalPages = computed(() => Math.ceil(filteredDoctors.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredDoctors.value.length))
const paginatedDoctors = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredDoctors.value.slice(start, start + perPage)
})

// Reset page ke 1 saat filter/search berubah
const resetPage = () => { currentPage.value = 1 }

// Status badge styling
const statusClass = (status) => {
  switch (status) {
    case 'Tersedia': return 'bg-action/10 text-action'
    case 'Hampir Penuh': return 'bg-amber-50 text-amber-600'
    case 'Penuh': return 'bg-red-50 text-error'
    case 'Libur': return 'bg-gray-100 text-gray-text'
    default: return 'bg-gray-100 text-gray-text'
  }
}

// Action menu toggle
const toggleMenu = (id) => {
  openMenuId.value = openMenuId.value === id ? null : id
}

// Modal functions
const closeModal = () => {
  showAddModal.value = false
  editingDoc.value = null
  form.value = { name: '', spesialis: '', poliType: '', hari: '', jam: '', kuota: null }
}

const editJadwal = (doc) => {
  editingDoc.value = doc
  form.value = { 
    name: doc.name, 
    spesialis: doc.spesialis, 
    poliType: doc.poliType, 
    hari: doc.hari, 
    jam: doc.jam, 
    kuota: doc.kuota 
  }
  openMenuId.value = null
  showAddModal.value = true
}

// TODO (Backend): Ganti alert ini dengan panggilan API POST/PUT /api/admin/jadwal
const saveJadwal = () => {
  if (editingDoc.value) {
    alert('Jadwal berhasil diperbarui! (TODO: Panggil API PUT)')
  } else {
    alert('Jadwal baru berhasil ditambahkan! (TODO: Panggil API POST)')
  }
  closeModal()
}

// TODO (Backend): Ganti confirm + alert ini dengan panggilan API DELETE /api/admin/jadwal/:id
const deleteJadwal = (id) => {
  if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
    doctors.value = doctors.value.filter(d => d.id !== id)
    openMenuId.value = null
  }
}

// Close menu on Escape key
const handleEscape = (e) => {
  if (e.key === 'Escape') {
    openMenuId.value = null
    if (showAddModal.value) closeModal()
  }
}

onMounted(() => document.addEventListener('keydown', handleEscape))
onUnmounted(() => document.removeEventListener('keydown', handleEscape))
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
