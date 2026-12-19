<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../api'

const tab = ref('equipment')
const items = ref([])
const rentals = ref([])
const cats = ref([])
const status = ref('')
const error = ref('')
const editing = ref(null)
const photo = ref(null)
const fileKey = ref(0)
const payLabels = { pending: 'À encaisser', paid: 'Payé' }
const blank = () => ({ category_id: '', name: '', description: '', price_per_day: '', stock: 1, is_popular: false })
const form = reactive(blank())
const labels = { pending: 'En attente', confirmed: 'Confirmée', returned: 'Rendue', cancelled: 'Annulée' }
const eur = (n) => Number(n).toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })

async function loadEquipment() { items.value = (await api.get('/admin/equipment', { params: { page: 1 } })).data.data }
async function loadRentals() { rentals.value = (await api.get('/admin/rentals', { params: { status: status.value || undefined } })).data.data }

function edit(i) { editing.value = i.id; Object.assign(form, { ...i }) }
function reset() { editing.value = null; photo.value = null; fileKey.value++; Object.assign(form, blank()) }

async function save() {
  error.value = ''
  try {
    const fd = new FormData()
    for (const k of ['category_id', 'name', 'description', 'price_per_day', 'stock']) fd.append(k, form[k] ?? '')
    fd.append('is_popular', form.is_popular ? 1 : 0)
    if (photo.value) fd.append('photo', photo.value)
    if (editing.value) { fd.append('_method', 'PUT'); await api.post(`/admin/equipment/${editing.value}`, fd) }
    else await api.post('/admin/equipment', fd)
    reset(); loadEquipment()
  } catch (e) { error.value = Object.values(e.response?.data?.errors || {})[0]?.[0] || 'Erreur.' }
}
async function remove(i) {
  if (!window.confirm(`Supprimer « ${i.name} » ?`)) return
  await api.delete(`/admin/equipment/${i.id}`); loadEquipment()
}
async function markPaid(r) { await api.patch(`/admin/payments/${r.payment.id}/paid`); loadRentals() }
async function setStatus(r, s) { await api.patch(`/admin/rentals/${r.id}`, { status: s }); loadRentals() }

onMounted(async () => {
  cats.value = (await api.get('/categories')).data
  loadEquipment(); loadRentals()
})
</script>

<template>
  <div class="mx-auto max-w-6xl px-6 py-10">
    <h1 class="mb-6 text-3xl font-extrabold">Administration</h1>
    <div class="mb-6 flex gap-2" role="tablist">
      <button v-for="t in [['equipment','Équipements'],['rentals','Locations']]" :key="t[0]" role="tab" :aria-selected="tab === t[0]"
        :class="['rounded-full px-4 py-1.5 text-sm font-semibold', tab === t[0] ? 'bg-brand-dark text-white' : 'bg-brand-soft']" @click="tab = t[0]">{{ t[1] }}</button>
    </div>

    <div v-if="tab === 'equipment'" class="grid gap-8 lg:grid-cols-3">
      <form class="space-y-3 rounded-2xl bg-brand-soft p-5 lg:order-2" @submit.prevent="save">
        <h2 class="font-bold">{{ editing ? 'Modifier' : 'Ajouter' }} un équipement</h2>
        <select v-model="form.category_id" class="input" required><option value="" disabled>Catégorie</option><option v-for="c in cats" :key="c.id" :value="c.id">{{ c.name }}</option></select>
        <input v-model="form.name" class="input" placeholder="Nom" required />
        <textarea v-model="form.description" class="input" rows="3" placeholder="Description" />
        <div class="grid grid-cols-2 gap-3">
          <input v-model="form.price_per_day" type="number" step="0.01" min="0" class="input" placeholder="Prix / jour" required />
          <input v-model.number="form.stock" type="number" min="0" class="input" placeholder="Stock" required />
        </div>
        <label class="block text-xs font-semibold">Photo (JPG, PNG, WebP · 4 Mo max)
          <input :key="fileKey" type="file" accept="image/jpeg,image/png,image/webp" class="input mt-1" @change="photo = $event.target.files[0]" />
        </label>
        <label class="flex items-center gap-2 text-sm"><input v-model="form.is_popular" type="checkbox" /> Afficher dans « populaires »</label>
        <p v-if="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
        <div class="flex gap-2"><button class="btn">Enregistrer</button><button v-if="editing" type="button" class="text-sm underline" @click="reset">Annuler</button></div>
      </form>
      <div class="overflow-x-auto lg:col-span-2">
        <table class="w-full text-left text-sm">
          <thead><tr class="border-b"><th class="py-2">Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th /></tr></thead>
          <tbody>
            <tr v-for="i in items" :key="i.id" class="border-b">
              <td class="py-2 font-semibold"><img v-if="i.image_url" :src="i.image_url" :alt="i.name" class="mr-2 inline h-8 w-8 rounded object-cover" />{{ i.name }}</td><td>{{ i.category?.name }}</td><td>{{ eur(i.price_per_day) }}</td><td>{{ i.stock }}</td>
              <td class="space-x-3 text-right"><button class="underline" @click="edit(i)">Modifier</button><button class="text-red-600 underline" @click="remove(i)">Supprimer</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-else>
      <select v-model="status" class="input mb-4 max-w-xs" aria-label="Filtrer par statut" @change="loadRentals">
        <option value="">Tous les statuts</option><option v-for="(l, k) in labels" :key="k" :value="k">{{ l }}</option>
      </select>
      <p v-if="!rentals.length" class="text-slate-500">Aucune location pour ce filtre.</p>
      <div class="overflow-x-auto">
        <table v-if="rentals.length" class="w-full text-left text-sm">
          <thead><tr class="border-b"><th class="py-2">Client</th><th>Matériel</th><th>Période</th><th>Total</th><th>Paiement</th><th>Statut</th></tr></thead>
          <tbody>
            <tr v-for="r in rentals" :key="r.id" class="border-b">
              <td class="py-2">{{ r.user.name }}<br><span class="text-slate-500">{{ r.user.email }}</span></td>
              <td>{{ r.equipment.name }} × {{ r.quantity }}</td>
              <td>{{ r.start_date }} → {{ r.end_date }}</td><td>{{ eur(r.total_price) }}</td>
              <td>
                <span v-if="r.payment">{{ payLabels[r.payment.status] }} · {{ r.payment.method === 'card_demo' ? 'carte démo' : r.payment.method === 'transfer' ? 'virement' : 'au retrait' }}<br><span class="text-slate-500">{{ r.payment.reference }}</span></span>
                <span v-else class="text-slate-500">Aucun</span>
                <button v-if="r.payment?.status === 'pending'" class="ml-2 underline" @click="markPaid(r)">Marquer payé</button>
              </td>
              <td><select :value="r.status" class="input" :aria-label="`Statut location ${r.id}`" @change="setStatus(r, $event.target.value)"><option v-for="(l, k) in labels" :key="k" :value="k">{{ l }}</option></select></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
