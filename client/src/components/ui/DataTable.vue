<template>
  <div v-if="loading" class="loading-spinner">
    <div class="spinner"></div>
  </div>
  <div v-else-if="!data.length" class="empty-state">
    <div class="empty-state-icon">{{ icon }}</div>
    <div class="empty-state-title">{{ title }}</div>
    <div class="empty-state-desc">{{ description }}</div>
  </div>
  <div v-else class="data-table-container">
    <table class="data-table">
      <thead>
        <tr>
          <th v-for="col in columns" :key="col.key">{{ col.label }}</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(row, idx) in data" :key="idx" @click="onRowClick && onRowClick(row)">
          <td v-for="col in columns" :key="col.key">
            <slot :name="`cell-${col.key}`" :row="row" :value="row[col.key]">
              {{ row[col.key] }}
            </slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
defineProps({
  columns: { type: Array, default: () => [] },
  data: { type: Array, default: () => [] },
  loading: Boolean,
  onRowClick: Function,
  icon: { type: String, default: '📭' },
  title: { type: String, default: 'No data found' },
  description: { type: String, default: 'There are no records to display.' },
})
</script>