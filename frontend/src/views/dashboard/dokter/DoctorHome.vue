<!--
  HALAMAN DASHBOARD DOKTER
  Sesuai Figma node 295-2.
  Fitur: Greeting, SOAP form pasien aktif, vital signs, antrean hari ini, jadwal praktik.
  
  TODO (Backend):
  - Fetch data pasien aktif dari API /api/doctor/current-patient
  - Fetch antrean hari ini dari API /api/doctor/queue/today
  - Submit SOAP via POST /api/doctor/soap
-->
<template>
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- LEFT: Main Content -->
    <div class="xl:col-span-2 space-y-6">
      <!-- Greeting + Stats -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-dark">Selamat Pagi, dr. Hendra</h1>
          <p class="text-sm text-gray-text mt-1">Poli Penyakit Dalam • Selasa, 24 Okt 2023</p>
        </div>
        <div class="flex gap-6">
          <div class="text-center">
            <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Antrean</p>
            <p class="text-3xl font-bold text-primary">12</p>
          </div>
          <div class="text-center">
            <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Selesai</p>
            <p class="text-3xl font-bold text-action">8</p>
          </div>
        </div>
      </div>

      <!-- Notification Banner -->
      <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start gap-3">
        <Info class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" />
        <div>
          <p class="text-sm font-semibold text-dark">Pembaruan Sistem Formularium</p>
          <p class="text-sm text-gray-text">Terdapat penambahan daftar obat BPJS terbaru bulan Oktober 2023. Sistem e-Resep telah diperbarui otomatis.</p>
        </div>
      </div>

      <!-- Current Patient -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <!-- Patient Header -->
        <div class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center text-lg font-bold">BW</div>
            <div>
              <h3 class="text-lg font-bold text-dark">Budi Wijaya</h3>
              <p class="text-sm text-gray-text">No. RM: 00-12-34-56 • BPJS</p>
            </div>
          </div>
          <div class="flex gap-2">
            <button class="px-4 py-2 border-2 border-light-border rounded-lg text-sm font-semibold text-dark hover:bg-gray-50 transition-colors">Riwayat</button>
            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">Selesai Periksa</button>
          </div>
        </div>

        <!-- Vital Signs -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Tekanan Darah</p>
            <p class="text-lg font-bold text-dark">120/80 <span class="text-xs font-medium text-gray-text">mmHg</span></p>
          </div>
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Nadi</p>
            <p class="text-lg font-bold text-dark">78 <span class="text-xs font-medium text-gray-text">x/mnt</span></p>
          </div>
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Suhu</p>
            <p class="text-lg font-bold text-dark">36.5 <span class="text-xs font-medium text-gray-text">°C</span></p>
          </div>
          <div class="border border-light-border rounded-xl p-3 text-center">
            <p class="text-xs text-gray-text font-medium">Pernapasan</p>
            <p class="text-lg font-bold text-dark">18 <span class="text-xs font-medium text-gray-text">x/mnt</span></p>
          </div>
        </div>

        <!-- SOAP Form -->
        <div class="space-y-5">
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Subjective (S)</h4>
            <textarea v-model="soap.subjective" rows="3" placeholder="Keluhan pasien..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Objective (O)</h4>
            <textarea v-model="soap.objective" rows="3" placeholder="Hasil pemeriksaan fisik..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Assessment (A)</h4>
            <textarea v-model="soap.assessment" rows="3" placeholder="Diagnosis..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
          <div>
            <h4 class="text-sm font-bold text-dark mb-2">Plan (P)</h4>
            <textarea v-model="soap.plan" rows="3" placeholder="Terapi dan tindakan..." class="w-full px-4 py-3 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none bg-gray-50/50"></textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Sidebar Widgets -->
    <div class="space-y-6">
      <!-- Antrean Hari Ini -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-bold text-dark">Antrean Hari Ini</h3>
          <button class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
            <SlidersHorizontal class="w-4 h-4 text-gray-text" />
          </button>
        </div>
        <div class="space-y-3">
          <div v-for="(q, i) in queueList" :key="q.id" class="p-3 rounded-xl border transition-all" :class="q.status === 'Diperiksa' ? 'border-primary bg-mint/40' : 'border-light-border hover:bg-gray-50'">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-primary w-6">{{ String(i + 1).padStart(2, '0') }}</span>
                <div>
                  <p class="text-sm font-semibold text-dark">{{ q.name }}</p>
                  <p class="text-xs text-gray-text">{{ q.type }} • {{ q.kunjungan }}</p>
                </div>
              </div>
              <span v-if="q.status === 'Diperiksa'" class="px-2.5 py-1 rounded-md text-[10px] font-bold border border-primary text-primary">Diperiksa</span>
              <span v-else-if="q.status === 'Menunggu'" class="px-2.5 py-1 rounded-md text-[10px] font-bold border border-light-border text-gray-text">Menunggu</span>
            </div>
            <!-- Action buttons for waiting patient -->
            <div v-if="q.status === 'Menunggu' && i === 1" class="flex gap-2 mt-3">
              <button class="flex-1 flex items-center justify-center gap-1.5 py-2 bg-gray-100 rounded-lg text-xs font-semibold text-dark hover:bg-gray-200 transition-colors">
                <FileText class="w-3.5 h-3.5" /> Berkas
              </button>
              <button class="flex-1 flex items-center justify-center gap-1.5 py-2 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-primary-dark transition-colors">
                <Megaphone class="w-3.5 h-3.5" /> Panggil
              </button>
            </div>
          </div>
        </div>
        <button class="w-full text-center text-sm font-semibold text-primary hover:text-primary-dark mt-4 transition-colors">
          Lihat Semua (12)
        </button>
      </div>

      <!-- Jadwal Praktek Widget -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
        <div class="flex flex-col items-center text-center">
          <div class="w-16 h-16 rounded-full bg-[#E8F5E9] flex flex-col items-center justify-center mb-3">
            <span class="text-[10px] font-bold text-primary uppercase leading-none">OKT</span>
            <span class="text-xl font-bold text-primary leading-tight">24</span>
          </div>
          <h4 class="text-base font-bold text-dark">Jadwal Praktek</h4>
          <p class="text-sm text-gray-text mt-1">08:00 - 14:00 • Poli Penyakit Dalam</p>
          <div class="flex items-center gap-1.5 mt-2">
            <span class="w-2 h-2 bg-action rounded-full animate-pulse"></span>
            <span class="text-xs font-semibold text-action">Sedang praktek</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Info, SlidersHorizontal, FileText, Megaphone } from 'lucide-vue-next'

const soap = ref({ subjective: '', objective: '', assessment: '', plan: '' })

const queueList = ref([
  { id: 1, name: 'Budi Wijaya', type: 'BPJS', kunjungan: 'Umum', status: 'Diperiksa' },
  { id: 2, name: 'Siti Aminah', type: 'Asuransi', kunjungan: 'DM', status: 'Menunggu' },
  { id: 3, name: 'Agus Pratama', type: 'Umum', kunjungan: 'Kontrol Rutin', status: 'Menunggu' },
  { id: 4, name: 'Dewi Lestari', type: 'BPJS', kunjungan: 'Hipertensi', status: 'Menunggu' }
])
</script>
