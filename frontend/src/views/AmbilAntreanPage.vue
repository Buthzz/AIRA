<!-- Struktur utama UI komponen ini -->
<template>
  <div class="flex flex-col min-h-screen bg-background">
    <Navbar />
    
    <main class="pt-[88px] pb-12 flex-1 section-container max-w-3xl w-full mx-auto">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-dark mb-2">Ambil Antrean</h1>
        <p class="text-gray-text text-sm md:text-base">Ikuti langkah mudah berikut untuk mendaftar antrean poliklinik.</p>
      </div>

      <!-- Stepper (Hide on Success Step) -->
      <div class="mb-10 px-4" v-if="step < 5">
        <div class="flex justify-between items-center relative">
          <!-- Line Background -->
          <div class="absolute left-0 top-5 w-full h-1 bg-gray-100 rounded-full z-0"></div>
          <!-- Line Progress -->
          <div class="absolute left-0 top-5 h-1 bg-primary rounded-full z-0 transition-all duration-500" :style="{ width: ((step - 1) / 3) * 100 + '%' }"></div>
          
          <!-- Step Circles -->
          <div v-for="s in 4" :key="s" class="relative z-10 flex flex-col items-center">
            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 ring-4 ring-background"
                 :class="step >= s ? 'bg-primary text-white shadow-md' : 'bg-white text-gray-400 border-2 border-gray-200'">
              <component :is="stepIcons[s-1]" class="w-4 h-4" v-if="step >= s" />
              <span v-else>{{ s }}</span>
            </div>
            <span class="text-xs font-semibold mt-2 text-center w-20 hidden md:block" :class="step >= s ? 'text-primary' : 'text-gray-400'">
              {{ stepTitles[s-1] }}
            </span>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-2xl shadow-sm border border-light-border p-6 md:p-8 relative overflow-hidden">
        
        <!-- STEP 1: PILIH PASIEN -->
        <transition name="fade" mode="out-in">
          <div v-if="step === 1" key="step1">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <User class="w-5 h-5 text-primary" />
              Siapa yang akan berobat?
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
              <!-- Card Diri Sendiri -->
              <div 
                @click="selectPatient('self')"
                class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200 hover:border-primary/50 relative"
                :class="booking.patientType === 'self' ? 'border-primary bg-mint/30' : 'border-gray-200'"
              >
                <div class="absolute top-4 right-4 text-primary" v-if="booking.patientType === 'self'">
                  <CheckCircle2 class="w-5 h-5" />
                </div>
                <div class="w-10 h-10 bg-action/10 text-action rounded-full flex items-center justify-center mb-3">
                  <User class="w-5 h-5" />
                </div>
                <h3 class="font-bold text-dark">Diri Sendiri</h3>
                <p class="text-sm text-gray-text mb-2">Gunakan data profil Anda.</p>
                <div class="bg-white rounded border border-gray-100 p-2 mt-2">
                  <p class="text-xs font-semibold text-dark">Zakaria Muhammad</p>
                  <p class="text-[10px] text-gray-500">RM: 12-34-56-78</p>
                </div>
              </div>

              <!-- Card Orang Lain / Keluarga -->
              <div 
                @click="selectPatient('family')"
                class="border-2 rounded-xl p-4 cursor-pointer transition-all duration-200 hover:border-primary/50 relative"
                :class="booking.patientType === 'family' ? 'border-primary bg-mint/30' : 'border-gray-200'"
              >
                <div class="absolute top-4 right-4 text-primary" v-if="booking.patientType === 'family'">
                  <CheckCircle2 class="w-5 h-5" />
                </div>
                <div class="w-10 h-10 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center mb-3">
                  <Users class="w-5 h-5" />
                </div>
                <h3 class="font-bold text-dark">Anggota Keluarga</h3>
                <p class="text-sm text-gray-text mb-2">Daftarkan orang tua/anak.</p>
                
                <div v-if="booking.patientType === 'family'" class="mt-2 space-y-2">
                  <input type="text" placeholder="Nama Lengkap Pasien" v-model="booking.familyName" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" @click.stop />
                  <input type="text" placeholder="NIK (16 Digit)" v-model="booking.familyNik" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" @click.stop />
                </div>
              </div>
            </div>

            <div class="flex justify-end mt-8">
              <button @click="nextStep" :disabled="!isStep1Valid" class="bg-primary hover:bg-primary-hover text-white px-6 py-2.5 rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                Selanjutnya <ChevronRight class="w-4 h-4" />
              </button>
            </div>
          </div>
        
          <!-- STEP 2: PILIH POLIKLINIK & DOKTER -->
          <div v-else-if="step === 2" key="step2">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <Stethoscope class="w-5 h-5 text-primary" />
              Pilih Poliklinik & Dokter
            </h2>

            <div class="mb-5">
              <label class="block text-sm font-semibold text-dark mb-2">Poliklinik Tujuan</label>
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <button 
                  v-for="poli in poliklinikList" 
                  :key="poli.id"
                  @click="booking.poli = poli.name; booking.doctor = ''"
                  class="p-3 border rounded-xl text-left transition-all hover:border-primary/50 flex flex-col items-center justify-center text-center gap-2"
                  :class="booking.poli === poli.name ? 'border-primary bg-primary/5 text-primary ring-1 ring-primary' : 'border-gray-200 text-gray-600'"
                >
                  <component :is="poli.icon" class="w-6 h-6" />
                  <span class="text-xs font-semibold">{{ poli.name }}</span>
                </button>
              </div>
            </div>

            <div v-if="booking.poli" class="animate-in fade-in slide-in-from-top-4 duration-300">
              <label class="block text-sm font-semibold text-dark mb-2">Dokter Spesialis</label>
              <div class="space-y-3">
                <div 
                  v-for="doc in availableDoctors" 
                  :key="doc.id"
                  @click="booking.doctor = doc"
                  class="flex items-center p-3 border rounded-xl cursor-pointer transition-all hover:border-primary/50"
                  :class="booking.doctor?.id === doc.id ? 'border-primary bg-mint/20 ring-1 ring-primary' : 'border-gray-200'"
                >
                  <img :src="doc.image" class="w-12 h-12 rounded-full object-cover mr-4" />
                  <div class="flex-1">
                    <h4 class="font-bold text-dark text-sm">{{ doc.name }}</h4>
                    <p class="text-xs text-gray-500">{{ doc.schedule }}</p>
                  </div>
                  <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                       :class="booking.doctor?.id === doc.id ? 'border-primary bg-primary' : 'border-gray-300'">
                    <div v-if="booking.doctor?.id === doc.id" class="w-2 h-2 bg-white rounded-full"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex justify-between mt-8 pt-4 border-t border-gray-100">
              <button @click="prevStep" class="text-gray-500 hover:text-dark px-4 py-2 font-medium transition-colors flex items-center gap-1">
                <ChevronLeft class="w-4 h-4" /> Kembali
              </button>
              <button @click="nextStep" :disabled="!isStep2Valid" class="bg-primary hover:bg-primary-hover text-white px-6 py-2.5 rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                Pilih Jadwal <ChevronRight class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 3: PILIH JADWAL -->
          <div v-else-if="step === 3" key="step3">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <CalendarClock class="w-5 h-5 text-primary" />
              Tentukan Tanggal & Sesi
            </h2>

            <!-- Doctor Info Summary -->
            <div class="bg-gray-50 rounded-xl p-3 flex items-center gap-3 mb-6 border border-gray-100">
              <img :src="booking.doctor?.image" class="w-10 h-10 rounded-full object-cover" />
              <div>
                <p class="text-xs text-gray-500">Pilihan Dokter</p>
                <p class="font-semibold text-sm text-dark">{{ booking.doctor?.name }} <span class="text-gray-400 font-normal">({{ booking.poli }})</span></p>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-sm font-semibold text-dark mb-3">Pilih Tanggal</label>
              <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                <button 
                  v-for="date in upcomingDates" 
                  :key="date.full"
                  @click="booking.date = date.full; booking.time = ''"
                  class="flex-shrink-0 flex flex-col items-center justify-center w-16 h-20 border rounded-xl transition-all"
                  :class="booking.date === date.full ? 'bg-primary border-primary text-white shadow-md shadow-primary/20' : 'bg-white border-gray-200 hover:border-primary/50 text-dark'"
                >
                  <span class="text-[10px] font-medium uppercase opacity-80">{{ date.dayName }}</span>
                  <span class="text-xl font-bold my-0.5">{{ date.day }}</span>
                  <span class="text-[10px] opacity-80">{{ date.month }}</span>
                </button>
              </div>
            </div>

            <div v-if="booking.date" class="animate-in fade-in slide-in-from-top-4 duration-300">
              <label class="block text-sm font-semibold text-dark mb-3">Sesi Waktu Pemeriksaan</label>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button 
                  v-for="slot in timeSlots" 
                  :key="slot.id"
                  @click="!slot.full ? booking.time = slot.time : null"
                  :disabled="slot.full"
                  class="p-4 border rounded-xl text-left transition-all relative overflow-hidden"
                  :class="[
                    slot.full ? 'bg-gray-50 border-gray-200 opacity-60 cursor-not-allowed' : 'hover:border-primary/50 cursor-pointer',
                    booking.time === slot.time ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200'
                  ]"
                >
                  <div class="flex justify-between items-start mb-1">
                    <span class="font-bold text-dark">{{ slot.label }}</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full" :class="slot.full ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-700'">
                      {{ slot.full ? 'Penuh' : `Sisa ${slot.quota}` }}
                    </span>
                  </div>
                  <p class="text-sm text-gray-500 flex items-center gap-1"><Clock class="w-3.5 h-3.5"/> {{ slot.time }}</p>
                </button>
              </div>
            </div>

            <div class="flex justify-between mt-8 pt-4 border-t border-gray-100">
              <button @click="prevStep" class="text-gray-500 hover:text-dark px-4 py-2 font-medium transition-colors flex items-center gap-1">
                <ChevronLeft class="w-4 h-4" /> Kembali
              </button>
              <button @click="nextStep" :disabled="!isStep3Valid" class="bg-primary hover:bg-primary-hover text-white px-6 py-2.5 rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                Konfirmasi <ChevronRight class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 4: KONFIRMASI -->
          <div v-else-if="step === 4" key="step4">
            <h2 class="text-lg font-bold text-dark mb-4 flex items-center gap-2">
              <FileCheck2 class="w-5 h-5 text-primary" />
              Konfirmasi Antrean
            </h2>

            <div class="bg-mint/30 rounded-xl p-5 mb-6 border border-mint">
              <h3 class="text-sm font-semibold text-primary mb-4 border-b border-primary/10 pb-2">Ringkasan Pendaftaran</h3>
              
              <div class="space-y-3">
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Pasien</span>
                  <span class="font-semibold text-dark text-sm text-right">
                    {{ booking.patientType === 'self' ? 'Zakaria Muhammad' : booking.familyName }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Poliklinik</span>
                  <span class="font-semibold text-dark text-sm text-right">{{ booking.poli }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Dokter</span>
                  <span class="font-semibold text-dark text-sm text-right">{{ booking.doctor?.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500 text-sm">Jadwal</span>
                  <span class="font-semibold text-dark text-sm text-right">{{ booking.date }} &bull; {{ booking.time }}</span>
                </div>
              </div>
            </div>

            <div class="mb-6">
              <label class="block text-sm font-semibold text-dark mb-3">Metode Bayar / Penjamin</label>
              <div class="grid grid-cols-2 gap-3">
                <button 
                  @click="booking.payment = 'Umum'"
                  class="p-3 border rounded-xl text-center font-semibold text-sm transition-all"
                  :class="booking.payment === 'Umum' ? 'border-primary bg-primary text-white shadow-md' : 'border-gray-200 text-gray-600 hover:border-primary/50'"
                >
                  Umum (Mandiri)
                </button>
                <button 
                  @click="booking.payment = 'BPJS'"
                  class="p-3 border rounded-xl text-center font-semibold text-sm transition-all"
                  :class="booking.payment === 'BPJS' ? 'border-primary bg-primary text-white shadow-md' : 'border-gray-200 text-gray-600 hover:border-primary/50'"
                >
                  BPJS Kesehatan
                </button>
              </div>
              
              <div v-if="booking.payment === 'BPJS'" class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200 animate-in fade-in slide-in-from-top-2">
                <label class="block text-xs font-semibold text-dark mb-1">Nomor Kartu BPJS</label>
                <input type="text" placeholder="Masukkan 13 digit nomor kartu" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" />
              </div>
            </div>

            <div class="flex justify-between mt-8 pt-4 border-t border-gray-100">
              <button @click="prevStep" class="text-gray-500 hover:text-dark px-4 py-2 font-medium transition-colors flex items-center gap-1">
                <ChevronLeft class="w-4 h-4" /> Kembali
              </button>
              <button @click="submitBooking" :disabled="!booking.payment" class="bg-action hover:bg-action-hover text-white px-6 py-2.5 rounded-xl font-bold transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 shadow-lg shadow-action/30 active:scale-95">
                Ambil Nomor Antrean <Check class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- STEP 5: SUCCESS TICKETS -->
          <div v-else-if="step === 5" key="step5" class="text-center py-6">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <CheckCircle2 class="w-10 h-10 text-green-500" />
            </div>
            
            <h2 class="text-2xl font-bold text-dark mb-2">Pendaftaran Berhasil!</h2>
            <p class="text-gray-500 text-sm mb-6">Tunjukkan tiket digital ini kepada petugas saat Anda tiba di rumah sakit.</p>

            <div class="bg-gradient-to-br from-primary to-action rounded-2xl p-1 max-w-sm mx-auto shadow-xl">
              <div class="bg-white rounded-xl p-6 relative overflow-hidden">
                <!-- Ticket Notch -->
                <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-primary rounded-full"></div>
                <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-action rounded-full"></div>
                
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Nomor Antrean Anda</p>
                <h1 class="text-5xl font-black text-dark mb-4 tracking-tighter">A-012</h1>
                
                <div class="border-t border-dashed border-gray-300 pt-4 mb-4">
                  <p class="text-sm font-bold text-dark">{{ booking.doctor?.name }}</p>
                  <p class="text-xs text-gray-500">{{ booking.poli }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-3 text-left flex justify-between items-center">
                  <div>
                    <p class="text-[10px] text-gray-400 uppercase">Jadwal Periksa</p>
                    <p class="text-xs font-bold text-dark">{{ booking.date }} &bull; {{ booking.time }}</p>
                  </div>
                  <div class="text-right">
                    <p class="text-[10px] text-gray-400 uppercase">Estimasi Waktu</p>
                    <p class="text-sm font-bold text-action">09:30 WIB</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
              <button @click="$router.push('/dashboard/pasien/antrean')" class="bg-primary hover:bg-primary-hover text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                Pantau Live Antrean
              </button>
              <button @click="$router.push('/')" class="bg-gray-100 hover:bg-gray-200 text-dark px-6 py-3 rounded-xl font-bold transition-colors">
                Kembali ke Beranda
              </button>
            </div>
          </div>
        </transition>

      </div>
    </main>

    <Footer />
  </div>
</template>

<script setup>
/* 
 * HALAMAN AMBIL ANTREAN (WIZARD FORM)
 * Komponen ini nanganin form multi-step (wizard) buat pendaftaran pasien.
 * Ada 5 langkah: Pilih Pasien -> Pilih Poli & Dokter -> Tentukan Jadwal -> Konfirmasi -> Sukses.
 * Saya pakai transition fade buat animasi perpindahan langkah biar mulus.
 */

import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../components/layout/Navbar.vue'
import Footer from '../components/layout/Footer.vue'
import { 
  User, Users, CheckCircle2, ChevronRight, ChevronLeft, 
  Stethoscope, HeartPulse, Baby, Brain, Pill,
  CalendarClock, Clock, FileCheck2, Check, Ticket
} from 'lucide-vue-next'

// Inisialisasi router buat pindah-pindah halaman
const router = useRouter()

// State Wizard
// nyimpen posisi step sekarang (1 sampai 5)
const step = ref(1)
const stepTitles = ['Pasien', 'Poli & Dokter', 'Jadwal', 'Konfirmasi']
const stepIcons = [User, Stethoscope, CalendarClock, FileCheck2]

// State Form Pendaftaran
// Ini objek form utama yang nanti bakal dikirim ke API backend (payload)
const booking = ref({
  patientType: '',
  familyName: '',
  familyNik: '',
  poli: '',
  doctor: null,
  date: '',
  time: '',
  payment: ''
})

// --- VALIDASI STEP (Computed Properties) ---
// Validasi step 1: Pastikan pasien udah dipilih. Kalau milih keluarga, nama dan NIK (16 digit) harus diisi.
const isStep1Valid = computed(() => {
  if (booking.value.patientType === 'self') return true
  if (booking.value.patientType === 'family') {
    return booking.value.familyName.length > 3 && booking.value.familyNik.length === 16
  }
  return false
})

// Validasi step 2: Pastikan dokter udah dipilih sebelum lanjut
const isStep2Valid = computed(() => !!booking.value.doctor)

// Validasi step 3: Pastikan sesi waktu (jam) udah dipilih
const isStep3Valid = computed(() => !!booking.value.time)

// --- ACTIONS / FUNGSI TOMBOL ---

// Lanjut ke step berikutnya, max sampai step 5 (success), dan scroll ke atas
const nextStep = () => {
  if (step.value < 5) step.value++
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

// Balik ke step sebelumnya
const prevStep = () => {
  if (step.value > 1) step.value--
}

// Fungsi pilih tipe pasien (sendiri atau keluarga) pas ngeklik kartu di step 1
const selectPatient = (type) => {
  booking.value.patientType = type
}

// Fungsi submit akhir (Step 4 -> Step 5)
// TODO (Backend): Ganti setTimeout ini dengan axios.post('/api/antrean', booking.value)
const submitBooking = () => {
  // Simulate API call
  setTimeout(() => {
    step.value = 5
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }, 600)
}

// Mock Data
const poliklinikList = [
  { id: 1, name: 'Poli Umum', icon: Stethoscope },
  { id: 2, name: 'Poli Gigi', icon: User },
  { id: 3, name: 'Poli Kandungan', icon: Baby },
  { id: 4, name: 'Penyakit Dalam', icon: HeartPulse },
  { id: 5, name: 'Poli Saraf', icon: Brain },
  { id: 6, name: 'Farmasi', icon: Pill },
]

const availableDoctors = [
  { id: 101, name: 'Dr. Andi Pratama, Sp.PD', schedule: 'Senin - Jumat', image: '/images/logo-rs.jpg' },
  { id: 102, name: 'Dr. Budi Santoso, Sp.PD', schedule: 'Selasa, Kamis, Sabtu', image: '/images/logo-rs.jpg' }
]

const upcomingDates = [
  { dayName: 'Sen', day: '12', month: 'Mei', full: 'Senin, 12 Mei 2024' },
  { dayName: 'Sel', day: '13', month: 'Mei', full: 'Selasa, 13 Mei 2024' },
  { dayName: 'Rab', day: '14', month: 'Mei', full: 'Rabu, 14 Mei 2024' },
  { dayName: 'Kam', day: '15', month: 'Mei', full: 'Kamis, 15 Mei 2024' },
  { dayName: 'Jum', day: '16', month: 'Mei', full: 'Jumat, 16 Mei 2024' },
]

const timeSlots = [
  { id: 1, label: 'Sesi Pagi', time: '08:00 - 12:00 WIB', quota: 15, full: false },
  { id: 2, label: 'Sesi Siang', time: '13:00 - 16:00 WIB', quota: 0, full: true },
  { id: 3, label: 'Sesi Sore', time: '16:00 - 19:00 WIB', quota: 8, full: false },
]

</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from {
  opacity: 0;
  transform: translateX(10px);
}
.fade-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
