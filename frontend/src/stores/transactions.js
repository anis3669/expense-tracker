import { defineStore } from 'pinia'
import { ref, reactive } from 'vue'
import http from '../api/http'

export const useTransactionStore = defineStore('transactions', () => {
  const items = ref([])
  const meta = ref({ current_page: 1, last_page: 1, total: 0 })
  const loading = ref(false)
  const filters = reactive({ search: '', type: '', category_id: '', from: '', to: '', page: 1 })

  const params = () => Object.fromEntries(Object.entries(filters).filter(([, v]) => v !== '' && v !== null))

  async function fetch() {
    loading.value = true
    try {
      const { data } = await http.get('/transactions', { params: params() })
      items.value = data.data
      meta.value = { current_page: data.current_page, last_page: data.last_page, total: data.total }
    } finally {
      loading.value = false
    }
  }
  async function save(payload) {
    if (payload.id) await http.put(`/transactions/${payload.id}`, payload)
    else await http.post('/transactions', payload)
    await fetch()
  }
  async function remove(id) {
    await http.delete(`/transactions/${id}`)
    await fetch()
  }
  async function exportCsv() {
    const { page, ...rest } = params()
    const res = await http.get('/transactions/export', { params: rest, responseType: 'blob' })
    const url = URL.createObjectURL(res.data)
    const a = document.createElement('a')
    a.href = url
    a.download = 'transactions.csv'
    a.click()
    URL.revokeObjectURL(url)
  }

  return { items, meta, loading, filters, fetch, save, remove, exportCsv }
})
