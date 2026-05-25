<!--
  HALAMAN MANAJEMEN USER - ADMIN
  Sesuai Figma node 241-5703.
  Kelola akses dan peran pengguna sistem ARIA.
  
  TODO (Backend):
  - Fetch daftar user dari API /api/admin/users
  - CRUD user: POST/PUT/DELETE /api/admin/users
  - Filter role dan export data
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Manajemen User</h1>
        <p class="text-sm text-gray-text mt-1">Kelola akses dan peran pengguna sistem ARIA.</p>
      </div>
      <button 
        @click="showAddModal = true"
        class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95 whitespace-nowrap"
      >
        <Plus class="w-5 h-5" />
        Tambah User
      </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Total User</p>
          <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
            <UsersRound class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">1,248</p>
        <span class="text-xs font-semibold text-action flex items-center gap-1 mt-1">
          <TrendingUp class="w-3 h-3" /> +12 bulan ini
        </span>
      </div>

      <div class="bg-mint rounded-2xl p-5 border border-primary/10 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Admin Aktif</p>
          <div class="w-10 h-10 rounded-xl bg-action/10 flex items-center justify-center">
            <ShieldCheck class="w-5 h-5 text-action" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">24</p>
        <span class="text-xs text-gray-text font-medium">Sistem Admin & Manajer</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Dokter</p>
          <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
            <Stethoscope class="w-5 h-5 text-amber-600" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">156</p>
        <span class="text-xs text-gray-text font-medium">Spesialis & Umum</span>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-light-border shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <p class="text-xs font-semibold text-gray-text uppercase tracking-wider">Petugas Medis</p>
          <div class="w-10 h-10 rounded-xl bg-surface flex items-center justify-center">
            <ClipboardList class="w-5 h-5 text-primary" />
          </div>
        </div>
        <p class="text-3xl font-bold text-dark">842</p>
        <span class="text-xs text-gray-text font-medium">Perawat & Staf Klinis</span>
      </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
      <!-- Search + Filter Bar -->
      <div class="p-5 border-b border-light-border flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">
        <div class="relative flex-1 lg:flex-none">
          <Search class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Cari nama, email, atau unit..." 
            class="w-full lg:w-80 pl-10 pr-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-gray-50/50"
          />
        </div>
        <div class="flex gap-2">
          <button 
            @click="showFilterDropdown = !showFilterDropdown"
            class="flex items-center gap-2 px-4 py-2.5 border border-light-border rounded-xl text-sm font-medium text-gray-text hover:bg-gray-50 transition-colors"
          >
            <SlidersHorizontal class="w-4 h-4" />
            Filter Role
          </button>
          <button class="flex items-center gap-2 px-4 py-2.5 border border-light-border rounded-xl text-sm font-medium text-gray-text hover:bg-gray-50 transition-colors">
            <Download class="w-4 h-4" />
            Export
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-light-border bg-gray-50/50">
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Nama & Email</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Role</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Unit/Departemen</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Status</th>
              <th class="text-left px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Terakhir Login</th>
              <th class="text-center px-5 py-4 font-semibold text-gray-text text-xs uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-border">
            <tr v-for="user in paginatedUsers" :key="user.id" class="hover:bg-mint/30 transition-colors group">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0" :class="user.avatarBg">
                    {{ user.initials }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-semibold text-dark truncate">{{ user.name }}</p>
                    <p class="text-xs text-gray-text truncate">{{ user.email }}</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold" :class="roleClass(user.role)">
                  {{ user.role }}
                </span>
              </td>
              <td class="px-5 py-4">
                <p class="font-medium text-dark">{{ user.unit }}</p>
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                  <span class="w-2 h-2 rounded-full" :class="user.status === 'Aktif' ? 'bg-action' : 'bg-amber-500'"></span>
                  {{ user.status }}
                </span>
              </td>
              <td class="px-5 py-4">
                <p class="text-sm text-gray-text">{{ user.lastLogin }}</p>
              </td>
              <td class="px-5 py-4 text-center">
                <div class="relative">
                  <button @click="toggleMenu(user.id)" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <MoreVertical class="w-4 h-4 text-gray-text" />
                  </button>
                  <div v-if="openMenuId === user.id" class="absolute right-0 top-full mt-1 bg-white border border-light-border rounded-xl shadow-lg z-10 w-40 py-1 animate-fade-in">
                    <button @click="editUser(user)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-dark hover:bg-gray-50">
                      <Pencil class="w-4 h-4 text-gray-text" /> Edit User
                    </button>
                    <button @click="deleteUser(user.id)" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-error hover:bg-red-50">
                      <Trash2 class="w-4 h-4" /> Hapus
                    </button>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="filteredUsers.length > 0" class="px-5 py-4 border-t border-light-border flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-text">Menampilkan {{ paginationStart }}-{{ paginationEnd }} dari {{ filteredUsers.length }} user</p>
        <div class="flex items-center gap-1.5">
          <button @click="currentPage > 1 && currentPage--" :disabled="currentPage === 1" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronLeft class="w-4 h-4" />
          </button>
          <button v-for="page in totalPages" :key="page" @click="currentPage = page" class="w-9 h-9 rounded-lg text-sm font-semibold transition-all" :class="currentPage === page ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-text hover:bg-gray-100 border border-light-border'">
            {{ page }}
          </button>
          <button @click="currentPage < totalPages && currentPage++" :disabled="currentPage === totalPages" class="p-2 rounded-lg border border-light-border text-gray-text hover:bg-gray-50 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
            <ChevronRight class="w-4 h-4" />
          </button>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <Teleport to="body">
      <div v-if="showAddModal" class="fixed inset-0 bg-dark/40 z-50 flex items-center justify-center p-4" @click.self="closeModal">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg animate-fade-in-up overflow-hidden">
          <div class="flex items-center justify-between p-6 border-b border-light-border">
            <h3 class="text-lg font-bold text-dark">{{ editingUser ? 'Edit User' : 'Tambah User Baru' }}</h3>
            <button @click="closeModal" class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors"><X class="w-5 h-5 text-gray-text" /></button>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Nama Lengkap</label>
              <input v-model="form.name" type="text" placeholder="Masukkan nama lengkap..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-dark mb-1.5">Email</label>
              <input v-model="form.email" type="email" placeholder="email@rsrahmanrahim.com" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Role</label>
                <select v-model="form.role" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Role</option>
                  <option>Dokter Spesialis</option>
                  <option>Sistem Admin</option>
                  <option>Perawat Kepala</option>
                  <option>Staff Medis</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Unit/Departemen</label>
                <input v-model="form.unit" type="text" placeholder="cth. Poli Jantung" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 p-6 border-t border-light-border bg-gray-50/50">
            <button @click="closeModal" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">Batal</button>
            <button @click="saveUser" class="px-5 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              {{ editingUser ? 'Simpan Perubahan' : 'Tambah User' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <div v-if="openMenuId !== null" class="fixed inset-0 z-[5]" @click="openMenuId = null"></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import {
  Search, Plus, SlidersHorizontal, Download, MoreVertical,
  Pencil, Trash2, ChevronLeft, ChevronRight, X,
  UsersRound, ShieldCheck, Stethoscope, ClipboardList, TrendingUp
} from 'lucide-vue-next'

