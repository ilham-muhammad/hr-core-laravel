<template>
  <Teleport to="body">
    <div v-if="show" class="modal-overlay" @click.self="$emit('cancel')">
      <div class="modal-content confirm-dialog">
        <div class="modal-header">
          <h2>{{ title }}</h2>
        </div>
        <div class="modal-body">
          <div class="confirm-icon">{{ icon }}</div>
          <div class="confirm-title">{{ message }}</div>
        </div>
        <div class="modal-footer">
          <button class="btn-ghost" @click="$emit('cancel')">{{ cancelText }}</button>
          <button :class="['btn-brand', type]" @click="$emit('confirm')">{{ confirmText }}</button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
defineProps({
  show: Boolean,
  title: { type: String, default: 'Confirm Action' },
  message: { type: String, default: 'Are you sure you want to proceed?' },
  confirmText: { type: String, default: 'Confirm' },
  cancelText: { type: String, default: 'Cancel' },
  type: { type: String, default: 'danger' },
  icon: { type: String, default: '⚠️' },
})
defineEmits(['confirm', 'cancel'])
</script>

<style scoped>
.btn-brand.danger {
  background: linear-gradient(135deg, var(--color-danger), #dc2626);
}
.btn-brand.success {
  background: linear-gradient(135deg, var(--color-success), #059669);
}
</style>