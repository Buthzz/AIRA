<!-- Struktur utama UI komponen ini -->
<template>
  <section id="jadwal-poli" class="py-12 lg:py-16 bg-white">
    <div class="section-container">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10" data-aos="fade-up">
        <div>
          <h2 class="text-2xl sm:text-3xl font-bold text-dark mb-1">Jadwal Poli Hari Ini</h2>
          <p class="text-gray-text text-sm">Ketersediaan kuota antrean untuk pelayanan poliklinik hari ini.</p>
        </div>
        <a href="#" class="text-action hover:text-primary font-semibold text-sm mt-3 sm:mt-0 transition-colors duration-200 group flex items-center gap-1">
          Lihat Semua Jadwal
          <ChevronRight class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-200" />
        </a>
      </div>

      <!-- Poli Cards Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="(poli, index) in poliList"
          :key="poli.id"
          class="bg-white rounded-xl border border-light-border p-4 hover:shadow-md hover:border-action/20 transition-all duration-300 group"
          data-aos="fade-up"
          :data-aos-delay="100 * index"
        >
          <!-- Header Row -->
          <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-mint rounded-lg flex items-center justify-center text-primary group-hover:scale-105 transition-transform duration-300">
                <SvgIcon :name="poli.icon" size="sm" />
              </div>
              <div>
                <h3 class="font-semibold text-dark text-base">{{ poli.name }}</h3>
                <p class="text-gray-text text-xs">{{ poli.doctor }}</p>
              </div>
            </div>
            <StatusChip :status="poli.status" :label="poli.status" />
          </div>

          <!-- Patient Count -->
          <div class="flex items-center justify-between text-sm mb-4">
            <span class="text-gray-text">Sisa Kuota</span>
            <span class="font-medium" :class="poli.isAvailable ? 'text-primary' : 'text-error'">
              {{ poli.patientCount }} Pasien
            </span>
          </div>

          <!-- Progress bar -->
          <div class="w-full bg-surface rounded-full h-1.5 mb-4">
            <div
              class="h-1.5 rounded-full transition-all duration-500"
              :class="poli.isAvailable ? 'bg-action' : 'bg-error'"
              :style="{ width: Math.min((poli.patientCount / poli.maxPatient) * 100, 100) + '%' }"
            ></div>
          </div>

          <!-- Action -->
          <button
            :disabled="!poli.isAvailable"
            class="w-full py-2.5 rounded-xl text-sm font-semibold transition-all duration-300"
            :class="poli.isAvailable
              ? 'bg-action hover:bg-action-hover text-white hover:shadow-md active:scale-[0.98]'
              : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
          >
            {{ poli.isAvailable ? 'Ambil Antrean' : 'Poli Jadwal Lain' }}
          </button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN JADWAL POLI
 * Menampilkan kartu-kartu poli yang buka hari ini beserta sisa kuota antreannya.
 */
import StatusChip from '../shared/StatusChip.vue'
import SvgIcon from '../shared/SvgIcon.vue'
import { ChevronRight } from 'lucide-vue-next'
import { HomeController } from '../../controllers/HomeController.js'

// TODO (Backend): Data jadwal poli dan sisa kuota ini harusnya realtime.
// Nanti ganti fungsi mock ini dengan pemanggilan API (misal GET /api/poli/today).
const poliList = HomeController.getPoliSchedules()
</script>
