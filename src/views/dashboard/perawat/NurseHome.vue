<!-- 
  HALAMAN UTAMA PERAWAT
  Dashboard untuk Perawat jaga (station).
  Fokus utamanya adalah memonitor antrean poli yang sedang berlangsung saat ini.
  
  TODO (Backend): Gunakan WebSockets atau polling untuk memperbarui nomor "Antrean Saat Ini" secara real-time.
-->
<template>
  <div class="space-y-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
      <h2 class="text-xl font-bold text-dark mb-2">Selamat Datang, Perawat</h2>
      <p class="text-gray-text text-sm">Kelola antrean pasien dan input pemeriksaan awal (TTV) di sini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border border-l-4 border-l-action">
        <h3 class="font-bold text-dark mb-1">Antrean Saat Ini</h3>
        <p class="text-2xl font-bold text-primary">A-04</p>
        <p class="text-sm text-gray-text mt-2">Poli Umum</p>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-light-border">
        <h3 class="font-bold text-dark mb-1">Total Menunggu</h3>
        <p class="text-3xl font-bold text-warning">15 Pasien</p>
      </div>
    </div>
  </div>
</template>
