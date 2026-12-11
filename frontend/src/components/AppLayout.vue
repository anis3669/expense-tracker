<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const links = [
  { to: '/app/dashboard', label: 'Dashboard', icon: '📊' },
  { to: '/app/transactions', label: 'Transactions', icon: '💳' },
  { to: '/app/categories', label: 'Categories', icon: '🏷️' },
  { to: '/app/budgets', label: 'Budgets', icon: '🎯' },
]

async function logout() {
  await auth.logout()
  router.push('/')
}
</script>

<template>
  <div class="min-h-screen md:flex">
    <aside class="border-b border-slate-200 bg-white md:sticky md:top-0 md:flex md:h-screen md:w-60 md:flex-col md:border-b-0 md:border-r">
      <div class="flex items-center justify-between px-4 py-3 md:block md:px-5 md:py-5">
        <RouterLink to="/" class="text-xl font-bold text-indigo-600">💸 Spendly</RouterLink>
        <button class="text-sm text-slate-500 hover:text-slate-800 md:hidden" @click="logout">Log out</button>
      </div>
      <nav class="flex gap-1 overflow-x-auto px-2 pb-2 md:block md:space-y-1 md:px-3">
        <RouterLink
          v-for="l in links" :key="l.to" :to="l.to"
          class="flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100"
          active-class="!bg-indigo-50 !text-indigo-700"
        >
          <span>{{ l.icon }}</span>{{ l.label }}
        </RouterLink>
      </nav>
      <div class="hidden border-t border-slate-200 p-4 md:mt-auto md:block">
        <p class="truncate text-sm font-medium">{{ auth.user?.name }}</p>
        <p class="truncate text-xs text-slate-500">{{ auth.user?.email }}</p>
        <button class="mt-2 text-sm text-rose-600 hover:underline" @click="logout">Log out</button>
      </div>
    </aside>
    <main class="flex-1 p-4 md:p-8">
      <RouterView />
    </main>
  </div>
</template>
