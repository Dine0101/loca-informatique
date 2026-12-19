<script setup>
import { ref, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const signup = ref(false)
const f = reactive({ name: '', email: '', password: '', password_confirmation: '', phone: '' })
const error = ref('')

async function submit() {
  error.value = ''
  try {
    signup.value ? await auth.register(f) : await auth.login({ email: f.email, password: f.password })
    router.push(route.query.redirect || '/')
  } catch (e) {
    error.value = Object.values(e.response?.data?.errors || {})[0]?.[0] || 'Connexion impossible.'
  }
}
</script>

<template>
  <div class="mx-auto max-w-md px-6 py-12">
    <h1 class="mb-6 text-2xl font-extrabold">{{ signup ? 'Créer un compte' : 'Connexion' }}</h1>
    <form class="space-y-4" @submit.prevent="submit">
      <input v-if="signup" v-model="f.name" class="input" placeholder="Nom complet" required />
      <input v-model="f.email" type="email" class="input" placeholder="E-mail" required />
      <input v-if="signup" v-model="f.phone" class="input" placeholder="Téléphone (facultatif)" />
      <input v-model="f.password" type="password" class="input" placeholder="Mot de passe (8 caractères min.)" required />
      <input v-if="signup" v-model="f.password_confirmation" type="password" class="input" placeholder="Confirmer le mot de passe" required />
      <p v-if="error" role="alert" class="text-sm text-red-600">{{ error }}</p>
      <button class="btn w-full">{{ signup ? "S'inscrire" : 'Se connecter' }}</button>
    </form>
    <button class="mt-4 text-sm underline" @click="signup = !signup">{{ signup ? 'Déjà un compte ? Connexion' : 'Pas de compte ? Inscription' }}</button>
  </div>
</template>
