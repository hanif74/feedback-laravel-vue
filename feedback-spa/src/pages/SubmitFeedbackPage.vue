<template>
  <div class="container py-4" style="max-width:640px">
    <h3 class="mb-3">Submit Feedback</h3>
    <form @submit.prevent="submit">
      <input v-model="title" class="form-control mb-2" placeholder="Title" required />
      <select v-model="category" class="form-select mb-2" required>
        <option disabled value="">Category</option>
        <option value="bug">Bug</option>
        <option value="feature">Feature</option>
        <option value="improvement">Improvement</option>
        <option value="other">Other</option>
      </select>
      <textarea v-model="description" rows="6" class="form-control mb-3" placeholder="Description (Markdown supported)" required></textarea>
      <button class="btn btn-primary">Submit</button>
    </form>
    <p class="text-danger mt-2" v-if="error">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import api from '../api/axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const title = ref<string>(''), category = ref<string>(''), description = ref<string>(''), error = ref<string>('')

const submit = async () => {
  try {
    await api.post('/feedback', { title: title.value, category: category.value, description: description.value })
    router.push('/feedback')
  } catch {
    error.value = 'Could not submit feedback'
  }
}
</script>
