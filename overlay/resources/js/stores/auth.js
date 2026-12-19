import { defineStore } from 'pinia'
import api from '../api'

export const useAuthStore = defineStore('auth', {
  state: () => ({ user: null, token: localStorage.getItem('token') }),
  actions: {
    setSession({ user, token }) {
      this.user = user
      this.token = token
      localStorage.setItem('token', token)
    },
    async login(payload) { this.setSession((await api.post('/login', payload)).data) },
    async register(payload) { this.setSession((await api.post('/register', payload)).data) },
    async fetchUser() {
      if (!this.token || this.user) return
      try { this.user = (await api.get('/user')).data } catch { this.clear() }
    },
    async logout() {
      try { await api.post('/logout') } catch {}
      this.clear()
    },
    clear() {
      this.user = null
      this.token = null
      localStorage.removeItem('token')
    },
  },
})
