<script setup>
import { computed } from 'vue'
const props = defineProps({ item: Object, days: { type: [Number, String], default: 0 } })
const kind = computed(() => props.item.category?.slug)
const total = computed(() => (props.days > 0 ? props.item.price_per_day * props.days : null))
const eur = (n) => n.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })
</script>

<template>
  <article class="flex flex-col rounded-2xl bg-brand-soft p-4">
    <div class="mb-4 flex h-40 items-center justify-center overflow-hidden rounded-xl bg-white">
      <img v-if="item.image_url" :src="item.image_url" :alt="item.name" loading="lazy" class="h-full w-full object-cover" />
      <svg v-else viewBox="0 0 120 80" class="h-24 w-32" role="img" :aria-label="item.name">
        <defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1d4ed8" /><stop offset="1" stop-color="#14e0c0" /></linearGradient></defs>
        <template v-if="kind === 'tablettes'">
          <rect x="30" y="6" width="60" height="68" rx="6" fill="#0b1445" /><rect x="35" y="12" width="50" height="56" rx="2" fill="url(#g)" />
        </template>
        <template v-else-if="kind === 'ecrans'">
          <rect x="12" y="6" width="96" height="54" rx="4" fill="#0b1445" /><rect x="16" y="10" width="88" height="46" rx="2" fill="url(#g)" /><rect x="52" y="60" width="16" height="10" fill="#94a3b8" /><rect x="40" y="70" width="40" height="4" rx="2" fill="#94a3b8" />
        </template>
        <template v-else-if="kind === 'accessoires'">
          <rect x="8" y="30" width="80" height="30" rx="5" fill="#0b1445" /><g fill="#14e0c0"><rect v-for="i in 8" :key="i" :x="12 + (i - 1) * 9.5" y="36" width="7" height="6" rx="1" /><rect x="22" y="46" width="52" height="7" rx="1" /></g><rect x="94" y="34" width="16" height="26" rx="8" fill="#1d4ed8" />
        </template>
        <template v-else>
          <rect x="22" y="8" width="76" height="48" rx="4" fill="#0b1445" /><rect x="26" y="12" width="68" height="40" rx="2" fill="url(#g)" /><path d="M8 62h104l-8 10H16z" fill="#94a3b8" />
        </template>
      </svg>
    </div>
    <h3 class="font-bold">{{ item.name }}</h3>
    <p class="text-sm text-slate-500">{{ item.category?.name }}</p>
    <p class="mt-2 text-sm"><strong>{{ eur(item.price_per_day) }}</strong> / jour
      <span v-if="total" class="text-slate-500"> · {{ eur(total) }} pour {{ days }} j</span>
    </p>
    <router-link :to="{ name: 'detail', params: { id: item.id }, query: days ? { days } : {} }" class="btn mt-4 self-start">Voir détails</router-link>
  </article>
</template>
