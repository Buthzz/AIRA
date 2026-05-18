
<!-- 
  HALAMAN UTAMA DOKTER
  Dashboard spesifik untuk Dokter yang login.
  Memperlihatkan beban kerja hari ini (Total Pasien, Selesai, Sisa Antrean).
  
  TODO (Backend): Saring (filter) metrik berdasarkan ID Dokter yang sedang login (ambil dari JWT/Session).
-->
<template>
  <div class="space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
      <h2 class="text-xl font-bold text-dark mb-2">Selamat Datang, Dokter</h2>
      <p class="text-gray-text text-sm">Ini adalah ringkasan aktivitas praktik dan jadwal Anda hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-bold text-dark mb-1">Total Pasien Hari Ini</h3>
        <p class="text-3xl font-bold text-primary">12</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-bold text-dark mb-1">Selesai Diperiksa</h3>
        <p class="text-3xl font-bold text-action">8</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-bold text-dark mb-1">Sisa Antrean</h3>
        <p class="text-3xl font-bold text-warning">4</p>
      </div>
    </div>
  </div>
</template>
