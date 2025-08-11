<template>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Mentions</h4>
      <button class="btn btn-outline-secondary btn-sm" @click="markAll" :disabled="!notif.unread">Mark all as read</button>
    </div>

    <div class="vstack gap-3">
      <div v-for="n in notif.items" :key="n.id" class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <strong>@{{ n.comment.author.username }}</strong>
              <small class="text-muted ms-2">{{ new Date(n.comment.created_at).toLocaleString() }}</small>
              <span v-if="!n.read_at" class="badge bg-warning text-dark ms-2">New</span>
            </div>
            <router-link :to="`/feedback/${n.comment.feedback.id}`">
              {{ n.comment.feedback.title }}
            </router-link>
          </div>
          <div class="mt-2" v-html="renderWithMentions(n.comment.content)"></div>
          <div class="mt-2">
            <button v-if="!n.read_at" class="btn btn-sm btn-outline-primary" @click="markOne(n.id)">Mark as read</button>
          </div>
        </div>
      </div>
      <div v-if="!notif.items.length" class="text-muted">No mentions yet.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useNotifications } from '../stores/notifications'
import MarkdownIt from 'markdown-it'
import hljs from 'highlight.js'

const notif = useNotifications()
const md = new MarkdownIt({ html: true, highlight: (str: string) => hljs.highlightAuto(str).value })
const renderWithMentions = (t?: string) => md.render((t || '').replace(/@([A-Za-z0-9_]+)/g, '<span class="mention">@$1</span>'))

onMounted(() => { notif.load().catch(()=>{}) })

const markOne = (id: number) => notif.markRead(id)
const markAll = () => notif.markAllRead()
</script>
