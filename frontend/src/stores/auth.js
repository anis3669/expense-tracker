import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import http from '../api/http'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token'))
  const user = ref(null)
  const isLoggedIn = computed(() => !!token.value)

  function setSession(data) {
    token.value = data.token
    user.value = data.user
    localStorage.setItem('token', data.token)
  }

  async function login(email, password) {
    const { data } = await http.post('/login', { email, password })
    setSession(data)
  }

  async function register(form) {
    const { data } = await http.post('/register', form)
    setSession(data)
  }

  async function fetchMe() {
    const { data } = await http.get('/me')
    user.value = data
  }

  async function logout() {
    try { await http.post('/logout') } catch { /* token may already be invalid */ }
    token.value = null
    user.value = null
    localStorage.removeItem('token')
  }

  return { token, user, isLoggedIn, login, register, fetchMe, logout }
})
