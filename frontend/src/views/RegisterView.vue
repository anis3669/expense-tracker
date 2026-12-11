<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { errorMessage } from '../api/http'

const auth = useAuthStore()
const router = useRouter()
const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const error = ref('')
const busy = ref(false)

async function submit() {
  error.value = ''
  busy.value = true
  try {
    await auth.register(form)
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
      <h1 class="mt-4 text-xl font-semibold">Create your account</h1>
      <form class="mt-4 space-y-4" @submit.prevent="submit">
        <div><label class="label" for="name">Name</label><input id="name" v-model="form.name" class="input" required /></div>
        <div><label class="label" for="email">Email</label><input id="email" v-model="form.email" type="email" class="input" required /></div>
        <div><label class="label" for="pw">Password (min 8 characters)</label><input id="pw" v-model="form.password" type="password" class="input" required minlength="8" autocomplete="new-password" /></div>
        <div><label class="label" for="pw2">Confirm password</label><input id="pw2" v-model="form.password_confirmation" type="password" class="input" required autocomplete="new-password" /></div>
        <p v-if="error" class="text-sm text-rose-600">{{ error }}</p>
        <button class="btn-primary w-full" :disabled="busy">{{ busy ? 'Creating…' : 'Create account' }}</button>
      </form>
      <p class="mt-4 text-center text-sm text-slate-500">
        Already registered? <RouterLink to="/login" class="text-indigo-600 hover:underline">Sign in</RouterLink>
      </p>
    </div>
  </div>
</template>
