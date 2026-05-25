<!--
  HALAMAN LAPORAN & STATISTIK - DOKTER
  Sesuai Figma node 295-1032.
  Stat cards, tren kunjungan chart, distribusi jenis pasien, kepuasan pasien.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Laporan & Statistik</h1>
        <p class="text-sm text-gray-text mt-1">Ringkasan performa pelayanan bulan ini.</p>
      </div>
      <div class="flex gap-2">
        <button class="p-2.5 border border-light-border rounded-xl hover:bg-gray-50 transition-colors"><Download class="w-4 h-4 text-gray-text" /></button>
        <button class="p-2.5 border border-light-border rounded-xl hover:bg-gray-50 transition-colors"><SlidersHorizontal class="w-4 h-4 text-gray-text" /></button>
      </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Pasien Selesai (Hari Ini)</p>
          <CircleCheck class="w-5 h-5 text-action" />
        </div>
        <p class="text-3xl font-bold text-dark">42</p>
        <p class="text-xs text-action font-semibold mt-1 flex items-center gap-1"><TrendingUp class="w-3 h-3" /> +12% dari kemarin</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Total Pasien (Bulan Ini)</p>
          <UsersRound class="w-5 h-5 text-primary" />
        </div>
        <p class="text-3xl font-bold text-dark">856</p>
        <p class="text-xs text-action font-semibold mt-1 flex items-center gap-1"><TrendingUp class="w-3 h-3" /> +5% bulan lalu</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-gray-text">Rata-rata Waktu Layanan</p>
          <Clock class="w-5 h-5 text-amber-500" />
        </div>
        <p class="text-3xl font-bold text-dark">14 <span class="text-base font-medium text-gray-text">mnt</span></p>
        <p class="text-xs text-gray-text font-medium mt-1">Sesuai target standar</p>
      </div>
      <!-- Kepuasan Pasien - Highlighted -->
      <div class="bg-primary rounded-2xl p-5 shadow-md shadow-primary/20 text-white">
        <div class="flex items-center justify-between mb-2">
          <p class="text-sm font-medium text-white/80">Kepuasan Pasien</p>
          <Star class="w-5 h-5 text-white" />
        </div>
        <p class="text-3xl font-bold">4.8 <span class="text-base font-medium text-white/70">/ 5.0</span></p>
        <p class="text-xs text-white/70 font-medium mt-1">Dari 320 ulasan</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Tren Kunjungan Chart -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
          <h3 class="text-lg font-bold text-dark">Tren Kunjungan Bulanan</h3>
          <select class="px-3 py-1.5 text-sm border border-light-border rounded-lg bg-white text-dark font-medium">
            <option>Tahun 2024</option>
            <option>Tahun 2023</option>
          </select>
        </div>
        <!-- Simple Bar Chart -->
        <div class="h-48 flex items-end justify-between gap-2 px-2">
          <div v-for="(bar, i) in chartData" :key="i" class="flex-1 flex flex-col items-center gap-1.5">
            <div class="relative w-full group">
              <div class="absolute -top-7 left-1/2 -translate-x-1/2 bg-dark text-white text-xs font-bold px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">{{ bar.value }}</div>
              <div class="w-full rounded-t-md transition-all hover:opacity-80 cursor-pointer bg-primary/80 hover:bg-primary" :style="{ height: Math.max(8, bar.value / 120 * 160) + 'px' }"></div>
            </div>
            <span class="text-[9px] text-gray-text font-medium">{{ bar.label }}</span>
          </div>
        </div>
      </div>

      <!-- Distribusi Jenis Pasien -->
      <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
        <h3 class="text-lg font-bold text-dark mb-5">Distribusi Jenis Pasien</h3>
        <!-- Simple Donut Placeholder -->
        <div class="flex flex-col items-center mb-6">
          <div class="w-36 h-36 rounded-full border-[16px] border-primary relative mb-3" style="border-right-color: #E8F5E9; border-bottom-color: #E8F5E9;">
            <div class="absolute inset-0 flex items-center justify-center flex-col">
              <p class="text-2xl font-bold text-dark">856</p>
              <p class="text-xs text-gray-text">Total</p>
            </div>
          </div>
        </div>
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-primary"></span><span class="text-sm text-dark font-medium">BPJS Kesehatan</span></div>
            <span class="text-sm font-bold text-dark">65%</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#E8F5E9]"></span><span class="text-sm text-dark font-medium">Umum / Asuransi Lain</span></div>
            <span class="text-sm font-bold text-dark">35%</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Download, SlidersHorizontal, CircleCheck, TrendingUp, UsersRound, Clock, Star } from 'lucide-vue-next'

const chartData = [
  { label: 'Jan', value: 65 }, { label: 'Feb', value: 72 }, { label: 'Mar', value: 80 },
  { label: 'Apr', value: 75 }, { label: 'Mei', value: 88 }, { label: 'Jun', value: 95 },
  { label: 'Jul', value: 82 }, { label: 'Agu', value: 90 }, { label: 'Sep', value: 98 },
  { label: 'Okt', value: 105 }, { label: 'Nov', value: 110 }, { label: 'Des', value: 0 }
]
</script>
