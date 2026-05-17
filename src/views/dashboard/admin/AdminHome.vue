<!-- 
  HALAMAN UTAMA ADMIN
  Dashboard spesifik untuk Super Admin.
  Digunakan untuk melihat ringkasan seluruh fasilitas RS (Total Dokter, Pasien, dll).
  
  TODO (Backend): Angka-angka di bawah (24 Dokter, 1240 Pasien) saat ini masih hardcode. 
  Tolong buatkan endpoint API untuk mengambil metrik statistik ini secara real-time dari database.
-->
<template>
  <div class="space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border border-l-4 border-l-danger">
      <h2 class="text-xl font-bold text-dark mb-2">Sistem Administrator</h2>
      <p class="text-gray-text text-sm">Pusat kendali aplikasi AIRA. Pantau performa dan kelola data master.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-semibold text-gray-text text-sm mb-2">Total Dokter</h3>
        <p class="text-2xl font-bold text-dark">24</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-semibold text-gray-text text-sm mb-2">Total Perawat</h3>
        <p class="text-2xl font-bold text-dark">48</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-semibold text-gray-text text-sm mb-2">Total Pasien</h3>
        <p class="text-2xl font-bold text-dark">1,240</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-semibold text-gray-text text-sm mb-2">Antrean Aktif</h3>
        <p class="text-2xl font-bold text-action">86</p>
      </div>
    </div>
  </div>
</template>
