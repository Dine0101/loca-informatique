<script setup>
import { reactive, onMounted, ref } from 'vue'
import api from '../api'

const props = defineProps({ initial: { type: Object, default: () => ({}) } })
const emit = defineEmits(['search'])
const cats = ref([])
const f = reactive({ q: '', category: '', days: '', max_price: '', ...props.initial })

onMounted(async () => { cats.value = (await api.get('/categories')).data })
</script>

<template>
  <form class="grid gap-3 rounded-2xl bg-white p-4 shadow-lg ring-1 ring-slate-100 md:grid-cols-5" @submit.prevent="emit('search', { ...f })">
    <label class="text-xs font-semibold md:col-span-2">Rechercher un équipement
      <input v-model="f.q" class="input mt-1" placeholder="Ex. portable, écran 27&quot;" />
    </label>
    <label class="text-xs font-semibold">Catégorie
      <select v-model="f.category" class="input mt-1">
        <option value="">Toutes</option>
        <option v-for="c in cats" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
    </label>
    <label class="text-xs font-semibold">Durée (jours)
      <input v-model="f.days" type="number" min="1" class="input mt-1" placeholder="3" />
    </label>
    <label class="text-xs font-semibold">Budget max / jour (€)
      <input v-model="f.max_price" type="number" min="0" class="input mt-1" placeholder="20" />
    </label>
    <button class="btn md:col-span-5 md:justify-self-end">Rechercher</button>
  </form>
</template>
