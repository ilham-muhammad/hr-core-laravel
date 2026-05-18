<template>
  <div class="pagination">
    <span>{{ paginationText }}</span>
    <div class="pagination-controls">
      <button :disabled="page <= 1" @click="$emit('page-change', page - 1)">‹ Prev</button>
      <button
        v-for="p in visiblePages"
        :key="p"
        :class="{ active: p === page }"
        @click="$emit('page-change', p)"
      >
        {{ p }}
      </button>
      <button :disabled="page >= totalPages" @click="$emit('page-change', page + 1)">Next ›</button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  page: { type: Number, default: 1 },
  totalPages: { type: Number, default: 1 },
  total: { type: Number, default: 0 },
  perPage: { type: Number, default: 10 },
})

defineEmits(['page-change'])

const paginationText = computed(() => {
  const start = (props.page - 1) * props.perPage + 1
  const end = Math.min(props.page * props.perPage, props.total)
  return `Showing ${start}–${end} of ${props.total}`
})

const visiblePages = computed(() => {
  const total = props.totalPages
  const current = props.page
  if (total <= 5) return Array.from({ length: total }, (_, i) => i + 1)
  if (current <= 3) return [1, 2, 3, '...', total]
  if (current >= total - 2) return [1, '...', total - 2, total - 1, total]
  return [1, '...', current, current + 1, '...', total]
})
</script>

<style scoped>
.pagination-controls button.active {
  background: var(--color-primary);
  color: white;
  border-color: var(--color-primary);
}
</style>