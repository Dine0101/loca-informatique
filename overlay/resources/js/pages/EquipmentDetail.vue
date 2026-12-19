<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'
import { useAuthStore } from '../stores/auth'

const props = defineProps({ id: String })
const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const item = ref(null)
const form = ref({ start_date: '', end_date: '', quantity: 1 })
const error = ref('')
const ok = ref(false)
const eur = (n) => n.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })

onMounted(async () => {
  item.value = (await api.get(`/equipment/${props.id}`)).data
  const today = new Date()
  const d = Number(route.query.days) || 1
  const end = new Date(today.getTime() + (d - 1) * 864e5)
  form.value.start_date = today.toISOString().slice(0, 10)
  form.value.end_date = end.toISOString().slice(0, 10)
})

const days = computed(() => {
  const a = new Date(form.value.start_date), b = new Date(form.value.end_date)
  const n = Math.round((b - a) / 864e5) + 1
  return Number.isFinite(n) && n > 0 ? n : 0
})
const total = computed(() => (item.value ? days.value * item.value.price_per_day * form.value.quantity : 0))

async function submit() {
  error.value = ''
  if (!auth.token) return router.push({ name: 'login', query: { redirect: route.fullPath } })
  try {
    const { data } = await api.post('/rentals', { equipment_id: item.value.id, ...form.value })
    ok.value = true
    router.push({ name: 'payment', params: { id: data.id } })
  } catch (e) {
    error.value = e.response?.data?.message || Object.values(e.response?.data?.errors || {})[0]?.[0] || 'Erreur inattendue.'
  }
}
</script>

<template>
  <div v-if="item" class="mx-auto grid max-w-5xl gap-10 px-6 py-10 md:grid-cols-2">
    <div>
      <router-link to="/catalogue" class="text-sm text-slate-500">← Retour au catalogue</router-link>
      <img v-if="item.image_url" :src="item.image_url" :alt="item.name" class="mt-3 max-h-80 w-full rounded-2xl object-cover" />
      <h1 class="mt-3 text-3xl font-extrabold">{{ item.name }}</h1>
      <p class="text-slate-500">{{ item.category?.name }} · {{ item.stock }} en stock</p>
      <p class="mt-4">{{ item.description }}</p>
      <p class="mt-4 text-2xl font-bold">{{ eur(item.price_per_day) }} <span class="text-sm font-normal">/ jour</span></p>
    </div>
    <form class="space-y-4 rounded-2xl bg-brand-soft p-6" @submit.prevent="submit">
      <h2 class="text-lg font-bold">Réserver</h2>
      <label class="block text-xs font-semibold">Du <input v-model="form.start_date" type="date" class="input mt-1" required /></label>
      <label class="block text-xs font-semibold">Au <input v-model="form.end_date" type="date" :min="form.start_date" class="input mt-1" required /></label>
      <label class="block text-xs font-semibold">Quantité <input v-model.number="form.quantity" type="number" min="1" :max="item.stock" class="input mt-1" /></label>
      <p class="text-sm">{{ days }} jour(s) — <strong>Total : {{ eur(total) }}</strong></p>
      <p v-if="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
      <p v-if="ok" class="text-sm text-emerald-700">Réservation créée, passage au paiement…</p>
      <button class="btn" :disabled="!days">{{ auth.token ? 'Réserver' : 'Se connecter pour réserver' }}</button>
    </form>
  </div>
  <p v-else class="p-10 text-slate-500">Chargement…</p>
</template>