const searchQuery = ref('')
const currentPage = ref(1)
const perPage = 4
const openMenuId = ref(null)
const showAddModal = ref(false)
const showFilterDropdown = ref(false)
const editingUser = ref(null)
const form = ref({ name: '', email: '', role: '', unit: '' })

const users = ref([
  { id: 1, name: 'Dr. Sarah Wijaya, Sp.JP', email: 'sarah.wijaya@rsrahmanrahim.com', role: 'Dokter Spesialis', unit: 'Poli Jantung', status: 'Aktif', lastLogin: 'Hari ini, 08:30 WIB', initials: 'SW', avatarBg: 'bg-primary/10 text-primary' },
  { id: 2, name: 'Budi Santoso, S.Kom', email: 'budi.s@rsrahmanrahim.com', role: 'Sistem Admin', unit: 'IT Support', status: 'Aktif', lastLogin: 'Hari ini, 07:15 WIB', initials: 'BS', avatarBg: 'bg-action/10 text-action' },
  { id: 3, name: 'Siti Aminah, Amd.Kep', email: 'siti.aminah@rsrahmanrahim.com', role: 'Perawat Kepala', unit: 'IGD', status: 'Aktif', lastLogin: 'Kemarin, 22:10 WIB', initials: 'SA', avatarBg: 'bg-amber-50 text-amber-600' },
  { id: 4, name: 'Dr. Andi Pratama, Sp.PD', email: 'andi.p@rsrahmanrahim.com', role: 'Dokter Spesialis', unit: 'Poli Penyakit Dalam', status: 'Cuti', lastLogin: '12 Okt 2023, 15:45 WIB', initials: 'AP', avatarBg: 'bg-primary/10 text-primary' },
  { id: 5, name: 'Rina Oktavia, S.Farm', email: 'rina.o@rsrahmanrahim.com', role: 'Staff Medis', unit: 'Farmasi', status: 'Aktif', lastLogin: 'Hari ini, 09:00 WIB', initials: 'RO', avatarBg: 'bg-surface text-primary' },
  { id: 6, name: 'Ahmad Fauzi, Amd.Kep', email: 'ahmad.f@rsrahmanrahim.com', role: 'Perawat Kepala', unit: 'Rawat Inap', status: 'Aktif', lastLogin: 'Kemarin, 18:30 WIB', initials: 'AF', avatarBg: 'bg-amber-50 text-amber-600' },
  { id: 7, name: 'Dr. Maya Sari, Sp.OG', email: 'maya.s@rsrahmanrahim.com', role: 'Dokter Spesialis', unit: 'Poli Kandungan', status: 'Aktif', lastLogin: 'Hari ini, 10:15 WIB', initials: 'MS', avatarBg: 'bg-primary/10 text-primary' },
  { id: 8, name: 'Hendra Kurniawan', email: 'hendra.k@rsrahmanrahim.com', role: 'Sistem Admin', unit: 'IT Support', status: 'Aktif', lastLogin: 'Hari ini, 06:45 WIB', initials: 'HK', avatarBg: 'bg-action/10 text-action' }
])

