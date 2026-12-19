<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'

const props = defineProps({ id: String })
const router = useRouter()
const rental = ref(null)
const method = ref('card_demo')
const card = ref({ card_number: '', expiry: '', cvc: '' })
const error = ref('')
const result = ref(null)
const busy = ref(false)
const eur = (n) => Number(n).toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })
const reference = computed(() => 'LOC-' + String(props.id).padStart(6, '0'))

const methods = [
  { v: 'card_demo', t: 'Carte bancaire (mode démo)', d: 'Simulation : aucun débit réel.' },
  { v: 'transfer', t: 'Virement bancaire', d: 'La location est confirmée à réception du virement.' },
  { v: 'on_pickup', t: 'Paiement au retrait', d: 'Réglez sur place lors de la remise du matériel.' },
]

onMounted(async () => {
  rental.value = (await api.get('/rentals')).data.find((r) => String(r.id) === props.id)
  if (!rental.value) router.replace('/mes-locations')
  else if (rental.value.payment?.status === 'paid') router.replace('/mes-locations')
})

async function pay() {
  error.value = ''; busy.value = true
  try {
    const body = method.value === 'card_demo'
      ? { method: method.value, ...card.value, card_number: card.value.card_number.replace(/\s/g, '') }
      : { method: method.value }
    result.value = (await api.post(`/rentals/${props.id}/pay`, body)).data
    card.value = { card_number: '', expiry: '', cvc: '' }
  } catch (e) {
    error.value = e.response?.data?.message || Object.values(e.response?.data?.errors || {})[0]?.[0] || 'Paiement impossible.'
  } finally { busy.value = false }
}
</script>

<template>
  <div v-if="rental" class="mx-auto max-w-xl px-6 py-10">
    <h1 class="text-3xl font-extrabold">Paiement</h1>
    <p class="mt-2 text-slate-600">{{ rental.equipment.name }} × {{ rental.quantity }} · du {{ rental.start_date }} au {{ rental.end_date }}</p>
    <p class="mt-1 text-2xl font-bold">{{ eur(rental.total_price) }}</p>

    <div v-if="result" class="mt-6 rounded-2xl bg-brand-soft p-6" role="status">
      <template v-if="result.status === 'paid'">
        <h2 class="font-bold">Paiement enregistré</h2>
        <p class="text-sm">Carte se terminant par {{ result.card_last4 }}. Votre location est confirmée.</p>
      </template>
      <template v-else>
        <h2 class="font-bold">Demande enregistrée</h2>
        <p class="text-sm" v-if="result.method === 'transfer'">Effectuez un virement de {{ eur(result.amount) }} en indiquant la référence <strong>{{ result.reference }}</strong>. Coordonnées bancaires : à renseigner par l'administrateur.</p>
        <p class="text-sm" v-else>Réglez {{ eur(result.amount) }} au retrait. Référence : <strong>{{ result.reference }}</strong>.</p>
      </template>
      <router-link to="/mes-locations" class="btn mt-4">Voir mes locations</router-link>
    </div>

    <form v-else class="mt-6 space-y-4" @submit.prevent="pay">
      <fieldset class="space-y-2">
        <legend class="sr-only">Mode de paiement</legend>
        <label v-for="m in methods" :key="m.v" :class="['flex cursor-pointer gap-3 rounded-xl border p-3', method === m.v ? 'border-brand-accent bg-brand-soft' : 'border-slate-200']">
          <input v-model="method" type="radio" :value="m.v" class="mt-1" />
          <span><strong class="text-sm">{{ m.t }}</strong><br><span class="text-xs text-slate-500">{{ m.d }}</span></span>
        </label>
      </fieldset>
      <div v-if="method === 'card_demo'" class="space-y-3">
        <p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Mode démonstration : ne saisissez pas une vraie carte. Essayez 4242 4242 4242 4242, une date future, tout CVC.</p>
        <input v-model="card.card_number" class="input" inputmode="numeric" autocomplete="off" placeholder="Numéro de carte" required />
        <div class="grid grid-cols-2 gap-3">
          <input v-model="card.expiry" class="input" autocomplete="off" placeholder="MM/AA" required />
          <input v-model="card.cvc" class="input" inputmode="numeric" autocomplete="off" placeholder="CVC" required />
        </div>
      </div>
      <p v-if="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
      <button class="btn" :disabled="busy">{{ method === 'card_demo' ? 'Payer ' + eur(rental.total_price) : 'Confirmer' }}</button>
    </form>
  </div>
  <p v-else class="p-10 text-slate-500">Chargement…</p>
</template>
