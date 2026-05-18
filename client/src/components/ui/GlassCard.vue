<template>
  <div :class="['card-glass', 'hover-lift', className]" :style="style" @click="onClick">
    <slot />
  </div>
</template>

<script setup>
defineProps({
  className: String,
  style: Object,
  onClick: Function,
})
</script>