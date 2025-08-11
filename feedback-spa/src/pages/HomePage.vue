<template>
  <div class="home">
    <!-- Hero -->
    <section class="hero py-5 py-lg-6">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-6 text-center text-lg-start">
            <span class="badge bg-primary-subtle text-primary mb-2">Product Feedback</span>
            <h1 class="display-6 fw-semibold mb-2">Shape the roadmap with your voice</h1>
            <p class="text-muted lead mb-4">
              Submit ideas, report bugs, and discuss improvements with the team and community.
            </p>

            <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
              <router-link class="btn btn-primary btn-lg px-4" to="/feedback">
                Browse Feedback
              </router-link>
              <router-link
                v-if="isAuthed"
                class="btn btn-outline-secondary btn-lg px-4"
                to="/submit"
              >
                Submit Feedback
              </router-link>
              <router-link
                v-else
                class="btn btn-outline-secondary btn-lg px-4"
                to="/login"
              >
                Sign in to Submit
              </router-link>
            </div>
          </div>

          <div class="col-lg-6">
            <!-- Inline SVG illustration (no assets needed) -->
            <div class="illustration mx-auto">
              <svg viewBox="0 0 680 420" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Feedback illustration">
                <defs>
                  <linearGradient id="grad" x1="0" x2="1" y1="0" y2="1">
                    <stop offset="0%" stop-color="#e8f0ff"/>
                    <stop offset="100%" stop-color="#f4f8ff"/>
                  </linearGradient>
                  <linearGradient id="chip" x1="0" x2="1">
                    <stop offset="0%" stop-color="#4f8cff"/>
                    <stop offset="100%" stop-color="#7aa7ff"/>
                  </linearGradient>
                </defs>
                <rect x="0" y="0" width="680" height="420" rx="24" fill="url(#grad)"/>
                <!-- Card -->
                <rect x="120" y="70" width="440" height="280" rx="16" fill="#fff" stroke="#e9edf5"/>
                <rect x="140" y="100" width="200" height="18" rx="9" fill="#e9edf5"/>
                <rect x="140" y="130" width="400" height="12" rx="6" fill="#eef2f9"/>
                <rect x="140" y="150" width="320" height="12" rx="6" fill="#eef2f9"/>
                <rect x="140" y="170" width="280" height="12" rx="6" fill="#eef2f9"/>
                <!-- Chips -->
                <rect x="140" y="210" width="84" height="26" rx="13" fill="url(#chip)"/>
                <rect x="232" y="210" width="104" height="26" rx="13" fill="#f0f4ff"/>
                <rect x="344" y="210" width="92" height="26" rx="13" fill="#f0f4ff"/>
                <!-- Comments -->
                <circle cx="160" cy="270" r="14" fill="#e9edf5"/>
                <rect x="182" y="260" width="140" height="10" rx="5" fill="#eef2f9"/>
                <rect x="182" y="276" width="220" height="10" rx="5" fill="#eef2f9"/>
                <circle cx="160" cy="318" r="14" fill="#e9edf5"/>
                <rect x="182" y="308" width="170" height="10" rx="5" fill="#eef2f9"/>
                <rect x="182" y="324" width="200" height="10" rx="5" fill="#eef2f9"/>
                <!-- Accent blob -->
                <ellipse cx="560" cy="72" rx="48" ry="20" fill="#e8f0ff"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="py-5">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 shadow-sm feature-card">
              <div class="card-body">
                <div class="icon">🐞</div>
                <h5 class="card-title">Report Bugs</h5>
                <p class="text-muted mb-0">Log issues with steps to reproduce and help us squash them fast.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 shadow-sm feature-card">
              <div class="card-body">
                <div class="icon">✨</div>
                <h5 class="card-title">Request Features</h5>
                <p class="text-muted mb-0">Share ideas that would make your workflow smoother and smarter.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100 shadow-sm feature-card">
              <div class="card-body">
                <div class="icon">🛠️</div>
                <h5 class="card-title">Suggest Improvements</h5>
                <p class="text-muted mb-0">Small tweaks, big wins—help us refine the experience.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-4">
          <router-link class="btn btn-outline-primary px-4" to="/feedback">Explore all feedback</router-link>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-5 py-lg-6 cta">
      <div class="container text-center">
        <h4 class="fw-semibold mb-2">Got an idea right now?</h4>
        <p class="text-muted mb-4">We’re listening. Your feedback directly shapes our roadmap.</p>
        <router-link
          v-if="isAuthed"
          class="btn btn-primary btn-lg px-4"
          to="/submit"
        >Submit Feedback</router-link>
        <router-link
          v-else
          class="btn btn-primary btn-lg px-4"
          to="/login"
        >Sign in to Submit</router-link>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useAuth } from '../stores/auth'

const auth = useAuth()
const isAuthed = computed(() => !!auth.user || !!auth.token)
</script>

<style scoped>
/* Hero styling */
.hero {
  background: radial-gradient(1200px 400px at 20% -20%, #eef4ff 0%, transparent 70%),
  radial-gradient(900px 300px at 100% 0%, #f5f8ff 0%, transparent 70%),
  linear-gradient(0deg, #ffffff, #ffffff);
}
.hero .badge {
  font-weight: 600;
}
.illustration {
  max-width: 680px;
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 .5rem 1rem rgba(16,24,40,.06);
}

/* Feature cards */
.feature-card .icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: #f3f6ff;
  display: grid;
  place-items: center;
  font-size: 1.4rem;
  margin-bottom: .5rem;
}

/* CTA */
.cta {
  background: linear-gradient(180deg, #f7f9ff 0%, #ffffff 100%);
  border-top: 1px solid #eef2f7;
}
</style>
