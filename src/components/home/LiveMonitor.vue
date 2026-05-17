<!-- Struktur utama UI komponen ini -->
<template>
  <section id="live-monitor" class="py-12 lg:py-16 bg-mint">
    <div class="section-container">
      <div class="max-w-2xl mx-auto">
        <!-- Header badge -->
        <div class="flex items-center justify-center gap-2 mb-6">
          <div class="flex items-center gap-2 bg-white rounded-full px-5 py-2 shadow-sm">
            <span class="text-sm font-medium text-gray-text">Live Monitor Antrean</span>
            <span class="text-xs text-gray-text">Data diperbarui secara real-time.</span>
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-action opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-action"></span>
            </span>
            <span class="text-xs font-semibold text-action">LIVE</span>
          </div>
        </div>

        <!-- Monitor Card -->
        <div class="bg-white rounded-2xl border border-light-border shadow-lg p-5 sm:p-6" data-aos="zoom-in" data-aos-duration="1000">
          <!-- Patient Info -->
          <div class="flex items-center gap-3 mb-6 pb-4 border-b border-light-border">
            <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white text-sm font-bold">
              PA
            </div>
            <div>
              <h3 class="font-semibold text-dark text-base">{{ monitor.patientName }}</h3>
              <p class="text-gray-text text-xs">{{ monitor.date }}</p>
            </div>
          </div>

          <!-- Queue Numbers -->
          <div class="grid grid-cols-2 gap-4 mb-6">
            <!-- Sedang Dilayani -->
            <div class="bg-mint rounded-xl p-4 text-center border border-action/10">
              <span class="text-gray-text text-xs block mb-1">Sedang Dilayani</span>
              <span class="text-primary font-bold text-3xl sm:text-4xl block animate-pulse-soft">{{ monitor.sedangDilayani }}</span>
              <span class="text-action text-xs font-medium mt-1 block">⏳ Penggiliran ke-{{ monitor.posisiAntrean }}</span>
            </div>

            <!-- Nomor Anda -->
            <div class="bg-surface rounded-xl p-4 text-center border border-light-border">
              <span class="text-gray-text text-xs block mb-1">Nomor Anda</span>
              <span class="text-dark font-bold text-3xl sm:text-4xl block">{{ monitor.nomorAnda }}</span>
              <span class="text-gray-text text-xs mt-1 block">Sisa {{ monitor.sisaAntrean }} Antrean</span>
            </div>
          </div>

          <!-- Estimasi -->
          <div class="bg-action/5 border border-action/20 rounded-xl p-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-action/10 rounded-lg flex items-center justify-center text-action shrink-0">
              <Clock class="w-4 h-4" />
            </div>
            <div>
              <span class="text-sm font-medium text-dark">Estimasi Waktu Tunggu: ± {{ monitor.estimasiMenit }} Menit</span>
              <p class="text-xs text-gray-text">Tetaplah siap-siap menuju ruang tunggu poliklinik. Kami akan mengingatkan 10 menit sebelum giliran Anda tiba.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
/*
 * KOMPONEN LIVE MONITOR
 * Seksi untuk mendemonstrasikan gimana antrean pasien dipantau secara langsung (real-time).
 */
import { Clock } from 'lucide-vue-next'
import { HomeController } from '../../controllers/HomeController.js'

// TODO (Backend): Nanti, komponen ini perlu konek ke WebSocket 
// agar nomor antrean "Sedang Dilayani" berkedip dan ganti angka secara otomatis tanpa refresh.
const monitor = HomeController.getLiveMonitor()
</script>
