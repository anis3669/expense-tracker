import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior: (to) => (to.hash ? { el: to.hash, behavior: 'smooth' } : { top: 0 }),
  routes: [
    { path: '/', name: 'home', component: () => import('../views/LandingView.vue') },
    { path: '/login', name: 'login', component: () => import('../views/LoginView.vue'), meta: { guest: true } },
    { path: '/register', name: 'register', component: () => import('../views/RegisterView.vue'), meta: { guest: true } },
    {
      path: '/app',
      component: () => import('../components/AppLayout.vue'),
      meta: { auth: true },
      children: [
        { path: '', redirect: { name: 'dashboard' } },
        { path: 'dashboard', name: 'dashboard', component: () => import('../views/DashboardView.vue') },
        { path: 'transactions', name: 'transactions', component: () => import('../views/TransactionsView.vue') },
        { path: 'categories', name: 'categories', component: () => import('../views/CategoriesView.vue') },
        { path: 'budgets', name: 'budgets', component: () => import('../views/BudgetsView.vue') },
      ],
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (to.meta.auth) {
    if (!auth.isLoggedIn) return { name: 'login' }
    if (!auth.user) {
      try { await auth.fetchMe() } catch { await auth.logout(); return { name: 'login' } }
    }
  }
  if (to.meta.guest && auth.isLoggedIn) return { name: 'dashboard' }
})

export default router
