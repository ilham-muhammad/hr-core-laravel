<template>
  <aside :class="['sidebar-container', { open }]">
    <!-- Logo -->
    <div class="sidebar-logo">
      <div class="logo-mark">🏢</div>
      <div class="logo-text">
        <span class="logo-title">SAPA HC</span>
        <span class="logo-sub">HR Core</span>
      </div>
      <button class="sidebar-close" @click="$emit('close')">✕</button>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
      <!-- MAIN Section -->
      <div class="nav-section">
        <button class="section-header" @click="toggleSection('main')">
          <span class="section-title">MAIN</span>
          <span class="section-arrow">{{ sections.main ? '▲' : '▼' }}</span>
        </button>
        <div v-show="sections.main" class="section-items">
          <RouterLink to="/hr-core" class="nav-item" exact-active-class="active">
            <span class="nav-icon">🏠</span>
            <span>Dashboard</span>
          </RouterLink>
        </div>
      </div>

      <!-- HR CORE Section -->
      <div class="nav-section">
        <button class="section-header" @click="toggleSection('hrcore')">
          <span class="section-title">HR CORE</span>
          <span class="section-arrow">{{ sections.hrcore ? '▲' : '▼' }}</span>
        </button>
        <div v-show="sections.hrcore" class="section-items">
          <RouterLink to="/hr-core/employees" class="nav-item" active-class="active">
            <span class="nav-icon">👥</span>
            <span>Employee Directory</span>
          </RouterLink>
          <RouterLink to="/hr-core/organization" class="nav-item" active-class="active">
            <span class="nav-icon">🏛️</span>
            <span>Organization Structure</span>
          </RouterLink>
          <RouterLink to="/hr-core/positions" class="nav-item" active-class="active">
            <span class="nav-icon">💼</span>
            <span>Position & Job Master</span>
          </RouterLink>
          <RouterLink to="/hr-core/lifecycle" class="nav-item" active-class="active">
            <span class="nav-icon">🔄</span>
            <span>Employment Lifecycle</span>
          </RouterLink>
          <RouterLink to="/hr-core/documents" class="nav-item" active-class="active">
            <span class="nav-icon">📄</span>
            <span>Personnel Documents</span>
          </RouterLink>
          <RouterLink to="/hr-core/change-requests" class="nav-item" active-class="active">
            <span class="nav-icon">📋</span>
            <span>HR Data Change Request</span>
          </RouterLink>
          <RouterLink to="/hr-core/master-data" class="nav-item" active-class="active">
            <span class="nav-icon">⚙️</span>
            <span>Master Data Settings</span>
          </RouterLink>
        </div>
      </div>

      <!-- RECRUITMENT Section -->
      <div class="nav-section">
        <button class="section-header" @click="toggleSection('recruitment')">
          <span class="section-title">RECRUITMENT</span>
          <span class="section-arrow">{{ sections.recruitment ? '▲' : '▼' }}</span>
        </button>
        <div v-show="sections.recruitment" class="section-items">
          <RouterLink to="/hr-core/recruitment/principal" class="nav-item" active-class="active">
            <span class="nav-icon">✅</span>
            <span>Principal Approval</span>
          </RouterLink>
          <RouterLink to="/hr-core/recruitment/contracts" class="nav-item" active-class="active">
            <span class="nav-icon">📝</span>
            <span>Contracts</span>
          </RouterLink>
        </div>
      </div>

      <!-- TRAINING Section -->
      <div class="nav-section">
        <button class="section-header" @click="toggleSection('training')">
          <span class="section-title">TRAINING</span>
          <span class="section-arrow">{{ sections.training ? '▲' : '▼' }}</span>
        </button>
        <div v-show="sections.training" class="section-items">
          <RouterLink to="/hr-core/training" class="nav-item" active-class="active">
            <span class="nav-icon">🎓</span>
            <span>Training</span>
          </RouterLink>
          <RouterLink to="/hr-core/training/management" class="nav-item" active-class="active">
            <span class="nav-icon">📊</span>
            <span>Management</span>
          </RouterLink>
        </div>
      </div>

      <!-- QUICK ACCESS Section -->
      <div class="nav-section">
        <button class="section-header" @click="toggleSection('quickaccess')">
          <span class="section-title">QUICK ACCESS</span>
          <span class="section-arrow">{{ sections.quickaccess ? '▲' : '▼' }}</span>
        </button>
        <div v-show="sections.quickaccess" class="section-items">
          <RouterLink to="/hr-core/database" class="nav-item" active-class="active">
            <span class="nav-icon">🗄️</span>
            <span>Database Master</span>
          </RouterLink>
          <RouterLink to="/hr-core/performance" class="nav-item" active-class="active">
            <span class="nav-icon">📈</span>
            <span>Performance</span>
          </RouterLink>
          <RouterLink to="/hr-core/services" class="nav-item" active-class="active">
            <span class="nav-icon">🛠️</span>
            <span>HC Services</span>
          </RouterLink>
        </div>
      </div>
    </nav>

    <!-- User footer -->
    <div class="sidebar-footer">
      <div class="user-avatar">👤</div>
      <div class="user-info">
        <div class="user-name">IAM User</div>
        <div class="user-role">HR Administrator</div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { RouterLink } from 'vue-router'

defineProps({ open: Boolean })
defineEmits(['close'])

const sections = reactive({
  main: true,
  hrcore: true,
  recruitment: true,
  training: true,
  quickaccess: true,
})

function toggleSection(name) {
  sections[name] = !sections[name]
}
</script>

<style scoped>
.sidebar-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 20px 20px 16px;
  border-bottom: 1px solid var(--border-color);
}

.logo-mark {
  font-size: 28px;
}

.logo-text {
  display: flex;
  flex-direction: column;
}

.logo-title {
  font-weight: 800;
  font-size: 16px;
  color: var(--color-primary);
  letter-spacing: 0.5px;
}

.logo-sub {
  font-size: 11px;
  color: var(--text-muted);
  font-weight: 500;
}

.sidebar-close {
  margin-left: auto;
  background: none;
  border: none;
  cursor: pointer;
  color: var(--text-secondary);
  font-size: 16px;
  padding: 4px;
  display: none;
}

.sidebar-nav {
  padding: 12px 0;
  flex: 1;
}

.nav-section {
  margin-bottom: 4px;
}

.section-header {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 20px;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 11px;
  font-weight: 700;
  color: var(--text-muted);
  letter-spacing: 0.6px;
}

.section-arrow {
  font-size: 10px;
  color: var(--text-muted);
}

.section-items {
  padding: 2px 12px;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 12px;
  border-radius: var(--radius-sm);
  color: var(--text-secondary);
  font-size: 13.5px;
  font-weight: 500;
  transition: all 150ms ease;
  text-decoration: none;
}

.nav-item:hover {
  background: var(--bg-input);
  color: var(--text-primary);
}

.nav-item.active {
  background: rgba(31, 51, 126, 0.08);
  color: var(--color-primary);
  font-weight: 600;
}

.nav-icon {
  font-size: 16px;
  width: 24px;
  text-align: center;
}

.sidebar-footer {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px;
  border-top: 1px solid var(--border-color);
  background: rgba(241, 245, 249, 0.5);
}

.user-avatar {
  font-size: 28px;
}

.user-info {
  display: flex;
  flex-direction: column;
}

.user-name {
  font-weight: 600;
  font-size: 13.5px;
  color: var(--text-heading);
}

.user-role {
  font-size: 12px;
  color: var(--text-muted);
}

@media (max-width: 768px) {
  .sidebar-close {
    display: block;
  }
}
</style>