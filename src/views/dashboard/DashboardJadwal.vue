<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <!-- Header/Filter -->
    <div class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
      <div class="w-full md:w-auto relative">
        <Search class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" />
        <input v-model="searchQuery" type="text" placeholder="Cari dokter atau poli..." class="w-full md:w-80 pl-10 pr-4 py-2 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
      </div>
      <div class="w-full md:w-auto flex gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-hide">
        <button 
          v-for="cat in categories" 
          :key="cat"
          @click="activeCategory = cat"
          class="px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap transition-all duration-200"
          :class="activeCategory === cat ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-gray-50 text-gray-text hover:bg-gray-100 border border-transparent hover:border-gray-200'"
        >
          {{ cat }}
        </button>
      </div>
    </div>

    <!-- Doctor Grid -->
    <div v-if="filteredDoctors.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      <!-- Doctor Card -->
      <div v-for="doc in filteredDoctors" :key="doc.id" class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow">
        <div class="p-5 border-b border-light-border flex items-center gap-4">
          <img :src="doc.image" :alt="doc.name" class="w-14 h-14 rounded-xl object-cover ring-2 ring-gray-50" />
          <div>
            <h3 class="font-bold text-dark mb-0.5">{{ doc.name }}</h3>
            <span class="inline-block bg-mint text-primary px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wide mb-1">{{ doc.poli.toUpperCase() }}</span>
          </div>
        </div>
        <div class="p-5 flex-1 bg-gray-50/50">
          <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Jadwal Praktik</h4>
          <ul class="space-y-2 mb-5 min-h-[60px]">
            <li v-for="(jadwal, idx) in doc.schedules" :key="idx" class="flex items-center justify-between text-sm">
              <span class="font-medium text-dark">{{ jadwal.day }}</span>
              <span class="text-gray-text">{{ jadwal.hours }}</span>
            </li>
          </ul>
          <button @click="$router.push('/ambil-antrean')" class="w-full bg-white border-2 border-primary text-primary hover:bg-primary hover:text-white font-semibold py-2.5 rounded-lg text-sm transition-all active:scale-95">
            Pilih Jadwal
          </button>
        </div>
      </div>
    </div>
    
    <!-- Empty State -->
    <div v-else class="bg-white rounded-2xl border border-light-border p-12 text-center">
      <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
        <Search class="w-8 h-8 text-gray-400" />
      </div>
      <h3 class="text-lg font-bold text-dark mb-1">Tidak ditemukan</h3>
      <p class="text-sm text-gray-500">Kami tidak dapat menemukan dokter atau poli yang sesuai dengan pencarian Anda.</p>
    </div>

  </div>
</template>

<script setup>
/* 
 * HALAMAN PENCARIAN JADWAL PRAKTIK DOKTER
 * Menampilkan grid dokter dengan fitur filter kategori dan pencarian nama.
 */

import { ref, computed } from 'vue'
import { Search } from 'lucide-vue-next'

// State pencarian teks (search bar)
const searchQuery = ref('')

// State filter kategori (chip/button)
const activeCategory = ref('Semua Poli')
const categories = ['Semua Poli', 'Poli Umum', 'Poli Gigi', 'Poli Anak']

// Data statis list dokter (TODO Backend: Ubah jadi Fetch data dari API /api/doctors)
const doctors = ref([
  {
    id: 1,
    name: 'Dr. Andi Pratama',
    poli: 'Poli Umum',
    image: '/images/logo-rs.jpg',
    schedules: [
      { day: 'Senin, Rabu, Jumat', hours: '09:00 - 13:00' },
      { day: 'Selasa, Kamis', hours: '14:00 - 18:00' }
    ]
  },
  {
    id: 2,
    name: 'Drg. Budi Santoso',
    poli: 'Poli Gigi',
    image: '/images/logo-rs.jpg',
    schedules: [
      { day: 'Senin - Kamis', hours: '08:00 - 12:00' },
      { day: 'Jumat', hours: '13:30 - 16:00' }
    ]
  },
  {
    id: 3,
    name: 'Dr. Citra Kirana, Sp.A',
    poli: 'Poli Anak',
    image: '/images/logo-rs.jpg',
    schedules: [
      { day: 'Senin - Jumat', hours: '10:00 - 15:00' },
      { day: 'Sabtu', hours: '09:00 - 12:00' }
    ]
  }
])

// Computed property ini otomatis ngalkulasi list dokter yang sesuai dengan filter kategori dan search query
const filteredDoctors = computed(() => {
  return doctors.value.filter(doc => {
    // Filter by category
    const matchCategory = activeCategory.value === 'Semua Poli' || doc.poli === activeCategory.value
    
    // Filter by search query
    const query = searchQuery.value.toLowerCase()
    const matchSearch = doc.name.toLowerCase().includes(query) || doc.poli.toLowerCase().includes(query)
    
    return matchCategory && matchSearch
  })
})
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
