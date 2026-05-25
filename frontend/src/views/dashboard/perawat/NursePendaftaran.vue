<!--
  HALAMAN PENDAFTARAN PASIEN - PERAWAT
  Sesuai Figma node 256-8018.
  Form pendaftaran pasien walk-in oleh perawat.
  
  TODO (Backend):
  - POST /api/nurse/patient/register untuk submit pendaftaran
  - Fetch poli list dari /api/poli
  - Validasi NIK duplikat via /api/patient/check-nik
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-dark">Pendaftaran Pasien</h1>
        <p class="text-sm text-gray-text mt-1">Daftarkan pasien baru untuk layanan rawat jalan.</p>
      </div>
      <div class="flex gap-3">
        <div class="bg-white border border-light-border rounded-xl px-4 py-2 flex items-center gap-2 text-sm">
          <Calendar class="w-4 h-4 text-primary" />
          <span class="font-medium text-dark">Senin, 12 Oktober 2023</span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Registration Form -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-light-border shadow-sm overflow-hidden">
        <div class="p-6 border-b border-light-border bg-gradient-to-r from-primary/5 to-transparent">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
              <UserPlus class="w-5 h-5 text-primary" />
            </div>
            <div>
              <h3 class="font-bold text-dark">Form Pendaftaran</h3>
              <p class="text-xs text-gray-text">Isi data pasien dengan lengkap dan benar</p>
            </div>
          </div>
        </div>

        <div class="p-6 space-y-5">
          <!-- Informasi Pasien -->
          <div>
            <h4 class="text-sm font-bold text-dark mb-4 flex items-center gap-2">
              <span class="w-6 h-6 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">1</span>
              Informasi Pasien
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Nama Lengkap <span class="text-error">*</span></label>
                <input v-model="form.name" type="text" placeholder="Masukkan nama lengkap pasien" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">NIK <span class="text-error">*</span></label>
                <input v-model="form.nik" type="text" placeholder="16 digit NIK" maxlength="16" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Tanggal Lahir <span class="text-error">*</span></label>
                <input v-model="form.dob" type="date" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jenis Kelamin <span class="text-error">*</span></label>
                <select v-model="form.gender" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L">Laki-laki</option>
                  <option value="P">Perempuan</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">No. Telepon</label>
                <input v-model="form.phone" type="tel" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Alamat</label>
                <input v-model="form.address" type="text" placeholder="Alamat lengkap" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
            </div>
          </div>

          <hr class="border-light-border" />

          <!-- Informasi Kunjungan -->
          <div>
            <h4 class="text-sm font-bold text-dark mb-4 flex items-center gap-2">
              <span class="w-6 h-6 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">2</span>
              Informasi Kunjungan
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Poli Tujuan <span class="text-error">*</span></label>
                <select v-model="form.poli" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Poli</option>
                  <option>Poli Umum</option>
                  <option>Poli Gigi</option>
                  <option>Poli Kandungan</option>
                  <option>Poli Jantung</option>
                  <option>Poli Penyakit Dalam</option>
                  <option>Poli Anak</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-dark mb-1.5">Jenis Layanan <span class="text-error">*</span></label>
                <select v-model="form.jenis" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-white">
                  <option value="">Pilih Jenis</option>
                  <option>BPJS</option>
                  <option>Umum</option>
                  <option>Asuransi</option>
                </select>
              </div>
              <div v-if="form.jenis === 'BPJS'">
                <label class="block text-sm font-semibold text-dark mb-1.5">No. Kartu BPJS</label>
                <input v-model="form.bpjsNo" type="text" placeholder="13 digit nomor BPJS" maxlength="13" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div v-if="form.jenis === 'Asuransi'">
                <label class="block text-sm font-semibold text-dark mb-1.5">Nama Asuransi</label>
                <input v-model="form.insuranceName" type="text" placeholder="cth. Prudential, Allianz" class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" />
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-dark mb-1.5">Keluhan <span class="text-error">*</span></label>
                <textarea v-model="form.keluhan" rows="3" placeholder="Deskripsikan keluhan pasien..." class="w-full px-4 py-2.5 text-sm border border-light-border rounded-xl focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"></textarea>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex items-center justify-end gap-3 pt-2">
            <button @click="resetForm" class="px-5 py-2.5 text-sm font-semibold text-gray-text hover:text-dark transition-colors rounded-xl hover:bg-gray-100">
              Reset
            </button>
            <button @click="submitForm" class="flex items-center gap-2 px-6 py-2.5 text-sm font-semibold bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
              <Send class="w-4 h-4" />
              Daftarkan Pasien
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Info -->
      <div class="space-y-5">
        <!-- Pendaftaran Hari Ini -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-4">Pendaftaran Hari Ini</h3>
          <div class="space-y-3">
            <div class="flex items-center justify-between p-3 rounded-xl bg-primary/5 border border-primary/10">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center">
                  <UsersRound class="w-4 h-4 text-primary" />
                </div>
                <span class="text-sm font-medium text-dark">Total Terdaftar</span>
              </div>
              <span class="text-xl font-bold text-primary">18</span>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-action/5 border border-action/10">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-action/10 flex items-center justify-center">
                  <CircleCheck class="w-4 h-4 text-action" />
                </div>
                <span class="text-sm font-medium text-dark">Walk-in</span>
              </div>
              <span class="text-xl font-bold text-action">7</span>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/50 border border-amber-100">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                  <Smartphone class="w-4 h-4 text-amber-600" />
                </div>
                <span class="text-sm font-medium text-dark">Online</span>
              </div>
              <span class="text-xl font-bold text-amber-600">11</span>
            </div>
          </div>
        </div>

        <!-- Pendaftaran Terakhir -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <h3 class="font-bold text-dark mb-4">Pendaftaran Terakhir</h3>
          <div class="space-y-3">
            <div v-for="r in recentRegistrations" :key="r.id" class="flex items-center gap-3 p-2">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" :class="r.avatarBg">{{ r.initials }}</div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-dark truncate">{{ r.name }}</p>
                <p class="text-[11px] text-gray-text">{{ r.poli }} • {{ r.time }}</p>
              </div>
              <span class="px-2 py-0.5 rounded-md text-[10px] font-bold" :class="r.jenis === 'BPJS' ? 'bg-primary/10 text-primary' : 'bg-action/10 text-action'">{{ r.jenis }}</span>
            </div>
          </div>
        </div>

        <!-- Info Card -->
        <div class="bg-gradient-to-br from-primary/5 to-action/5 rounded-2xl border border-primary/10 p-5">
          <div class="flex items-start gap-3">
            <Info class="w-5 h-5 text-primary shrink-0 mt-0.5" />
            <div>
              <p class="text-sm font-semibold text-dark mb-1">Catatan Penting</p>
              <p class="text-xs text-gray-text leading-relaxed">Pastikan pasien BPJS membawa surat rujukan dari faskes tingkat pertama. Dokumen yang tidak lengkap dapat menunda proses pendaftaran.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Calendar, UserPlus, Send, UsersRound, CircleCheck, Smartphone, Info } from 'lucide-vue-next'

