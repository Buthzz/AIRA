<!--
  HALAMAN DATABASE PASIEN - DOKTER
  Sesuai Figma node 295-630.
  Stat cards + tabel pasien dengan avatar, NIK, diagnosa terakhir.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Database Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Kelola dan cari rekam medis pasien yang pernah Anda tangani.</p>
      </div>
      <div class="flex gap-3">
        <div class="relative">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input v-model="searchQuery" type="text" placeholder="Cari nama pasien atau NIK..." class="pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50 w-72" />
        </div>
        <button class="flex items-center gap-2 bg-primary text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">
          <SlidersHorizontal class="w-4 h-4" /> Filter
        </button>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><UsersRound class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Total Pasien</p>
          <p class="text-3xl font-bold text-dark">1,248</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#E8F5E9] flex items-center justify-center"><UserPlus class="w-6 h-6 text-action" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Pasien Baru (Bulan Ini)</p>
          <p class="text-3xl font-bold text-dark">42</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><CalendarCheck class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Kunjungan Hari Ini</p>
          <p class="text-3xl font-bold text-dark">18</p>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">NIK / ID</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama Pasien</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Kunjungan Terakhir</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Diagnosa Terakhir</th>
              <th class="text-right px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="p in patients" :key="p.id" class="hover:bg-mint/30 transition-colors">
              <td class="px-5 py-4 font-medium text-dark font-mono text-xs">{{ p.nik }}</td>
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-white" :class="p.avatarColor">{{ p.initials }}</div>
                  <div>
                    <p class="font-semibold text-dark">{{ p.name }}</p>
                    <p class="text-xs text-gray-text">{{ p.gender }}, {{ p.age }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4">
                <p class="text-sm text-dark font-medium">{{ p.lastVisit }}</p>
                <p class="text-xs text-gray-text">{{ p.visitDoctor }}</p>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="p.diagnosisColor">{{ p.diagnosis }}</span>
              </td>
              <td class="px-5 py-4 text-right">
                <button class="text-sm font-semibold text-primary hover:text-primary-dark transition-colors flex items-center gap-1 ml-auto">
                  Lihat Rekam Medis <ArrowRight class="w-3.5 h-3.5" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-5 py-4 border-t border-light-border flex items-center justify-between">
        <p class="text-sm text-gray-text">Menampilkan 1-3 dari 1,248 pasien</p>
        <div class="flex gap-1.5">
          <button class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50"><ChevronLeft class="w-4 h-4" /></button>
          <button class="w-9 h-9 rounded-lg bg-primary text-white text-sm font-semibold shadow-md shadow-primary/20">1</button>
          <button class="w-9 h-9 rounded-lg border border-light-border text-gray-text text-sm font-semibold hover:bg-gray-100">2</button>
          <button class="w-9 h-9 rounded-lg border border-light-border text-gray-text text-sm font-semibold hover:bg-gray-100">3</button>
          <span class="w-9 h-9 flex items-center justify-center text-gray-text">...</span>
          <button class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50"><ChevronRight class="w-4 h-4" /></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Search, SlidersHorizontal, UsersRound, UserPlus, CalendarCheck, ArrowRight, ChevronLeft, ChevronRight } from 'lucide-vue-next'

const searchQuery = ref('')

const patients = [
  { id: 1, nik: '3271012345678901', name: 'Budi Santoso Wijaya', initials: 'BW', avatarColor: 'bg-primary', gender: 'Laki-laki', age: '45 Tahun', lastVisit: '12 Okt 2023', visitDoctor: 'Dr. Andi (Poli Umum)', diagnosis: 'Hipertensi Esensial', diagnosisColor: 'bg-gray-100 text-gray-text' },
  { id: 2, nik: '3174098765432109', name: 'Siti Aminah', initials: 'SA', avatarColor: 'bg-action', gender: 'Perempuan', age: '62 Tahun', lastVisit: '05 Sep 2023', visitDoctor: 'Dr. Sarah (Poli Jantung)', diagnosis: 'Penyakit Jantung Koroner', diagnosisColor: 'bg-red-50 text-error' },
  { id: 3, nik: '3321556677889900', name: 'Anisa Nabila', initials: 'AN', avatarColor: 'bg-primary', gender: 'Perempuan', age: '28 Tahun', lastVisit: '28 Agu 2023', visitDoctor: 'Dr. Budi (Poli Kandungan)', diagnosis: 'Pemeriksaan Kehamilan Rutin', diagnosisColor: 'bg-primary/10 text-primary' }
]
</script>
