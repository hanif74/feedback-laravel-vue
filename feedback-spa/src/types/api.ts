export type Id = number

export interface User {
  id: Id
  name: string
  username?: string | null
  email: string
}

export interface Feedback {
  id: Id
  title: string
  description: string
  category: 'bug' | 'feature' | 'improvement' | 'other'
  user?: User
  comments_count?: number
  created_at?: string
}

export interface Comment {
  id: Id
  content: string
  user?: User
  mentions?: User[]
  created_at: string
}

export interface PaginationLinks {
  first?: string | null
  last?: string | null
  prev?: string | null
  next?: string | null
}

export interface Paginated<T> {
  data: T[]
  links?: PaginationLinks
  meta?: Record<string, unknown>
}

export interface AuthResponse {
  user: User
  token: string
}
