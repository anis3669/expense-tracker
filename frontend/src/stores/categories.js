import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import http from '../api/http'

export const useCategoryStore = defineStore('categories', () => {
  const items = ref([])
  const income = computed(() => items.value.filter((c) => c.type === 'income'))
  const expense = computed(() => items.value.filter((c) => c.type === 'expense'))

  async function fetch() {
    const { data } = await http.get('/categories')
    items.value = data
  }
  async function save(payload) {
    if (payload.id) await http.put(`/categories/${payload.id}`, payload)
    else await http.post('/categories', payload)
    await fetch()
  }
  async function remove(id) {
    await http.delete(`/categories/${id}`)
    await fetch()
  }

  return { items, income, expense, fetch, save, remove }
})
