<!--
  HALAMAN UTAMA DASHBOARD PERAWAT
  Sesuai Figma node 256-8231.
  Menampilkan: Welcome banner, Stat cards, Antrean Aktif, Jadwal Hari Ini, Quick Actions.
  
  TODO (Backend): 
  - Fetch statistik real-time dari API /api/nurse/stats
  - Fetch antrean aktif dari API /api/nurse/queue/active
  - Fetch jadwal hari ini dari API /api/nurse/schedule/today
-->
<template>
  <div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-primary to-action rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
      <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
      <div class="absolute bottom-0 right-16 -mb-10 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-2xl font-bold mb-1">Selamat Pagi, Ns. Siti Aminah!</h2>
          <p class="text-white/80 text-sm">Shift Pagi — Senin, 12 Oktober 2023 • Poli Umum & IGD</p>
        </div>
        <div class="flex gap-3 self-start md:self-auto">
          <button class="bg-white text-primary font-semibold py-2 px-4 rounded-lg text-sm hover:bg-gray-50 transition-colors shadow-sm active:scale-95 flex items-center gap-2">
            <Megaphone class="w-4 h-4" />
            Panggil Pasien
          </button>
        </div>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-5 h-5 text-primary" />
          </div>
          <span class="text-xs font-bold text-white bg-primary px-2.5 py-0.5 rounded-full">HARI INI</span>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Total Pasien</p>
        <p class="text-3xl font-bold text-dark">42</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
            <Hourglass class="w-5 h-5 text-amber-500" />
          </div>
          <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">AKTIF</span>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Menunggu</p>
        <p class="text-3xl font-bold text-dark">15</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
            <Stethoscope class="w-5 h-5 text-blue-600" />
          </div>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Sedang Diperiksa</p>
        <p class="text-3xl font-bold text-dark">3</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div class="w-11 h-11 rounded-xl bg-action/10 flex items-center justify-center">
            <CircleCheck class="w-5 h-5 text-action" />
          </div>
          <span class="text-xs font-semibold text-action bg-action/10 px-2 py-0.5 rounded-full flex items-center gap-1">
            <TrendingUp class="w-3 h-3" /> +8%
          </span>
        </div>
        <p class="text-xs font-semibold text-gray-text uppercase tracking-wider mb-1">Selesai</p>
        <p class="text-3xl font-bold text-dark">24</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Antrean Aktif -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
        <div class="p-5 border-b border-light-border flex items-center justify-between">
          <div>
            <h3 class="font-bold text-dark">Antrean Aktif</h3>
            <p class="text-xs text-gray-text mt-0.5">Pasien yang sedang menunggu pemeriksaan</p>
          </div>
          <router-link to="/dashboard/perawat/antrean" class="text-xs text-action hover:text-primary font-semibold transition-colors">Lihat Semua →</router-link>
        </div>
        <div class="divide-y divide-light-border">
          <div v-for="patient in activeQueue" :key="patient.id" class="flex items-center gap-4 px-5 py-4 hover:bg-mint/20 transition-colors">
            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0" :class="patient.avatarBg">
              {{ patient.initials }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-dark text-sm truncate">{{ patient.name }}</p>
              <p class="text-xs text-gray-text">{{ patient.poli }} • {{ patient.time }}</p>
            </div>
            <span class="text-lg font-bold text-primary shrink-0">{{ patient.no }}</span>
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0" :class="patient.status === 'Menunggu' ? 'bg-amber-50 text-amber-600' : 'bg-primary/10 text-primary'">
              {{ patient.status }}
            </span>
          </div>
        </div>
      </div>

      <!-- Quick Actions & Info -->
      <div class="space-y-5">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-4">Aksi Cepat</h3>
          <div class="space-y-3">
            <router-link to="/dashboard/perawat/pendaftaran" class="flex items-center gap-3 p-3 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-colors group">
              <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                <UserPlus class="w-5 h-5 text-primary" />
              </div>
              <div>
                <p class="text-sm font-semibold text-dark group-hover:text-primary transition-colors">Pendaftaran Baru</p>
                <p class="text-[11px] text-gray-text">Daftarkan pasien walk-in</p>
              </div>
            </router-link>
            <router-link to="/dashboard/perawat/verifikasi" class="flex items-center gap-3 p-3 rounded-xl bg-action/5 border border-action/10 hover:bg-action/10 transition-colors group">
              <div class="w-10 h-10 rounded-lg bg-action/10 flex items-center justify-center">
                <ClipboardCheck class="w-5 h-5 text-action" />
              </div>
              <div>
                <p class="text-sm font-semibold text-dark group-hover:text-action transition-colors">Verifikasi Pasien</p>
                <p class="text-[11px] text-gray-text">Cek data & kelengkapan</p>
              </div>
            </router-link>
            <router-link to="/dashboard/perawat/antrean" class="flex items-center gap-3 p-3 rounded-xl bg-amber-50/50 border border-amber-100 hover:bg-amber-50 transition-colors group">
              <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
                <ListOrdered class="w-5 h-5 text-amber-600" />
              </div>
              <div>
                <p class="text-sm font-semibold text-dark group-hover:text-amber-600 transition-colors">Kelola Antrean</p>
                <p class="text-[11px] text-gray-text">Panggil & atur urutan</p>
              </div>
            </router-link>
          </div>
        </div>

        <!-- Jadwal Shift -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-3">Jadwal Shift Hari Ini</h3>
          <div class="space-y-3">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-mint/30 border border-primary/10">
              <Clock class="w-5 h-5 text-primary shrink-0" />
              <div>
                <p class="text-sm font-semibold text-dark">Shift Pagi</p>
                <p class="text-xs text-gray-text">07:00 - 14:00 WIB</p>
              </div>
              <span class="ml-auto text-xs font-bold text-white bg-primary px-2 py-0.5 rounded-full">AKTIF</span>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
              <Clock class="w-5 h-5 text-gray-400 shrink-0" />
              <div>
                <p class="text-sm font-medium text-gray-text">Shift Siang</p>
                <p class="text-xs text-gray-400">14:00 - 21:00 WIB</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import {
  UsersRound, Hourglass, Stethoscope, CircleCheck, TrendingUp,
  Megaphone, UserPlus, ClipboardCheck, ListOrdered, Clock
} from 'lucide-vue-next'

const activeQueue = ref([
  { id: 1, no: 'A-04', name: 'Budi Santoso', poli: 'Poli Umum', time: '08:15 WIB', status: 'Sedang Diperiksa', initials: 'BS', avatarBg: 'bg-primary/10 text-primary' },
  { id: 2, no: 'A-05', name: 'Siti Rahayu', poli: 'Poli Umum', time: '08:30 WIB', status: 'Menunggu', initials: 'SR', avatarBg: 'bg-action/10 text-action' },
  { id: 3, no: 'A-06', name: 'Ahmad Fauzi', poli: 'Poli Gigi', time: '08:45 WIB', status: 'Menunggu', initials: 'AF', avatarBg: 'bg-amber-50 text-amber-600' },
  { id: 4, no: 'A-07', name: 'Rina Oktavia', poli: 'Poli Umum', time: '09:00 WIB', status: 'Menunggu', initials: 'RO', avatarBg: 'bg-surface text-primary' },
])
</script>
