<template>
  <Teleport to="body">
    <div v-if="show" class="modal-overlay" @click.self="$emit('close')">
      <div :class="['modal-content', size]" :style="{ maxWidth: width }">
        <div class="modal-header">
          <h2>{{ title }}</h2>
          <button class="close-btn" @click="$emit('close')">✕</button>
        </div>
        <div class="modal-body">
          <slot />
        </div>
        <div v-if="$slots.footer" class="modal-footer">
          <slot name="footer" />
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
defineProps({
  show: Boolean,
  title: { type: String, default: '' },
  size: { type: String, default: 'md' },
  width: { type: String, default: '680px' },
})
defineEmits(['close'])
</script>

<style scoped>
.modal-content.sm { max-width: 420px; }
.modal-content.md { max-width: 680px; }
.modal-content.lg { max-width: 900px; }
.modal-content.xl { max-width: 1100px; }
</style>