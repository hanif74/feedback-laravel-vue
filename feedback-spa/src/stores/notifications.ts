import { defineStore } from 'pinia'
import api from '../api/axios'

export interface MentionNotification {
  id: number
  read_at: string | null
  comment: {
    id: number
    content: string
    created_at: string
    author: { id: number; name: string; username?: string | null }
    feedback: { id: number; title: string; category: string }
  }
}

export interface Paginated<T> { data: T[]; links?: any; meta?: any }

export const useNotifications = defineStore('notifications', {
  state: () => ({
    items: [] as MentionNotification[],
    nextLink: null as string | null,
    unread: 0,
  }),
  actions: {
    async load() {
      const { data } = await api.get<Paginated<MentionNotification>>('/notifications')
      this.items = data.data
      this.nextLink = data.links?.next ?? null
      this.unread = this.items.filter(n => !n.read_at).length
    },
    async markRead(id: number) {
      await api.post(`/notifications/${id}/read`)
      const n = this.items.find(i => i.id === id)
      if (n && !n.read_at) { n.read_at = new Date().toISOString(); this.unread = Math.max(0, this.unread - 1) }
    },
    async markAllRead() {
      await api.post('/notifications/read-all')
      this.items.forEach(i => i.read_at = i.read_at ?? new Date().toISOString())
      this.unread = 0
    }
  }
})
