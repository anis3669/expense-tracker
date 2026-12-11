import axios from 'axios'

const http = axios.create({
  baseURL: import.meta.env.VITE_API_URL || '/api',
  headers: { Accept: 'application/json' },
})

// attach the Sanctum token to every request
http.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// expired / invalid token -> back to login
http.interceptors.response.use(
  (res) => res,
  (error) => {
    const url = error.config?.url || ''
    if (error.response?.status === 401 && !url.includes('/login') && !url.includes('/register')) {
      localStorage.removeItem('token')
      if (location.pathname.startsWith('/app')) location.href = '/login'
    }
    return Promise.reject(error)
  },
)

/** Turns an axios error into a readable string (first validation error wins). */
export function errorMessage(error) {
  const data = error.response?.data
  if (data?.errors) return Object.values(data.errors).flat()[0]
  return data?.message || error.message || 'Something went wrong'
}

export default http
