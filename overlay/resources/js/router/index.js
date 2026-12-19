import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior: () => ({ top: 0 }),
  routes: [
    { path: '/', name: 'home', component: () => import('../pages/Home.vue') },
    { path: '/catalogue', name: 'catalogue', component: () => import('../pages/Catalogue.vue') },
    { path: '/materiel/:id', name: 'detail', component: () => import('../pages/EquipmentDetail.vue'), props: true },
    { path: '/paiement/:id', name: 'payment', component: () => import('../pages/Payment.vue'), props: true, meta: { auth: true } },
    { path: '/connexion', name: 'login', component: () => import('../pages/Auth.vue') },
    { path: '/mes-locations', name: 'rentals', component: () => import('../pages/MesLocations.vue'), meta: { auth: true } },
    { path: '/admin', name: 'admin', component: () => import('../pages/Admin.vue'), meta: { auth: true, admin: true } },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (to.meta.auth && !auth.token) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.admin) { await auth.fetchUser(); if (auth.user?.role !== 'admin') return '/' }
})
export default router
