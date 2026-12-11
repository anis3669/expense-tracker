<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import Modal from '../components/Modal.vue'
import { useTransactionStore } from '../stores/transactions'
import { useCategoryStore } from '../stores/categories'
import { errorMessage } from '../api/http'
import { formatMoney, formatDate, today } from '../utils/format'

const store = useTransactionStore()
const cats = useCategoryStore()

const open = ref(false)
const error = ref('')
const form = reactive({})

const blank = () => ({ id: null, type: 'expense', category_id: '', amount: '', description: '', date: today() })
const formCategories = computed(() => (form.type === 'income' ? cats.income : cats.expense))

onMounted(() => { cats.fetch(); store.fetch() })

// refetch when any filter changes; reset to page 1 unless the page itself changed
let timer
watch(() => ({ ...store.filters }), (n, o) => {
  if (n.page === o.page && n.page !== 1) store.filters.page = 1
  clearTimeout(timer)
  timer = setTimeout(store.fetch, 250)
})

function openForm(t = null) {
  error.value = ''
  Object.assign(form, t ? { ...t, category_id: t.category_id ?? '', amount: Number(t.amount) } : blank())
  open.value = true
}
async function submit() {
  error.value = ''
  try {
    await store.save({ ...form, category_id: form.category_id || null })
    open.value = false
  } catch (e) {
    error.value = errorMessage(e)
  }
}
async function remove(t) {
  if (confirm('Delete this transaction?')) await store.remove(t.id)
}
function clearFilters() {
  Object.assign(store.filters, { search: '', type: '', category_id: '', from: '', to: '', page: 1 })
}
</script>

<template>
  <div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-bold">Transactions</h1>
      <div class="flex gap-2">
        <button class="btn-secondary" @click="store.exportCsv()">⬇ Export CSV</button>
        <button class="btn-primary" @click="openForm()">+ Add transaction</button>
      </div>
    </div>

    <div class="card mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
      <input v-model="store.filters.search" class="input lg:col-span-2" placeholder="Search description…" />
      <select v-model="store.filters.type" class="input">
        <option value="">All types</option><option value="income">Income</option><option value="expense">Expense</option>
      </select>
      <select v-model="store.filters.category_id" class="input">
        <option value="">All categories</option>
        <option v-for="c in cats.items" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
      <input v-model="store.filters.from" type="date" class="input" aria-label="From date" />
      <input v-model="store.filters.to" type="date" class="input" aria-label="To date" />
      <button class="btn-secondary sm:col-span-2 lg:col-span-6 lg:justify-self-end" @click="clearFilters">Clear filters</button>
    </div>

    <div class="card !p-0 overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
          <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Description</th><th class="px-4 py-3">Category</th><th class="px-4 py-3 text-right">Amount</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="t in store.items" :key="t.id" class="hover:bg-slate-50">
            <td class="whitespace-nowrap px-4 py-3">{{ formatDate(t.date) }}</td>
            <td class="px-4 py-3">{{ t.description || '—' }}</td>
            <td class="px-4 py-3">
              <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" :style="{ background: t.category?.color || '#9ca3af' }"></span>{{ t.category?.name || 'Uncategorized' }}</span>
            </td>
            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold" :class="t.type === 'income' ? 'text-emerald-600' : 'text-rose-600'">
              {{ t.type === 'income' ? '+' : '-' }}{{ formatMoney(t.amount) }}
            </td>
            <td class="whitespace-nowrap px-4 py-3 text-right">
              <button class="text-indigo-600 hover:underline" @click="openForm(t)">Edit</button>
              <button class="ml-3 text-rose-600 hover:underline" @click="remove(t)">Delete</button>
            </td>
          </tr>
          <tr v-if="!store.items.length">
            <td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ store.loading ? 'Loading…' : 'No transactions found.' }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
      <span>{{ store.meta.total }} transactions</span>
      <div class="flex items-center gap-2">
        <button class="btn-secondary" :disabled="store.filters.page <= 1" @click="store.filters.page--">Previous</button>
        <span>Page {{ store.meta.current_page }} of {{ store.meta.last_page }}</span>
        <button class="btn-secondary" :disabled="store.filters.page >= store.meta.last_page" @click="store.filters.page++">Next</button>
      </div>
    </div>

    <Modal :open="open" :title="form.id ? 'Edit transaction' : 'New transaction'" @close="open = false">
      <form class="space-y-4" @submit.prevent="submit">
        <div class="grid grid-cols-2 gap-2">
          <button type="button" class="btn" :class="form.type === 'expense' ? 'bg-rose-600 text-white' : 'border border-slate-300'" @click="form.type = 'expense'; form.category_id = ''">Expense</button>
          <button type="button" class="btn" :class="form.type === 'income' ? 'bg-emerald-600 text-white' : 'border border-slate-300'" @click="form.type = 'income'; form.category_id = ''">Income</button>
        </div>
        <div><label class="label">Amount</label><input v-model="form.amount" type="number" step="0.01" min="0.01" class="input" required /></div>
        <div>
          <label class="label">Category</label>
          <select v-model="form.category_id" class="input">
            <option value="">Uncategorized</option>
            <option v-for="c in formCategories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>
        <div><label class="label">Description</label><input v-model="form.description" class="input" maxlength="255" /></div>
        <div><label class="label">Date</label><input v-model="form.date" type="date" class="input" required /></div>
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <div class="flex justify-end gap-2">
          <button type="button" class="btn-secondary" @click="open = false">Cancel</button>
          <button class="btn-primary">Save</button>
        </div>
      </form>
    </Modal>
  </div>
</template>
