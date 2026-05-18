<!-- Struktur utama UI komponen ini -->
<template>
  <div class="min-h-screen bg-[#F8FAFC] font-manrope flex flex-col md:flex-row">
    <!-- Overlay for mobile sidebar -->
    <div v-if="isMobileMenuOpen" class="fixed inset-0 bg-dark/20 z-40 md:hidden" @click="isMobileMenuOpen = false"></div>

    <!-- Sidebar -->
    <DoctorSidebar :is-open="isMobileMenuOpen" @close="isMobileMenuOpen = false" />

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <DoctorHeader :page-title="pageTitle" @toggle-menu="isMobileMenuOpen = !isMobileMenuOpen" />

      <!-- Scrollable Main View -->
      <main class="flex-1 overflow-y-auto bg-[#F8FAFC] p-6 lg:p-8 pt-8 lg:pt-10">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import DoctorSidebar from '../dashboard/sidebar/DoctorSidebar.vue'
import DoctorHeader from '../dashboard/header/DoctorHeader.vue'

// Inisialisasi route buat ngambil parameter dari URL
const route = useRoute()
// Bikin state reaktif 'isMobileMenuOpen' buat nyimpen data / status UI
const isMobileMenuOpen = ref(false)

// Bikin computed property 'pageTitle' yang otomatis ngalkulasi ulang kalau state berubah

const pageTitle = computed(() => {
  const name = route.name
  if (name === 'DoctorHome') return 'Ringkasan Dokter'
  if (name === 'DoctorJadwal') return 'Jadwal Praktik'
  if (name === 'DoctorPasien') return 'Daftar Pasien'
  if (name === 'DoctorRekamMedis') return 'Rekam Medis'
  return 'Doctor Panel'
})
</script>
