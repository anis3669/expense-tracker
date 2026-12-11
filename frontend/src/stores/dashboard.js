import { defineStore } from 'pinia'
import { ref } from 'vue'
import http from '../api/http'
import { thisMonth } from '../utils/format'

export const useDashboardStore = defineStore('dashboard', () => {
  const data = ref(null)
  const month = ref(thisMonth())
  const loading = ref(false)

  async function fetch() {
    loading.value = true
    try {
      const res = await http.get('/dashboard', { params: { month: month.value } })
      data.value = res.data
    } finally {
      loading.value = false
    }
  }

  return { data, month, loading, fetch }
})
