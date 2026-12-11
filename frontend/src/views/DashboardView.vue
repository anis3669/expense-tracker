<script setup>
import { computed, onMounted, watch } from 'vue'
import { Doughnut, Bar } from 'vue-chartjs'
import { Chart as ChartJS, ArcElement, BarElement, CategoryScale, LinearScale, Tooltip, Legend } from 'chart.js'
import StatCard from '../components/StatCard.vue'
import { useDashboardStore } from '../stores/dashboard'
import { formatMoney, formatDate } from '../utils/format'

ChartJS.register(ArcElement, BarElement, CategoryScale, LinearScale, Tooltip, Legend)

const store = useDashboardStore()
onMounted(store.fetch)
watch(() => store.month, store.fetch)

const d = computed(() => store.data)

const doughnut = computed(() => ({
  labels: d.value.by_category.map((c) => c.name),
  datasets: [{ data: d.value.by_category.map((c) => c.total), backgroundColor: d.value.by_category.map((c) => c.color), borderWidth: 0 }],
}))
const bar = computed(() => ({
  labels: d.value.trend.map((t) => t.label),
  datasets: [
    { label: 'Income', data: d.value.trend.map((t) => t.income), backgroundColor: '#10b981', borderRadius: 4 },
    { label: 'Expenses', data: d.value.trend.map((t) => t.expense), backgroundColor: '#f43f5e', borderRadius: 4 },
  ],
}))
const chartOpts = { responsive: true, maintainAspectRatio: false }
const barColor = (p) => (p >= 100 ? 'bg-rose-500' : p >= 80 ? 'bg-amber-500' : 'bg-emerald-500')
</script>

<template>
  <div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-bold">Dashboard</h1>
      <input v-model="store.month" type="month" class="input !w-auto" aria-label="Month" />
    </div>

    <p v-if="!d" class="text-slate-500">Loading…</p>

    <template v-else>
      <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard label="Income" :value="formatMoney(d.income)" tone="green" />
        <StatCard label="Expenses" :value="formatMoney(d.expense)" tone="red" />
        <StatCard label="Balance" :value="formatMoney(d.balance)" :tone="d.balance >= 0 ? 'indigo' : 'red'" />
        <StatCard label="Savings rate" :value="d.savings_rate + '%'" />
      </div>

      <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <div class="card lg:col-span-3">
          <h2 class="mb-3 font-semibold">Income vs expenses (6 months)</h2>
          <div class="h-64"><Bar :data="bar" :options="chartOpts" /></div>
        </div>
        <div class="card lg:col-span-2">
          <h2 class="mb-3 font-semibold">Spending by category</h2>
          <div v-if="d.by_category.length" class="h-64"><Doughnut :data="doughnut" :options="{ ...chartOpts, plugins: { legend: { position: 'bottom' } } }" /></div>
          <p v-else class="py-16 text-center text-sm text-slate-500">No expenses this month.</p>
        </div>
      </div>

      <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card">
          <h2 class="mb-3 font-semibold">Budgets</h2>
          <ul v-if="d.budgets.length" class="space-y-4">
            <li v-for="b in d.budgets" :key="b.id">
              <div class="flex justify-between text-sm">
                <span class="font-medium">{{ b.category?.name }}</span>
                <span class="text-slate-500">{{ formatMoney(b.spent) }} / {{ formatMoney(b.amount) }}</span>
              </div>
              <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full" :class="barColor(b.percent)" :style="{ width: Math.min(b.percent, 100) + '%' }"></div>
              </div>
            </li>
          </ul>
          <p v-else class="text-sm text-slate-500">No budgets for this month. <RouterLink to="/app/budgets" class="text-indigo-600 hover:underline">Set one</RouterLink>.</p>
        </div>

        <div class="card">
          <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Recent transactions</h2>
            <RouterLink to="/app/transactions" class="text-sm text-indigo-600 hover:underline">View all</RouterLink>
          </div>
          <ul v-if="d.recent.length" class="divide-y divide-slate-100">
            <li v-for="t in d.recent" :key="t.id" class="flex items-center justify-between py-2.5 text-sm">
              <div class="flex items-center gap-3">
                <span class="h-2.5 w-2.5 rounded-full" :style="{ background: t.category?.color || '#9ca3af' }"></span>
                <div>
                  <p class="font-medium">{{ t.description || t.category?.name || 'Transaction' }}</p>
                  <p class="text-xs text-slate-500">{{ formatDate(t.date) }}</p>
                </div>
              </div>
              <span :class="t.type === 'income' ? 'text-emerald-600' : 'text-rose-600'" class="font-semibold">
                {{ t.type === 'income' ? '+' : '-' }}{{ formatMoney(t.amount) }}
              </span>
            </li>
          </ul>
          <p v-else class="text-sm text-slate-500">No transactions yet.</p>
        </div>
      </div>
    </template>
  </div>
</template>
