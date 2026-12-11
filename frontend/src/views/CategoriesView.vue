<script setup>
import { onMounted, reactive, ref } from 'vue'
import Modal from '../components/Modal.vue'
import { useCategoryStore } from '../stores/categories'
import { errorMessage } from '../api/http'

const store = useCategoryStore()
const open = ref(false)
const error = ref('')
const form = reactive({ id: null, name: '', type: 'expense', color: '#6366f1' })

onMounted(store.fetch)

function openForm(c = null, type = 'expense') {
  error.value = ''
  Object.assign(form, c ? { ...c } : { id: null, name: '', type, color: '#6366f1' })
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
async function remove(c) {
  if (confirm(`Delete "${c.name}"? Its transactions will become uncategorized.`)) await store.remove(c.id)
}
</script>

<template>
  <div>
    <h1 class="mb-6 text-2xl font-bold">Categories</h1>
    <div class="grid gap-6 md:grid-cols-2">
      <section v-for="group in [{ title: 'Expense', type: 'expense', list: store.expense }, { title: 'Income', type: 'income', list: store.income }]" :key="group.type" class="card">
        <div class="mb-3 flex items-center justify-between">
          <h2 class="font-semibold">{{ group.title }}</h2>
          <button class="btn-secondary !py-1" @click="openForm(null, group.type)">+ Add</button>
        </div>
        <ul class="divide-y divide-slate-100">
          <li v-for="c in group.list" :key="c.id" class="flex items-center justify-between py-2.5 text-sm">
            <span class="flex items-center gap-3"><span class="h-3 w-3 rounded-full" :style="{ background: c.color }"></span>{{ c.name }}</span>
            <span>
              <button class="text-indigo-600 hover:underline" @click="openForm(c)">Edit</button>
              <button class="ml-3 text-rose-600 hover:underline" @click="remove(c)">Delete</button>
            </span>
          </li>
          <li v-if="!group.list.length" class="py-4 text-sm text-slate-500">Nothing here yet.</li>
        </ul>
      </section>
    </div>

    <Modal :open="open" :title="form.id ? 'Edit category' : 'New category'" @close="open = false">
      <form class="space-y-4" @submit.prevent="submit">
        <div><label class="label">Name</label><input v-model="form.name" class="input" maxlength="60" required /></div>
        <div>
          <label class="label">Type</label>
          <select v-model="form.type" class="input" :disabled="!!form.id"><option value="expense">Expense</option><option value="income">Income</option></select>
        </div>
        <div><label class="label">Colour</label><input v-model="form.color" type="color" class="h-10 w-20 cursor-pointer rounded border border-slate-300" /></div>
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <div class="flex justify-end gap-2">
          <button type="button" class="btn-secondary" @click="open = false">Cancel</button>
          <button class="btn-primary">Save</button>
        </div>
      </form>
    </Modal>
  </div>
</template>
