<script setup>
import { onMounted, reactive, ref, watch } from 'vue'
import Modal from '../components/Modal.vue'
import { useBudgetStore } from '../stores/budgets'
import { useCategoryStore } from '../stores/categories'
import { errorMessage } from '../api/http'
import { formatMoney } from '../utils/format'

const store = useBudgetStore()
const cats = useCategoryStore()
const open = ref(false)
const error = ref('')
const form = reactive({ category_id: '', amount: '' })

onMounted(() => { cats.fetch(); store.fetch() })
watch(() => store.month, store.fetch)

const barColor = (p) => (p >= 100 ? 'bg-rose-500' : p >= 80 ? 'bg-amber-500' : 'bg-emerald-500')

function openForm() {
  error.value = ''
  Object.assign(form, { category_id: '', amount: '' })
  open.value = true
}
async function submit() {
  error.value = ''
  try {
    await store.save({ ...form })
    open.value = false
  } catch (e) {
    error.value = errorMessage(e)
  }
}
</script>

<template>
  <div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-bold">Budgets</h1>
      <div class="flex gap-2">
        <input v-model="store.month" type="month" class="input !w-auto" aria-label="Month" />
        <button class="btn-primary" @click="openForm">+ Set budget</button>
      </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
      <div v-for="b in store.items" :key="b.id" class="card">
        <div class="flex items-start justify-between">
          <div class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" :style="{ background: b.category?.color }"></span><h2 class="font-semibold">{{ b.category?.name }}</h2></div>
          <button class="text-sm text-rose-600 hover:underline" @click="store.remove(b.id)">Remove</button>
        </div>
        <p class="mt-3 text-sm text-slate-600">
          <span class="font-semibold text-slate-900">{{ formatMoney(b.spent) }}</span> of {{ formatMoney(b.amount) }}
          <span v-if="b.percent >= 100" class="ml-2 font-medium text-rose-600">Over budget by {{ formatMoney(b.spent - b.amount) }}</span>
          <span v-else class="ml-2 text-slate-500">{{ formatMoney(b.amount - b.spent) }} left</span>
        </p>
        <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
          <div class="h-full rounded-full" :class="barColor(b.percent)" :style="{ width: Math.min(b.percent, 100) + '%' }"></div>
        </div>
      </div>
      <p v-if="!store.items.length" class="text-slate-500">No budgets for this month yet.</p>
    </div>

    <Modal :open="open" title="Set a monthly budget" @close="open = false">
      <form class="space-y-4" @submit.prevent="submit">
        <div>
          <label class="label">Expense category</label>
          <select v-model="form.category_id" class="input" required>
            <option value="" disabled>Choose…</option>
            <option v-for="c in cats.expense" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>
        <div><label class="label">Monthly limit</label><input v-model="form.amount" type="number" step="0.01" min="0.01" class="input" required /></div>
        <p class="text-xs text-slate-500">Saving a budget for a category that already has one updates it.</p>
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <div class="flex justify-end gap-2">
          <button type="button" class="btn-secondary" @click="open = false">Cancel</button>
          <button class="btn-primary">Save</button>
        </div>
      </form>
    </Modal>
  </div>
</template>
