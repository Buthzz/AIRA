import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/HomePage.vue'
import DashboardLayout from '../components/layout/DashboardLayout.vue'
import DoctorLayout from '../components/layout/DoctorLayout.vue'
import NurseLayout from '../components/layout/NurseLayout.vue'
import AdminLayout from '../components/layout/AdminLayout.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomePage,
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('../views/RegisterPage.vue'),
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/LoginPage.vue'),
  },
  {
    path: '/ambil-antrean',
    name: 'AmbilAntrean',
    component: () => import('../views/AmbilAntreanPage.vue'),
  },
  {
    path: '/profil-rs',
    name: 'ProfilRS',
    component: () => import('../views/ProfilRSPage.vue'),
  },
  {
    path: '/dashboard',
    component: DashboardLayout,
    children: [
      {
        path: '',
        name: 'DashboardPasien',
        component: () => import('../views/dashboard/DashboardHome.vue')
      },
      {
        path: 'antrean',
        name: 'DashboardAntrean',
        component: () => import('../views/dashboard/DashboardAntrean.vue')
      },
      {
        path: 'jadwal',
        name: 'DashboardJadwal',
        component: () => import('../views/dashboard/DashboardJadwal.vue')
      },
      {
        path: 'profil',
        name: 'DashboardProfil',
        component: () => import('../views/dashboard/DashboardProfil.vue')
      },
      {
        path: 'kontak',
        name: 'DashboardKontak',
        component: () => import('../views/dashboard/DashboardKontak.vue')
      },
      {
        path: 'edukasi',
        name: 'DashboardEdukasi',
        component: () => import('../views/dashboard/DashboardEdukasi.vue')
      },
      {
        path: 'edukasi/:id',
        name: 'DashboardArtikel',
        component: () => import('../views/dashboard/DashboardArtikel.vue')
      }
    ]
  },
  {
    path: '/doctor',
    component: DoctorLayout,
    children: [
      {
        path: '',
        name: 'DoctorHome',
        component: () => import('../views/dashboard/dokter/DoctorHome.vue')
      }
    ]
  },
  {
    path: '/nurse',
    component: NurseLayout,
    children: [
      {
        path: '',
        name: 'NurseHome',
        component: () => import('../views/dashboard/perawat/NurseHome.vue')
      }
    ]
  },
  {
    path: '/admin',
    component: AdminLayout,
    children: [
      {
        path: '',
        name: 'AdminHome',
        component: () => import('../views/dashboard/admin/AdminHome.vue')
      }
    ]
  },
  // Future routes
  // { path: '/jadwal-poli', name: 'JadwalPoli', component: () => import('../views/JadwalPoliPage.vue') },
  // { path: '/pantau-antrean', name: 'PantauAntrean', component: () => import('../views/PantauAntreanPage.vue') },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (to.hash) {
      return { el: to.hash, behavior: 'smooth' }
    }
    // Selalu paksa scroll ke paling atas (halaman awal) pas ganti route / refresh
    return { top: 0 }
  },
})

export default router
