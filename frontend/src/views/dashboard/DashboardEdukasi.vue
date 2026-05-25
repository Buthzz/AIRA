<!-- Struktur utama UI komponen ini -->
<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-light-border p-6 md:p-8">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 class="text-xl font-bold text-dark mb-1">Pusat Edukasi Kesehatan</h2>
          <p class="text-sm text-gray-text">Baca artikel dan tips kesehatan terbaru dari pakar medis RS Umum Rahman Rahim.</p>
        </div>
        <div class="relative max-w-sm w-full md:w-auto">
          <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" placeholder="Cari artikel kesehatan..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-light-border rounded-xl text-sm focus:outline-none focus:border-action focus:ring-1 focus:ring-action transition-all">
        </div>
      </div>

      <!-- Categories -->
      <div class="flex flex-wrap gap-2 mt-6">
        <button v-for="cat in categories" :key="cat" 
          @click="activeCategory = cat"
          class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors"
          :class="activeCategory === cat ? 'bg-action text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
        >
          {{ cat }}
        </button>
      </div>
    </div>

    <!-- Article Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <article v-for="article in filteredArticles" :key="article.id" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-light-border hover:shadow-md transition-shadow group flex flex-col">
        <div class="relative h-48 overflow-hidden bg-gray-100">
          <img :src="article.image" :alt="article.title" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.src='/images/Gedung RS Rahman Rahim.webp'" />
          <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold text-action uppercase tracking-wide">
            {{ article.category }}
          </div>
        </div>
        <div class="p-5 flex flex-col flex-1">
          <div class="text-[11px] text-gray-400 mb-2 font-medium flex items-center gap-2">
            <span>{{ article.date }}</span>
            <span>&bull;</span>
            <span>{{ article.readTime }} baca</span>
          </div>
          <h3 class="font-bold text-dark text-base mb-2 group-hover:text-action transition-colors line-clamp-2">
            {{ article.title }}
          </h3>
          <p class="text-gray-text text-sm mb-4 line-clamp-3 flex-1">
            {{ article.excerpt }}
          </p>
          <router-link :to="'/dashboard/pasien/edukasi/' + article.id" class="text-action text-sm font-semibold inline-flex items-center gap-1 hover:gap-2 transition-all mt-auto w-fit">
            Baca Selengkapnya
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </router-link>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
/* 
 * HALAMAN PUSAT EDUKASI (List)
 * Nampilin grid artikel kesehatan dengan fitur filter berdasarkan kategori.
 * TODO (Backend): Ganti list 'articles' statis ini dengan hasil fetch dari API (/api/articles).
 */

import { ref, computed } from 'vue'

const categories = ['Semua', 'Jantung', 'Gizi & Diet', 'Kesehatan Mental', 'Lansia', 'Info BPJS']
// State untuk menyimpan kategori filter yang lagi aktif ditekan
const activeCategory = ref('Semua')

const articles = [
  {
    id: 1,
    title: 'Tips Menjaga Kesehatan Jantung di Usia Muda',
    excerpt: 'Penyakit jantung tak lagi hanya menyerang orang tua. Ketahui cara mencegahnya sejak dini dengan pola makan dan olahraga yang tepat.',
    category: 'Jantung',
    image: '/images/icons/dashboard-user-pusat-edukasi/Tips%20Menjaga%20Jantung.webp',
    date: '12 Okt 2023',
    readTime: '4 min'
  },
  {
    id: 2,
    title: 'Panduan Diet Sehat untuk Penderita Diabetes',
    excerpt: 'Mengatur pola makan adalah kunci utama mengendalikan gula darah. Berikut adalah panduan gizi dan daftar makanan yang dianjurkan.',
    category: 'Gizi & Diet',
    image: '/images/icons/dashboard-user-pusat-edukasi/Diet%20Sehat.webp',
    date: '08 Okt 2023',
    readTime: '5 min'
  },
  {
    id: 3,
    title: 'Pentingnya Menjaga Kesehatan Mental di Tempat Kerja',
    excerpt: 'Stres kerja bisa memicu berbagai masalah kesehatan fisik. Pelajari teknik manajemen stres yang efektif untuk keseimbangan hidup.',
    category: 'Kesehatan Mental',
    image: '/images/icons/dashboard-user-pusat-edukasi/Mental%20Health.webp',
    date: '25 Sep 2023',
    readTime: '6 min'
  },
  {
    id: 4,
    title: 'Senam Lansia: Manfaat dan Gerakan Sederhana',
    excerpt: 'Tetap aktif di usia senja sangat penting untuk menjaga kepadatan tulang dan fungsi sendi. Ikuti panduan gerakan aman berikut ini.',
    category: 'Lansia',
    image: '/images/icons/dashboard-user-pusat-edukasi/Senam%20Lansia.webp',
    date: '18 Sep 2023',
    readTime: '3 min'
  },
  {
    id: 5,
    title: 'Mengenal Alur Rujukan BPJS Kesehatan',
    excerpt: 'Sering bingung dengan prosedur BPJS? Artikel ini membahas tuntas langkah-langkah mulai dari faskes tingkat pertama hingga spesialis.',
    category: 'Info BPJS',
    image: '/images/icons/dashboard-user-pusat-edukasi/Mengenal%20BPJS.webp',
    date: '10 Sep 2023',
    readTime: '5 min'
  }
]

// Computed property untuk otomatis nge-filter list artikel sesuai kategori yang diklik
const filteredArticles = computed(() => {
  if (activeCategory.value === 'Semua') return articles
  return articles.filter(a => a.category === activeCategory.value)
})
</script>
