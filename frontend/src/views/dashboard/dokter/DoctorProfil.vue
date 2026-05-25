<!--
  HALAMAN PROFIL DOKTER
  Sesuai Figma node 295-428.
  Profile card, stats, contact details, professional summary, areas of expertise, next appointment.
-->
<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-dark">Doctor Profile</h1>
        <p class="text-sm text-gray-text mt-1">Manage your professional details and clinical schedule.</p>
      </div>
      <button class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-dark transition-colors shadow-md shadow-primary/20 active:scale-95">
        <Pencil class="w-4 h-4" /> Edit Profile
      </button>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <!-- LEFT: Profile Card -->
      <div class="xl:col-span-2 space-y-6">
        <!-- Main Profile Card -->
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
          <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <div class="relative">
              <div class="w-28 h-28 rounded-full border-4 border-primary p-1 overflow-hidden">
                <img src="/images/logo-rs.jpg" alt="Doctor" class="w-full h-full rounded-full object-cover" />
              </div>
              <div class="absolute bottom-1 right-1 w-6 h-6 bg-action rounded-full border-2 border-white flex items-center justify-center">
                <CircleCheck class="w-4 h-4 text-white" />
              </div>
            </div>
            <div class="text-center sm:text-left">
              <h2 class="text-2xl font-bold text-dark">Dr. Sarah Jenkins, MD</h2>
              <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold bg-action/10 text-action">Cardiology</span>
              <p class="text-sm text-gray-text mt-2">Senior Consultant Cardiologist</p>
              <div class="flex items-center gap-2 text-sm text-gray-text mt-1.5">
                <Building2 class="w-4 h-4" /> Main Wing, Floor 3, Room 302
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-text mt-1">
                <GraduationCap class="w-4 h-4" /> Harvard Medical School
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-3 divide-x divide-light-border mt-6 pt-5 border-t border-light-border">
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Experience</p>
              <p class="text-2xl font-bold text-action mt-1">15+ Years</p>
            </div>
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Patients</p>
              <p class="text-2xl font-bold text-primary mt-1">5,200+</p>
            </div>
            <div class="text-center px-4">
              <p class="text-[10px] text-gray-text font-semibold uppercase tracking-wider">Rating</p>
              <p class="text-2xl font-bold text-amber-500 mt-1 flex items-center justify-center gap-1">4.9 <Star class="w-5 h-5 fill-current" /></p>
            </div>
          </div>
        </div>

        <!-- Contact + Professional Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Contact Details -->
          <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
            <div class="flex items-center gap-2 mb-4">
              <IdCard class="w-5 h-5 text-primary" />
              <h3 class="text-lg font-bold text-dark">Contact Details</h3>
            </div>
            <div class="space-y-4">
              <div>
                <p class="text-xs text-gray-text font-medium uppercase tracking-wider">Email Address</p>
                <p class="text-sm font-semibold text-dark mt-1">s.jenkins@aria-medical.com</p>
              </div>
              <div>
                <p class="text-xs text-gray-text font-medium uppercase tracking-wider">Direct Line</p>
                <p class="text-sm font-semibold text-dark mt-1">+1 (555) 123-4567 Ext. 302</p>
              </div>
              <div>
                <p class="text-xs text-gray-text font-medium uppercase tracking-wider">Emergency Pager</p>
                <p class="text-sm font-semibold text-dark mt-1">#8829</p>
              </div>
            </div>
          </div>

          <!-- Professional Summary -->
          <div class="bg-white rounded-2xl border border-light-border shadow-sm p-6">
            <div class="flex items-center gap-2 mb-4">
              <Briefcase class="w-5 h-5 text-primary" />
              <h3 class="text-lg font-bold text-dark">Professional Summary</h3>
            </div>
            <p class="text-sm text-gray-text leading-relaxed">
              Dr. Jenkins is a board-certified cardiologist specializing in interventional cardiology and advanced heart failure management. With over 15 years of clinical experience, she leads the cardiovascular research unit at ARIA Medical System, focusing on minimally invasive catheter-based treatments. She is committed to patient-centered care, ensuring clear communication and tailored treatment plans for complex cardiovascular conditions.
            </p>
            <div class="mt-5">
              <p class="text-sm font-bold text-dark mb-2">Areas of Expertise</p>
              <div class="flex flex-wrap gap-2">
                <span v-for="tag in expertise" :key="tag" class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-text">{{ tag }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Next Up Widget -->
      <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-light-border shadow-sm p-5">
          <div class="flex items-center gap-2 mb-4">
            <Clock class="w-5 h-5 text-primary" />
            <h3 class="text-lg font-bold text-dark">Next Up</h3>
          </div>
          <div class="border border-light-border rounded-xl p-4">
            <div class="flex items-center justify-between mb-2">
              <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-primary/10 text-primary uppercase">Follow-up</span>
              <span class="text-sm font-semibold text-dark">10:30 AM</span>
            </div>
            <h4 class="text-base font-bold text-dark">Michael Chang</h4>
            <p class="text-sm text-gray-text">Post-op evaluation, ECG Review</p>
          </div>
          <button class="w-full mt-4 flex items-center justify-center gap-2 py-2.5 border-2 border-primary rounded-xl text-sm font-semibold text-primary hover:bg-primary hover:text-white transition-all">
            <CalendarDays class="w-4 h-4" /> View Full Schedule
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Pencil, CircleCheck, Building2, GraduationCap, Star, IdCard, Briefcase, Clock, CalendarDays } from 'lucide-vue-next'

const expertise = [
  'Interventional Cardiology', 'Echocardiography', 'Heart Failure Management',
  'Preventative Cardiology', 'Electrophysiology'
]
</script>
