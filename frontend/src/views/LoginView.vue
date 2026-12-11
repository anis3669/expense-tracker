<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { errorMessage } from '../api/http'

const auth = useAuthStore()
const router = useRouter()
const email = ref('')
const password = ref('')
const error = ref('')
const busy = ref(false)

async function submit(creds = { email: email.value, password: password.value }) {
  error.value = ''
  busy.value = true
  try {
    await auth.login(creds.email, creds.password)
    router.push('/app/dashboard')
  } catch (e) {
    error.value = errorMessage(e)
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center px-4">
    <div class="card w-full max-w-sm">
      <RouterLink to="/" class="text-xl font-bold text-indigo-600">💸 Spendly</RouterLink>
      <h1 class="mt-4 text-xl font-semibold">Welcome back</h1>
      <form class="mt-4 space-y-4" @submit.prevent="submit()">
        <div><label class="label" for="email">Email</label><input id="email" v-model="email" type="email" class="input" required autocomplete="email" /></div>
        <div><label class="label" for="pw">Password</label><input id="pw" v-model="password" type="password" class="input" required autocomplete="current-password" /></div>
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <button class="btn-primary w-full" :disabled="busy">{{ busy ? 'Signing in…' : 'Sign in' }}</button>
      </form>
      <button class="btn-secondary mt-3 w-full" :disabled="busy" @click="submit({ email: 'demo@example.com', password: 'password' })">
        Try the demo account
      </button>
      <p class="mt-4 text-center text-sm text-slate-500">
        No account? <RouterLink to="/register" class="text-indigo-600 hover:underline">Sign up</RouterLink>
      </p>
    </div>
  </div>
</template>
