import { defineStore } from 'pinia'
import api from '../api/axios'
import type { AuthResponse, User } from '../types/api'

interface State {
  user: User | null
  token: string | null
}

export const useAuth = defineStore('auth', {
  state: (): State => ({
    user: null,
    token: localStorage.getItem('token'),
  }),
  actions: {
    async register(payload: {
      name: string
      email: string
      password: string
      password_confirmation: string
      username?: string | null
    }) {
      const { data } = await api.post<AuthResponse>('/auth/register', payload)
      this.token = data.token
      localStorage.setItem('token', data.token)
      this.user = data.user
    },
    async login(payload: { email: string; password: string }) {
      const { data } = await api.post<AuthResponse>('/auth/login', payload)
      this.token = data.token
      localStorage.setItem('token', data.token)
      this.user = data.user
    },
    async me() {
      if (!this.token) return
      const { data } = await api.get<User>('/auth/me')
      this.user = data
    },
    async logout() {
      await api.post('/auth/logout')
      this.user = null
      this.token = null
      localStorage.removeItem('token')
    },
  },
})
