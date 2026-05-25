<!-- Struktur utama UI komponen ini -->
<template>
  <header class="h-20 bg-white border-b border-light-border flex items-center justify-between px-6 lg:px-8 shrink-0 sticky top-0 z-30">
    <div class="flex items-center gap-4">
      <button class="md:hidden text-gray-text hover:text-dark" @click="$emit('toggle-menu')">
        <Menu class="w-6 h-6" />
      </button>
      <div>
        <h2 class="text-xl font-bold text-dark hidden sm:block">{{ pageTitle }}</h2>
      </div>
    </div>

    <div class="flex items-center gap-4 sm:gap-6">
      <button @click="$emit('show-notifications')" class="relative p-2 text-gray-text hover:text-action transition-colors rounded-full hover:bg-gray-50">
        <Bell class="w-5 h-5" />
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger rounded-full border-2 border-white"></span>
      </button>
      
      <div @click="$router.push('/dashboard/pasien/profil')" class="flex items-center gap-3 pl-4 sm:pl-6 border-l border-light-border cursor-pointer group">
        <div class="w-8 h-8 bg-mint text-primary rounded-full flex items-center justify-center font-bold text-sm">A</div>
        <div class="hidden sm:block text-left">
          <p class="text-sm font-bold text-dark group-hover:text-primary transition-colors leading-none mb-1">Amanda</p>
          <p class="text-xs text-gray-text leading-none font-medium">Pasien</p>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { Menu, Bell } from 'lucide-vue-next'
import { useRouter } from 'vue-router'

// Router dipakai buat navigasi (misal pas klik profile mau dipindahin halamannya)
const router = useRouter()

// Props `pageTitle` ini dikirim dari layout induk supaya judul di header bisa dinamis
defineProps({
  pageTitle: {
    type: String,
    required: true
  }
})

// Emit event ke parent layout pas tombol menu hamburger (mobile) diklik
defineEmits(['toggle-menu', 'show-notifications'])
</script>
