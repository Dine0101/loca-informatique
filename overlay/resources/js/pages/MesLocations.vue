<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'

const rentals = ref([])
const loading = ref(true)
const labels = { pending: 'En attente', confirmed: 'Confirmée', returned: 'Rendue', cancelled: 'Annulée' }
const payLabels = { pending: 'Paiement en attente', paid: 'Payée' }
const eur = (n) => n.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })
const fr = (d) => new Date(d).toLocaleDateString('fr-FR')

async function load() { rentals.value = (await api.get('/rentals')).data; loading.value = false }
async function cancel(r) { await api.patch(`/rentals/${r.id}/cancel`); load() }
onMounted(load)
</script>

<template>
  <div class="mx-auto max-w-4xl px-6 py-10">
    <h1 class="mb-6 text-3xl font-extrabold">Mes locations</h1>
    <p v-if="loading" class="text-slate-500">Chargement…</p>
    <p v-else-if="!rentals.length" class="text-slate-500">Aucune location. <router-link to="/catalogue" class="underline">Parcourir le matériel</router-link></p>
    <ul v-else class="space-y-3">
      <li v-for="r in rentals" :key="r.id" class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-brand-soft p-4">
        <div>
          <strong>{{ r.equipment.name }}</strong> × {{ r.quantity }}
          <p class="text-sm text-slate-500">{{ fr(r.start_date) }} → {{ fr(r.end_date) }}</p>
        </div>
        <div class="text-right">
          <p class="font-bold">{{ eur(r.total_price) }}</p>
          <p class="text-sm">{{ labels[r.status] }}<span v-if="r.payment"> · {{ payLabels[r.payment.status] }}</span></p>
          <router-link v-if="r.status !== 'cancelled' && r.payment?.status !== 'paid'" :to="{ name: 'payment', params: { id: r.id } }" class="mr-3 text-sm font-semibold underline">Payer</router-link>
          <button v-if="r.status === 'pending'" class="text-sm text-red-600 underline" @click="cancel(r)">Annuler</button>
        </div>
      </li>
    </ul>
  </div>
</template>
