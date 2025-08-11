<script setup lang="ts">
import { RouterView } from 'vue-router'
import AppNavbar from "@/components/layout/AppNavbar.vue";
</script>

<template>
  <div id="app">
    <AppNavbar />

    <main class="container py-4">
      <RouterView />
    </main>

    <footer class="border-top py-3">
      <div class="container text-center text-muted small">Product Feedback · POC</div>
    </footer>
  </div>
</template>

<style scoped>
#app { min-height: 100vh; display: flex; flex-direction: column; }
main { flex: 1; }
</style>
