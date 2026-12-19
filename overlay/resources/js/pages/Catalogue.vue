<script setup>
import { ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'
import SearchBar from '../components/SearchBar.vue'
import EquipmentCard from '../components/EquipmentCard.vue'

const route = useRoute()
const router = useRouter()
const items = ref([])
const meta = ref({})
const loading = ref(false)

async function load() {
  loading.value = true
  const { q, category, max_price, page } = route.query
  const res = await api.get('/equipment', { params: { q, category, max_price, page } })
  items.value = res.data.data
  meta.value = res.data
  loading.value = false
}
watch(() => route.query, load, { immediate: true })

const search = (f) => router.push({ query: Object.fromEntries(Object.entries(f).filter(([, v]) => v !== '')) })
const go = (page) => router.push({ query: { ...route.query, page } })
</script>

<template>
  <div class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="mb-6 text-3xl font-extrabold">Matériel disponible</h1>
    <SearchBar :key="JSON.stringify(route.query)" :initial="route.query" @search="search" />
    <p v-if="loading" class="mt-8 text-slate-500">Chargement…</p>
    <p v-else-if="!items.length" class="mt-8 text-slate-500">Aucun équipement ne correspond. Élargissez vos filtres.</p>
    <div v-else class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <EquipmentCard v-for="i in items" :key="i.id" :item="i" :days="Number(route.query.days) || 0" />
    </div>
    <div v-if="meta.last_page > 1" class="mt-8 flex justify-center gap-2">
      <button class="btn" :disabled="meta.current_page <= 1" @click="go(meta.current_page - 1)">Précédent</button>
      <span class="self-center text-sm">{{ meta.current_page }} / {{ meta.last_page }}</span>
      <button class="btn" :disabled="meta.current_page >= meta.last_page" @click="go(meta.current_page + 1)">Suivant</button>
    </div>
  </div>
</template>
