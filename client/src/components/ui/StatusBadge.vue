<template>
  <span :class="['status-badge', status]">
    <span class="dot"></span>
    <slot>{{ label }}</slot>
  </span>
</template>

<script setup>
defineProps({
  status: { type: String, default: 'inactive' },
  label: { type: String, default: '' },
})
</script>