import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

import LoginView     from '@/views/LoginView.vue'
import DashboardView from '@/views/DashboardView.vue'
import ItemsView     from '@/views/ItemsView.vue'
import BorrowView    from '@/views/BorrowView.vue'
import ReturnView    from '@/views/ReturnView.vue'
import HistoryView   from '@/views/HistoryView.vue'
import AdminView     from '@/views/AdminView.vue'
import RegisterPage from '@/views/RegisterPage.vue'
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/login',   component: LoginView,     meta: { public: true } },
    { path: '/',        component: DashboardView, meta: { requiresAuth: true } },
    { path: '/items',   component: ItemsView,     meta: { requiresAuth: true } },
    { path: '/borrow',  component: BorrowView,    meta: { requiresAuth: true } },
    { path: '/return',  component: ReturnView,    meta: { requiresAuth: true } },
    { path: '/history', component: HistoryView,   meta: { requiresAuth: true } },
    { path: '/admin',   component: AdminView,     meta: { requiresAuth: true, requiresAdmin: true } },
    
  ],
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (!to.meta.public && !auth.isLoggedIn) return '/login'
  if (to.meta.requiresAdmin && !auth.isAdmin)  return '/'
  if (to.path === '/login' && auth.isLoggedIn)  return '/'
})

export default router