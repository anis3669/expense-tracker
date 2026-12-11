import { defineStore } from 'pinia'
import { ref } from 'vue'
import http from '../api/http'
import { thisMonth } from '../utils/format'

export const useBudgetStore = defineStore('budgets', () => {
  const items = ref([])
  const month = ref(thisMonth())

  async function fetch() {
    const { data } = await http.get('/budgets', { params: { month: month.value } })
    items.value = data
  }
  async function save(payload) {
    await http.post('/budgets', { ...payload, month: month.value })
    await fetch()
  }
  async function remove(id) {
    await http.delete(`/budgets/${id}`)
    await fetch()
  }

  return { items, month, fetch, save, remove }
})
