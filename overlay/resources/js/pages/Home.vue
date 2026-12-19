<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import SearchBar from '../components/SearchBar.vue'
import EquipmentCard from '../components/EquipmentCard.vue'

const router = useRouter()
const popular = ref([])
const loading = ref(true)

onMounted(async () => {
  popular.value = (await api.get('/equipment', { params: { popular: 1, per_page: 3 } })).data.data
  loading.value = false
})
function search(f) {
  router.push({ name: 'catalogue', query: Object.fromEntries(Object.entries(f).filter(([, v]) => v !== '')) })
}
</script>

<template>
  <section class="bg-brand-dark text-white">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 py-14 md:grid-cols-2">
      <div>
        <h1 class="text-4xl font-extrabold leading-tight">Le matériel informatique qu'il vous faut, quand il vous le faut</h1>
        <p class="mt-4 max-w-md text-white/70">Louez ordinateurs, tablettes, écrans et accessoires à la journée, sans engagement.</p>
        <router-link to="/catalogue" class="btn mt-6">Découvrir le matériel</router-link>
      </div>
      <div class="flex h-64 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-700 to-brand-accent/70">
        <svg viewBox="0 0 120 80" class="h-44" aria-hidden="true"><rect x="12" y="6" width="96" height="54" rx="4" fill="#0b1445" /><rect x="16" y="10" width="88" height="46" rx="2" fill="#1d4ed8" opacity=".6" /><rect x="52" y="60" width="16" height="10" fill="#cbd5e1" /><rect x="40" y="70" width="40" height="4" rx="2" fill="#cbd5e1" /></svg>
      </div>
    </div>
  </section>

  <section class="mx-auto -mt-6 max-w-6xl px-6"><SearchBar @search="search" /></section>

  <section class="mx-auto max-w-6xl px-6 py-14">
    <h2 class="mb-6 text-2xl font-extrabold">Nos équipements populaires</h2>
    <p v-if="loading" class="text-slate-500">Chargement…</p>
    <div v-else class="grid gap-6 md:grid-cols-3">
      <EquipmentCard v-for="i in popular" :key="i.id" :item="i" />
    </div>
  </section>

  <section id="comment" class="bg-brand-soft px-6 py-14">
    <div class="mx-auto max-w-6xl">
      <h2 class="mb-6 text-2xl font-extrabold">Comment ça marche</h2>
      <ol class="grid gap-6 md:grid-cols-3">
        <li><strong>1. Choisissez</strong><p class="text-sm text-slate-600">Filtrez par catégorie, durée et budget.</p></li>
        <li><strong>2. Réservez</strong><p class="text-sm text-slate-600">Indiquez vos dates, le total est calculé pour vous.</p></li>
        <li><strong>3. Récupérez</strong><p class="text-sm text-slate-600">Nous confirmons votre location sous 24 h.</p></li>
      </ol>
    </div>
  </section>
  <section id="contact" class="px-6 py-12 text-center text-sm text-slate-600">Une question ? contact@loc-informatique.test</section>
</template>
