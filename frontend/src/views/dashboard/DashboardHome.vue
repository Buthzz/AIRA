<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <!-- Welcome Header -->
    <div
      class="bg-gradient-to-r from-primary to-action rounded-2xl p-6 text-white shadow-lg relative overflow-hidden"
    >
      <!-- Decorative circles -->
      <div
        class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"
      ></div>
      <div
        class="absolute bottom-0 right-16 -mb-10 w-24 h-24 rounded-full bg-white/10 blur-xl"
      ></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-2xl font-bold mb-1">Halo, Amanda Susanti!</h2>
          <p class="text-white/80 text-sm">
            Semoga hari Anda menyenangkan. Berikut adalah ringkasan kesehatan Anda hari ini.
          </p>
        </div>
        <button
          @click="$router.push('/dashboard/pasien/jadwal')"
          class="bg-white text-primary font-semibold py-2 px-4 rounded-lg text-sm hover:bg-gray-50 transition-colors shadow-sm self-start md:self-auto shrink-0 active:scale-95"
        >
          Ambil Antrean Baru
        </button>
      </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div
        @click="$router.push('/dashboard/pasien/antrean')"
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow cursor-pointer"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-mint text-primary"
        >
          <Users class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Antrean Saat Ini</p>
          <h3 class="text-2xl font-bold text-dark">02</h3>
          <p class="text-xs text-action mt-1 font-medium">Poli Umum</p>
        </div>
      </div>

      <div
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-blue-50 text-blue-600"
        >
          <ClipboardList class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Total Kunjungan</p>
          <h3 class="text-2xl font-bold text-dark">14</h3>
          <p class="text-xs text-gray-500 mt-1">Dalam 6 month terakhir</p>
        </div>
      </div>

      <div
        class="bg-white p-5 rounded-2xl border border-light-border shadow-sm flex items-start gap-4 hover:shadow-md transition-shadow"
      >
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 bg-purple-50 text-purple-600"
        >
          <Pill class="w-6 h-6" />
        </div>
        <div>
          <p class="text-xs text-gray-text font-medium mb-1">Resep Aktif</p>
          <h3 class="text-2xl font-bold text-dark">1</h3>
          <p class="text-xs text-purple-600 mt-1">Belum ditebus</p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Pemeriksaan Terdekat -->
      <div
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col"
      >
        <div class="p-5 border-b border-light-border flex items-center justify-between">
          <h3 class="font-bold text-dark">Pemeriksaan Terdekat</h3>
          <router-link
            to="/dashboard/pasien/jadwal"
            class="text-xs text-action hover:text-primary font-medium"
            >Lihat Semua</router-link
          >
        </div>
        <div class="p-5 flex-1">
          <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 flex gap-4 items-center">
            <div
              class="w-14 h-14 bg-white rounded-lg shadow-sm flex flex-col items-center justify-center shrink-0 border border-gray-100"
            >
              <span class="text-xs font-semibold text-red-500 uppercase">Okt</span>
              <span class="text-xl font-bold text-dark leading-none mt-0.5">24</span>
            </div>
            <div>
              <h4 class="font-bold text-dark text-sm mb-1">Konsultasi Poli Umum</h4>
              <p class="text-xs text-gray-text flex items-center gap-1.5 mb-1">
                <Clock class="w-4 h-4 text-action" />
                09:00 - 10:00 WIB
              </p>
              <p class="text-xs text-gray-text flex items-center gap-1.5">
                <User class="w-4 h-4 text-action" />
                Dr. Andi Pratama
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Riwayat Kunjungan -->
      <div
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden flex flex-col"
      >
        <div class="p-5 border-b border-light-border flex items-center justify-between">
          <h3 class="font-bold text-dark">Riwayat Terakhir</h3>
          <button class="text-xs text-gray-400 hover:text-dark">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
              />
            </svg>
          </button>
        </div>
        <div class="p-0 flex-1">
          <ul class="divide-y divide-light-border">
            <li
              class="p-4 hover:bg-gray-50 flex items-center justify-between transition-colors cursor-pointer"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-blue-50 text-blue-600"
                >
                  <Activity class="w-5 h-5" />
                </div>
                <div>
                  <p class="text-sm font-semibold text-dark">Poli Gigi</p>
                  <p class="text-xs text-gray-text">12 Oktober 2026</p>
                </div>
              </div>
              <span
                class="px-2.5 py-1 bg-green-100 text-green-700 rounded-md text-[10px] font-bold tracking-wide"
                >SELESAI</span
              >
            </li>
            <li
              class="p-4 hover:bg-gray-50 flex items-center justify-between transition-colors cursor-pointer"
            >
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-mint text-primary"
                >
                  <Stethoscope class="w-5 h-5" />
                </div>
                <div>
                  <p class="text-sm font-semibold text-dark">Poli Umum</p>
                  <p class="text-xs text-gray-text">28 September 2026</p>
                </div>
              </div>
              <span
                class="px-2.5 py-1 bg-green-100 text-green-700 rounded-md text-[10px] font-bold tracking-wide"
                >SELESAI</span
              >
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
/*
 * HALAMAN UTAMA DASHBOARD PASIEN
 * Tampilan pertama yang dilihat pasien setelah login.
 * Menampilkan kartu ucapan selamat datang, metrik cepat (jumlah antrean aktif, dll),
 * dan daftar riwayat kunjungan.
 *
 * TODO (Backend):
 * 1. Tarik nama user yang sedang login untuk bagian "Halo, [Nama]!".
 * 2. Fetch data metrik dari API (Antrean Saat Ini, Total Kunjungan, Resep Aktif).
 * 3. Fetch list "Pemeriksaan Terdekat" dan "Riwayat Terakhir" dari database.
 */

import { Users, ClipboardList, Pill, Stethoscope, Activity, Clock, User } from 'lucide-vue-next';
</script>
