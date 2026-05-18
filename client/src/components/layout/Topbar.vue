<template>
  <header class="topbar">
    <div class="topbar-left">
      <button class="menu-btn" @click="$emit('toggle-sidebar')">
        <span>☰</span>
      </button>
      <h1 class="page-title">{{ pageTitle }}</h1>
    </div>
    <div class="topbar-right">
      <button class="topbar-btn">
        <span>🔔</span>
        <span class="notif-dot"></span>
      </button>
      <button class="topbar-btn">
        <span>⚙️</span>
      </button>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

defineEmits(['toggle-sidebar'])

const route = useRoute()

const pageTitle = computed(() => {
  const map = {
    '/hr-core': 'Dashboard',
    '/hr-core/employees': 'Employee Directory',
    '/hr-core/organization': 'Organization Structure',
    '/hr-core/positions': 'Position & Job Master',
    '/hr-core/lifecycle': 'Employment Lifecycle',
    '/hr-core/documents': 'Personnel Documents',
    '/hr-core/change-requests': 'HR Data Change Request',
    '/hr-core/master-data': 'Master Data Settings',
  }
  return map[route.path] || 'HR Core'
})
</script>

<style scoped>
.menu-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 20px;
  color: var(--text-secondary);
  padding: 6px;
  border-radius: var(--radius-sm);
  transition: all 150ms ease;
}

.menu-btn:hover {
  background: var(--bg-input);
  color: var(--text-primary);
}

.page-title {
  font-size: 1rem;
  font-weight: 700;
  color: var(--text-heading);
}

.topbar-btn {
  position: relative;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  padding: 8px;
  border-radius: var(--radius-sm);
  transition: all 150ms ease;
}

.topbar-btn:hover {
  background: var(--bg-input);
}

.notif-dot {
  position: absolute;
  top: 6px;
  right: 6px;
  width: 8px;
  height: 8px;
  background: var(--color-danger);
  border-radius: 50%;
  border: 2px solid white;
}
</style>