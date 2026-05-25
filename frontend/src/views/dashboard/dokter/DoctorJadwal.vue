<!--
  HALAMAN JADWAL PRAKTIK DOKTER
  Sesuai Figma node 295-1241.
  Tampilan jadwal mingguan dengan slot PAGI/SORE, stat cards.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <h1 class="text-2xl font-bold text-dark">Jadwal Praktik Dokter</h1>
    </div>

    <!-- Doctor Info Bar -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full border-2 border-primary p-0.5 overflow-hidden">
          <img src="/images/logo-rs.jpg" alt="Dr" class="w-full h-full rounded-full object-cover" />
        </div>
        <div>
          <h3 class="text-lg font-bold text-dark">dr. Hendra, Sp.PD</h3>
          <p class="text-sm text-gray-text flex items-center gap-1"><Stethoscope class="w-3.5 h-3.5" /> Poli Penyakit Dalam</p>
        </div>
      </div>
      <div class="flex gap-3">
        <button class="px-5 py-2.5 border-2 border-light-border rounded-xl text-sm font-semibold text-dark hover:bg-gray-50 transition-colors">Ajukan Cuti</button>
        <button class="px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20">Ubah Jadwal</button>
      </div>
    </div>

    <!-- Week Navigation -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-dark">Oktober 2023</h2>
      <div class="flex items-center gap-3">
        <button class="p-2 rounded-lg border border-light-border hover:bg-gray-50 transition-colors"><ChevronLeft class="w-4 h-4 text-gray-text" /></button>
        <span class="text-sm font-semibold text-dark px-3">Minggu Ini</span>
        <button class="p-2 rounded-lg border border-light-border hover:bg-gray-50 transition-colors"><ChevronRight class="w-4 h-4 text-gray-text" /></button>
      </div>
    </div>

    <!-- Weekly Calendar -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <div class="grid grid-cols-7 divide-x divide-light-border">
        <div v-for="day in weekDays" :key="day.date" class="min-h-[240px]">
          <!-- Day Header -->
          <div class="text-center py-3 border-b border-light-border" :class="day.isToday ? 'bg-mint/40' : ''">
            <p class="text-xs font-bold uppercase" :class="day.isToday ? 'text-primary' : 'text-gray-text'">{{ day.dayName }}</p>
            <p class="text-2xl font-bold" :class="day.isToday ? 'text-primary' : 'text-dark'">{{ day.date }}</p>
            <span v-if="day.isToday" class="text-[10px] font-bold text-white bg-primary px-2 py-0.5 rounded-full">HARI INI</span>
          </div>
          <!-- Slots -->
          <div class="p-2 space-y-2">
            <div v-for="slot in day.slots" :key="slot.time" class="rounded-lg p-2.5 text-xs" :class="slotClass(slot.shift)">
              <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold mb-1" :class="shiftBadge(slot.shift)">{{ slot.shift }}</span>
              <p class="font-bold text-dark">{{ slot.time }}</p>
              <p class="text-gray-text">{{ slot.poli }}</p>
            </div>
            <div v-if="day.cuti" class="rounded-lg p-2.5 text-xs bg-red-50 border border-red-200">
              <div class="flex items-center gap-1 text-error font-bold">
                <CalendarOff class="w-3.5 h-3.5" /> {{ day.cuti }}
              </div>
            </div>
            <p v-if="day.libur" class="text-xs text-gray-text text-center py-4 font-medium">{{ day.libur }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center"><UsersRound class="w-6 h-6 text-primary" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Total Pasien Minggu Ini</p>
          <p class="text-3xl font-bold text-dark">42</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-action/10 flex items-center justify-center"><Clock class="w-6 h-6 text-action" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Jam Praktik Tersisa</p>
          <p class="text-3xl font-bold text-dark">14<span class="text-base font-medium text-gray-text">j</span></p>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center"><AlertTriangle class="w-6 h-6 text-amber-500" /></div>
        <div>
          <p class="text-sm text-gray-text font-medium">Permintaan Reschedule</p>
          <p class="text-3xl font-bold text-dark">2</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Stethoscope, ChevronLeft, ChevronRight, CalendarOff, UsersRound, Clock, AlertTriangle } from 'lucide-vue-next'

const weekDays = [
  { dayName: 'SEN', date: 16, isToday: false, slots: [{ shift: 'PAGI', time: '08:00 - 12:00', poli: 'Poli Penyakit Dalam' }] },
  { dayName: 'SEL', date: 17, isToday: false, slots: [{ shift: 'SORE', time: '15:00 - 19:00', poli: 'Poli Penyakit Dalam' }] },
  { dayName: 'RAB', date: 18, isToday: false, slots: [{ shift: 'PAGI', time: '08:00 - 12:00', poli: 'Poli Penyakit Dalam' }, { shift: 'SORE', time: '14:00 - 17:00', poli: 'Konsultasi Khusus' }] },
  { dayName: 'KAM', date: 19, isToday: true, slots: [{ shift: 'PAGI', time: '08:00 - 12:00', poli: 'Poli Penyakit Dalam' }] },
  { dayName: 'JUM', date: 20, isToday: false, slots: [{ shift: 'PAGI', time: '08:00 - 11:30', poli: 'Poli Penyakit Dalam' }] },
  { dayName: 'SAB', date: 21, isToday: false, slots: [], cuti: 'Cuti Tahunan' },
  { dayName: 'MIN', date: 22, isToday: false, slots: [], libur: 'Libur' }
]

const slotClass = (shift) => shift === 'PAGI' ? 'bg-mint/40 border border-primary/20' : 'bg-amber-50/60 border border-amber-200/40'
const shiftBadge = (shift) => shift === 'PAGI' ? 'bg-primary/10 text-primary' : 'bg-amber-100 text-amber-700'
</script>
