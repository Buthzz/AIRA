<!--
  HALAMAN MANAJEMEN POLI - ADMIN
  Sesuai Figma node 241-6001.
  Kelola poliklinik, jadwal, dan kapasitas pasien.
  
  TODO (Backend):
  - Fetch daftar poli dari API /api/admin/poli
  - CRUD poli: POST/PUT/DELETE /api/admin/poli
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen Poli</h1>
        <p class="text-sm text-gray-text mt-1">Kelola poliklinik, jadwal, dan kapasitas pasien.</p>
      </div>
      <button 
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah Poli
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total Poli</p>
          <div class="w-10 h-10 rounded-xl bg-surface flex items-center justify-center">
            <Building2 class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">12</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Poli Buka</p>
          <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center">
            <CircleCheck class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">8</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Poli Tutup</p>
          <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center">
            <CircleX class="w-5 h-5 text-error" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">4</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Antrean Aktif</p>
          <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">145</p>
      </div>
    </div>

    <!-- Poli Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      <div 
        v-for="poli in poliList" 
        :key="poli.id" 
        class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden hover:shadow-md transition-shadow"
      >
        <div class="p-5">
          <!-- Poli Header -->
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="text-xl font-bold text-dark">{{ poli.name }}</h3>
              <p class="text-sm text-gray-text flex items-center gap-1.5 mt-1">
                <Stethoscope class="w-3.5 h-3.5" />
                {{ poli.doctor }}
              </p>
            </div>
            <span 
              class="px-3 py-1 rounded-full text-xs font-bold"
              :class="poli.isOpen ? 'bg-action/10 text-action' : 'bg-gray-100 text-gray-text'"
            >
              {{ poli.isOpen ? 'Buka' : 'Tutup' }}
            </span>
          </div>

          <!-- Schedule -->
          <div class="flex items-center gap-2 text-sm text-gray-text mb-4">
            <Clock class="w-4 h-4" />
            {{ poli.schedule }}
          </div>

          <!-- Capacity Bar -->
          <div class="mb-4">
            <div class="flex items-center justify-between text-sm mb-1.5">
              <span class="text-gray-text font-medium">Kapasitas Pasien</span>
              <span class="font-bold text-dark">{{ poli.currentPatients }} / {{ poli.maxCapacity }}</span>
            </div>
            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
              <div 
                class="h-full rounded-full transition-all duration-500"
                :class="capacityColor(poli.currentPatients, poli.maxCapacity)"
                :style="{ width: (poli.maxCapacity > 0 ? (poli.currentPatients / poli.maxCapacity * 100) : 0) + '%' }"
              ></div>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="px-5 py-3 border-t border-light-border flex items-center gap-3">
          <button 
            @click="editPoli(poli)" 
            class="text-sm font-semibold text-primary hover:text-primary-dark transition-colors"
          >
            Edit
          </button>
          <button 
            :disabled="!poli.isOpen"
            class="flex-1 py-2 text-sm font-semibold border-2 rounded-lg transition-all active:scale-95"
            :class="poli.isOpen 
              ? 'border-primary text-primary hover:bg-primary hover:text-white' 
              : 'border-gray-200 text-gray-300 cursor-not-allowed'"
          >
            Kelola Antrean
          </button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Teleport to="body">
      <div v-if="showAddModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">{{ editingPoli ? 'Edit Poli' : 'Tambah Poli Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Poli</label>
              <input v-model="form.name" type="text" placeholder="cth. Poli Umum" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Dokter Penanggung Jawab</label>
              <input v-model="form.doctor" type="text" placeholder="cth. Dr. Andi Susanto" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jam Operasional</label>
                <input v-model="form.schedule" type="text" placeholder="08:00 - 16:00 WIB" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Kapasitas Maks</label>
                <input v-model.number="form.maxCapacity" type="number" placeholder="50" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Batal</button>
            <button @click="savePoli" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              {{ editingPoli ? 'Simpan Perubahan' : 'Tambah Poli' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Plus, Building2, CircleCheck, CircleX, UsersRound, Stethoscope, Clock, X } from 'lucide-vue-next'

const showAddModal = ref(false)
const editingPoli = ref(null)
const form = ref({ name: '', doctor: '', schedule: '', maxCapacity: null })

const poliList = ref([
  { id: 1, name: 'Poli Umum', doctor: 'Dr. Andi Susanto', schedule: '08:00 - 16:00 WIB', currentPatients: 45, maxCapacity: 50, isOpen: true },
  { id: 2, name: 'Poli Gigi', doctor: 'Drg. Budi Pratama', schedule: '09:00 - 15:00 WIB', currentPatients: 12, maxCapacity: 20, isOpen: true },
  { id: 3, name: 'Poli Anak', doctor: 'Dr. Citra Lestari, Sp.A', schedule: '16:00 - 20:00 WIB', currentPatients: 0, maxCapacity: 30, isOpen: false },
  { id: 4, name: 'Poli Mata', doctor: 'Dr. Dian Puspita, Sp.M', schedule: '08:00 - 14:00 WIB', currentPatients: 25, maxCapacity: 25, isOpen: true }
])

const capacityColor = (current, max) => {
  if (max === 0) return 'bg-gray-300'
  const ratio = current / max
  if (ratio >= 1) return 'bg-error'
  if (ratio >= 0.7) return 'bg-amber-500'
  return 'bg-primary'
}

const editPoli = (poli) => {
  editingPoli.value = poli
  form.value = { name: poli.name, doctor: poli.doctor, schedule: poli.schedule, maxCapacity: poli.maxCapacity }
  showAddModal.value = true
}

const closeModal = () => { showAddModal.value = false; editingPoli.value = null; form.value = { name: '', doctor: '', schedule: '', maxCapacity: null } }
const savePoli = () => { alert(editingPoli.value ? 'Poli diperbarui! (TODO: API)' : 'Poli ditambahkan! (TODO: API)'); closeModal() }
</script>