const filteredUsers = computed(() => {
  const query = searchQuery.value.toLowerCase()
  return users.value.filter(u =>
    u.name.toLowerCase().includes(query) ||
    u.email.toLowerCase().includes(query) ||
    u.unit.toLowerCase().includes(query) ||
    u.role.toLowerCase().includes(query)
  )
})

const totalPages = computed(() => Math.ceil(filteredUsers.value.length / perPage) || 1)
const paginationStart = computed(() => (currentPage.value - 1) * perPage + 1)
const paginationEnd = computed(() => Math.min(currentPage.value * perPage, filteredUsers.value.length))
const paginatedUsers = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredUsers.value.slice(start, start + perPage)
})

const roleClass = (role) => {
  switch (role) {
    case 'Dokter Spesialis': return 'bg-primary/10 text-primary'
    case 'Sistem Admin': return 'bg-action/10 text-action'
    case 'Perawat Kepala': return 'bg-amber-50 text-amber-600'
    default: return 'bg-gray-100 text-gray-text'
  }
}

const toggleMenu = (id) => { openMenuId.value = openMenuId.value === id ? null : id }
const closeModal = () => { showAddModal.value = false; editingUser.value = null; form.value = { name: '', email: '', role: '', unit: '' } }
const editUser = (user) => { editingUser.value = user; form.value = { name: user.name, email: user.email, role: user.role, unit: user.unit }; openMenuId.value = null; showAddModal.value = true }
const saveUser = () => { alert(editingUser.value ? 'User diperbarui! (TODO: API PUT)' : 'User ditambahkan! (TODO: API POST)'); closeModal() }
const deleteUser = (id) => { if (confirm('Hapus user ini?')) { users.value = users.value.filter(u => u.id !== id); openMenuId.value = null } }

const handleEscape = (e) => { if (e.key === 'Escape') { openMenuId.value = null; if (showAddModal.value) closeModal() } }
onMounted(() => document.addEventListener('keydown', handleEscape))
onUnmounted(() => document.removeEventListener('keydown', handleEscape))
</script>
