<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const open = ref(false)
const links = [
  { to: '/', label: 'Accueil' },
  { to: '/catalogue', label: 'Matériel' },
  { to: '/#comment', label: 'Comment ça marche' },
  { to: '/#contact', label: 'Contact' },
]
async function logout() { await auth.logout(); router.push('/') }
</script>

<template>
  <header class="bg-brand-dark text-white">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
      <router-link to="/" class="text-lg font-extrabold tracking-tight">
        <span class="text-brand-accent">&lt;/</span> Loc'Informatique
      </router-link>
      <button class="md:hidden" aria-label="Menu" @click="open = !open">☰</button>
      <div :class="[open ? 'flex' : 'hidden', 'absolute left-0 right-0 top-14 z-10 flex-col gap-3 bg-brand-dark px-6 pb-4 md:static md:flex md:flex-row md:items-center md:gap-6 md:p-0']">
        <router-link v-for="l in links" :key="l.to" :to="l.to" class="text-sm text-white/80 hover:text-white" @click="open = false">{{ l.label }}</router-link>
        <template v-if="auth.token">
          <router-link v-if="auth.user?.role === 'admin'" to="/admin" class="text-sm text-white/80 hover:text-white">Admin</router-link>
          <router-link to="/mes-locations" class="text-sm text-white/80 hover:text-white">Mes locations</router-link>
          <button class="btn" @click="logout">Déconnexion</button>
        </template>
        <router-link v-else to="/connexion" class="btn">Connexion</router-link>
      </div>
    </nav>
  </header>
</template>
