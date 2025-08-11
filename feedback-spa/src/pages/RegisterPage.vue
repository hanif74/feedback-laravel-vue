<template>
  <div class="container py-4" style="max-width:520px">
    <h3 class="mb-3">Register</h3>
    <form @submit.prevent="submit">
      <input v-model="name" class="form-control mb-2" placeholder="Name" required />
      <input v-model="username" class="form-control mb-2" placeholder="Username (for @mentions)" />
      <input v-model="email" class="form-control mb-2" type="email" placeholder="Email" required />
      <input v-model="password" class="form-control mb-2" type="password" placeholder="Password" required />
      <input v-model="password_confirmation" class="form-control mb-3" type="password" placeholder="Confirm Password" required />
      <button class="btn btn-primary w-100">Create account</button>
    </form>
    <p class="text-danger mt-2" v-if="error">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuth } from '../stores/auth'

const auth = useAuth()
const name = ref<string>(''), username = ref<string>(''), email = ref<string>(''), password = ref<string>(''), password_confirmation = ref<string>(''), error = ref<string>('')

const submit = async () => {
  try {
    await auth.register({
      name: name.value,
      username: username.value || null,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    })
    history.back()
  } catch {
    error.value = 'Registration failed'
  }
}
</script>
