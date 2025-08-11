<template>
  <div class="container py-4">
    <h3 class="mb-3">Product Feedback</h3>

    <div class="mb-3">
      <select v-model="category" class="form-select" style="max-width:240px">
        <option value="">All categories</option>
        <option value="bug">Bug</option>
        <option value="feature">Feature</option>
        <option value="improvement">Improvement</option>
        <option value="other">Other</option>
      </select>
    </div>

    <div class="vstack gap-3">
      <div v-for="item in items" :key="item.id" class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <h5 class="mb-1">
              <router-link :to="`/feedback/${item.id}`">{{ item.title }}</router-link>
            </h5>
            <span class="badge bg-secondary text-capitalize">{{ item.category }}</span>
          </div>
          <small class="text-muted">by {{ item.user?.name }}</small>
        </div>
      </div>
      <div v-if="!items.length" class="text-muted">No feedback yet.</div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-outline-secondary btn-sm" :disabled="page===1" @click="prev">Prev</button>
      <button class="btn btn-outline-secondary btn-sm" :disabled="!next" @click="nextPage">Next</button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watchEffect } from 'vue'
import api from '../api/axios'
import type { Feedback, Paginated } from '../types/api'

const items = ref<Feedback[]>([])
const page = ref<number>(1)
const next = ref<boolean>(false)
const category = ref<string>('')

const load = async () => {
  const { data } = await api.get<Paginated<Feedback>>('/feedback', { params: { page: page.value, category: category.value || undefined } })
  items.value = data.data
  next.value = !!data.links?.next
}

const prev = async () => { if (page.value > 1) { page.value--; await load() } }
const nextPage = async () => { if (next.value) { page.value++; await load() } }

watchEffect(load)
</script>
