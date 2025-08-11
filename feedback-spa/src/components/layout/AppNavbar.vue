<template>
  <nav class="navbar navbar-expand-lg bg-light border-bottom">
    <div class="container">
      <router-link class="navbar-brand fw-semibold" to="/">Feedback</router-link>

      <div class="ms-auto d-flex gap-2 align-items-center">
        <router-link class="btn btn-outline-secondary btn-sm" to="/feedback">All</router-link>

        <router-link v-if="isAuthed" class="btn btn-primary btn-sm" to="/submit">
          Submit
        </router-link>

        <router-link v-if="isAuthed" to="/notifications" class="position-relative">
          <span class="me-1">🔔</span>
          <span v-if="notif.unread" class="badge bg-danger position-absolute top-0 start-100 translate-middle p-1">
            {{ notif.unread }}
          </span>
        </router-link>

        <template v-if="!isAuthed">
          <router-link class="btn btn-outline-primary btn-sm" to="/login">Login</router-link>
          <router-link class="btn btn-outline-dark btn-sm" to="/register">Register</router-link>
        </template>

        <template v-else>
          <span class="small me-2" v-if="auth.user">Hi, {{ auth.user.name }}</span>
          <button class="btn btn-outline-danger btn-sm" @click="handleLogout">Logout</button>
        </template>
      </div>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '../../stores/auth'
import { useNotifications } from '../../stores/notifications'

const auth = useAuth()
const notif = useNotifications()
const router = useRouter()

// reactive auth flag (no need to read localStorage directly here)
const isAuthed = computed(() => !!auth.user || !!auth.token)

// Hydrate user on first mount if we have a token but no user
onMounted(() => {
  if (!auth.user && auth.token) {
    auth.me().catch(() => {})
  }
})

// Load notifications when we become authed
watch(isAuthed, (now) => {
  if (now) notif.load().catch(() => {})
}, { immediate: true })

const handleLogout = async () => {
  await auth.logout()
  router.push('/')
}
</script>