const form = ref({
  name: '', nik: '', dob: '', gender: '', phone: '', address: '',
  poli: '', jenis: '', bpjsNo: '', insuranceName: '', keluhan: ''
})

const recentRegistrations = ref([
  { id: 1, name: 'Budi Santoso', poli: 'Poli Umum', time: '08:15', jenis: 'BPJS', initials: 'BS', avatarBg: 'bg-primary/10 text-primary' },
  { id: 2, name: 'Siti Rahayu', poli: 'Poli Gigi', time: '08:30', jenis: 'Umum', initials: 'SR', avatarBg: 'bg-action/10 text-action' },
  { id: 3, name: 'Ahmad Fauzi', poli: 'Poli Umum', time: '08:45', jenis: 'BPJS', initials: 'AF', avatarBg: 'bg-amber-50 text-amber-600' },
])

const resetForm = () => {
  form.value = { name: '', nik: '', dob: '', gender: '', phone: '', address: '', poli: '', jenis: '', bpjsNo: '', insuranceName: '', keluhan: '' }
}

const submitForm = () => {
  if (!form.value.name || !form.value.nik || !form.value.poli || !form.value.jenis || !form.value.keluhan) {
    alert('Mohon lengkapi semua field yang wajib diisi (*)')
    return
  }
  alert(`Pasien ${form.value.name} berhasil didaftarkan ke ${form.value.poli}! (TODO: API POST)`)
  resetForm()
}
</script>
