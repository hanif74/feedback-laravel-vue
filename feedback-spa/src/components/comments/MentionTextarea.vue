<template>
  <div class="position-relative">
    <textarea
      ref="ta"
      class="form-control"
      :rows="rows"
      :placeholder="placeholder"
      v-model="localValue"
      @input="onInput"
      @keydown="onKeydown"
      @blur="hideSoon"
    />
    <ul
      v-if="open && suggestions.length"
      class="list-group position-absolute shadow-sm"
      :style="menuStyle"
      role="listbox"
    >
      <li
        v-for="(u, i) in suggestions"
        :key="u.id"
        class="list-group-item list-group-item-action py-1 px-2"
        :class="{ active: i === activeIndex }"
        @mousedown.prevent="insert(u)"
      >
        <strong>@{{ u.username }}</strong>
        <small class="text-muted ms-1">{{ u.name }}</small>
      </li>
    </ul>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, computed, onMounted, onBeforeUnmount } from 'vue'
import api from '../../api/axios'

type UserPick = { id: number; username?: string | null; name: string }

const props = withDefaults(defineProps<{
  modelValue: string
  rows?: number
  placeholder?: string
}>(), {
  rows: 4,
  placeholder: 'Write a comment. Use @ to mention...',
})

const emit = defineEmits<{
  (e: 'update:modelValue', v: string): void
}>()

const localValue = ref(props.modelValue)
watch(() => props.modelValue, v => { if (v !== localValue.value) localValue.value = v })
watch(localValue, v => emit('update:modelValue', v))

const ta = ref<HTMLTextAreaElement | null>(null)

let debounce: number | null = null
const open = ref(false)
const activeIndex = ref(0)
const suggestions = ref<UserPick[]>([])
const anchorTop = ref(0)
const anchorLeft = ref(0)
const anchorHeight = ref(0)

const menuStyle = computed(() => ({
  top: `${anchorTop.value}px`,
  left: `${anchorLeft.value}px`,
  minWidth: '260px',
  zIndex: 20,
}))

function onInput() {
  const { term, start, end } = findMentionTrigger(localValue.value, caretPos())
  if (term !== null) {
    positionMenu()
    fetchUsers(term)
    open.value = true
  } else {
    open.value = false
  }
}

function onKeydown(e: KeyboardEvent) {
  if (!open.value || !suggestions.value.length) return

  if (e.key === 'ArrowDown') {
    e.preventDefault()
    activeIndex.value = (activeIndex.value + 1) % suggestions.value.length
  } else if (e.key === 'ArrowUp') {
    e.preventDefault()
    activeIndex.value = (activeIndex.value - 1 + suggestions.value.length) % suggestions.value.length
  } else if (e.key === 'Enter' || e.key === 'Tab') {
    e.preventDefault()
    insert(suggestions.value[activeIndex.value])
  } else if (e.key === 'Escape') {
    open.value = false
  }
}

function insert(u: UserPick) {
  if (!ta.value) return
  const cp = caretPos()
  const { term, start } = findMentionTrigger(localValue.value, cp)
  if (term === null) return
  const before = localValue.value.slice(0, start)
  const after = localValue.value.slice(start + 1 + term.length) // +1 for '@'
  const username = u.username || ''
  localValue.value = before + '@' + username + ' ' + after
  // place caret after inserted mention + space
  nextTickSetCaret((before + '@' + username + ' ').length)
  open.value = false
}

function hideSoon() {
  // Allow click to register on suggestions
  setTimeout(() => (open.value = false), 150)
}

function fetchUsers(q: string) {
  if (debounce) window.clearTimeout(debounce)
  debounce = window.setTimeout(async () => {
    try {
      const { data } = await api.get('/users/search', { params: { q } })
      // data is a resource collection: { data: User[] }
      suggestions.value = (data?.data || []).filter((u: any) => !!u.username)
      activeIndex.value = 0
    } catch {
      suggestions.value = []
    }
  }, 160)
}

function caretPos(): number {
  return ta.value ? ta.value.selectionStart || 0 : 0
}

function positionMenu() {
  if (!ta.value) return
  // Simple POC: show menu near bottom-left of textarea (no precise caret math)
  const rect = ta.value.getBoundingClientRect()
  anchorTop.value = ta.value.offsetTop + ta.value.offsetHeight
  anchorLeft.value = ta.value.offsetLeft
  anchorHeight.value = rect.height
}

function findMentionTrigger(text: string, pos: number): { term: string | null; start: number; end: number } {
  // Search backwards from caret for '@' that's at word start or preceded by whitespace
  const upto = text.slice(0, pos)
  const at = upto.lastIndexOf('@')
  if (at === -1) return { term: null, start: -1, end: -1 }
  // Ensure there’s no whitespace between '@' and caret's word
  // term is letters/numbers/_ only
  const term = upto.slice(at + 1).match(/^[A-Za-z0-9_]*$/)?.[0] ?? null
  if (term === null) return { term: null, start: -1, end: -1 }
  // Also ensure previous char before '@' is start or whitespace or newline
  if (at > 0 && !/\s/.test(upto[at - 1])) return { term: null, start: -1, end: -1 }
  return { term, start: at, end: at + 1 + term.length }
}

function nextTickSetCaret(idx: number) {
  requestAnimationFrame(() => {
    if (!ta.value) return
    ta.value.focus()
    ta.value.setSelectionRange(idx, idx)
  })
}

onMounted(() => {
  // noop
})
onBeforeUnmount(() => {
  if (debounce) window.clearTimeout(debounce)
})
</script>

<style scoped>
.list-group { max-height: 220px; overflow: auto; }
.list-group-item { cursor: pointer; }
</style>
