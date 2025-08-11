<template>
  <div class="container py-4" style="max-width:420px">
    <h3 class="mb-3">Login</h3>
    <form @submit.prevent="submit">
      <input v-model="email" class="form-control mb-2" type="email" placeholder="Email" required />
      <input v-model="password" class="form-control mb-3" type="password" placeholder="Password" required />
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-danger mt-2" v-if="error">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuth } from '../stores/auth'

const auth = useAuth()
const email = ref<string>(''), password = ref<string>(''), error = ref<string>('')

const submit = async () => {
  try {
    await auth.login({ email: email.value, password: password.value })
    history.back()
  } catch (e: any) {
    error.value = e?.response?.data?.message ?? 'Login failed'
  }
}
</script>
