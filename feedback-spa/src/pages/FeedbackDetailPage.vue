<template>
  <div class="container py-4">
    <div v-if="item" class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <h4 class="mb-2">{{ item.title }}</h4>
          <span class="badge bg-secondary text-capitalize">{{ item.category }}</span>
        </div>
        <small class="text-muted d-block mb-2">by {{ item.user?.name }}</small>
        <div v-html="render(item.description)" class="markdown"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="mb-3">Comments</h5>
        <div class="vstack gap-3 mb-3">
          <div v-for="c in comments" :key="c.id" class="border-bottom pb-2">
            <div class="d-flex justify-content-between">
              <strong>{{ c.user?.name }}</strong>
              <small class="text-muted">{{ new Date(c.created_at).toLocaleString() }}</small>
            </div>
            <div v-html="renderWithMentions(c.content)" class="markdown mt-1"></div>
            <div class="d-flex justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <button
                  v-if="isOwner(c)"
                  class="btn btn-link btn-sm text-danger p-0"
                  @click="deleteComment(c.id)"
                  title="Delete comment"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>
          <div v-if="!comments.length" class="text-muted">No comments yet.</div>
        </div>

        <div v-if="authed">
          <MentionTextarea
            v-model="content"
            :rows="4"
            placeholder="Write a comment. Use **bold**, *italic*, ```code```. Type @ to mention."
          />
          <button class="btn btn-primary btn-sm mt-2" @click="postComment">Post comment</button>
        </div>
        <div v-else class="text-muted">Please <router-link to="/login">login</router-link> to comment.</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import api from '../api/axios'
import MarkdownIt from 'markdown-it'
import hljs from 'highlight.js'
import type { Feedback, Comment, Paginated } from '../types/api'
import { useAuth } from '../stores/auth'
import MentionTextarea from "@/components/comments/MentionTextarea.vue";

const auth = useAuth()

const isOwner = (c: Comment) => !!auth.user && c.user?.id == auth.user.id

type ApiSingle<T> = { data: T }

const props = defineProps<{ id: string }>()
const md = new MarkdownIt({
  html: true, // allow inline HTML
  highlight: (str: string) => hljs.highlightAuto(str).value,
})

const render = (t?: string) => md.render(t || '')

const item = ref<Feedback | null>(null)
const comments = ref<Comment[]>([])
const content = ref<string>('')

const authed = computed<boolean>(() => !!localStorage.getItem('token'))

const load = async () => {
  // unwrap the single-resource response
  const f = await api.get<ApiSingle<Feedback>>(`/feedback/${props.id}`)
  item.value = f.data.data

  const c = await api.get<Paginated<Comment>>(`/feedback/${props.id}/comments`)
  comments.value = c.data.data
}

const postComment = async () => {
  if (!content.value.trim()) return
  await api.post(`/feedback/${props.id}/comments`, { content: content.value })
  content.value = ''; await load()
}

const renderWithMentions = (t?: string) => {
  if (!t) return ''
  const withMentions = t.replace(/@([A-Za-z0-9_]+)/g, '<span class="mention">@$1</span>')
  return md.render(withMentions)
}

const deleteComment = async (commentId: number) => {
  if (!confirm('Delete this comment?')) return
  await api.delete(`/feedback/${props.id}/comments/${commentId}`)
  await load()
}


onMounted(load)
</script>

<style>
.markdown pre code { display:block; padding:.75rem; border-radius:.5rem; background:#f8f9fa; }
</style>
