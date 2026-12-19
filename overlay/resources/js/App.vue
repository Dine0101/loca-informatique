<script setup>
import { onMounted } from 'vue'
import Navbar from './components/Navbar.vue'
import { useAuthStore } from './stores/auth'

onMounted(() => useAuthStore().fetchUser())
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Navbar />
    <main class="flex-1"><router-view /></main>
    <footer class="bg-brand-dark px-6 py-6 text-center text-sm text-white/60">
      © {{ new Date().getFullYear() }} Loc'Informatique
    </footer>
  </div>
</template>
