<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <h1>HR Core Dashboard</h1>
      <p>Overview of your organization's human capital data</p>
    </section>

    <!-- Summary Cards -->
    <div class="summary-grid">
      <GlassCard className="summary-card">
        <span class="card-label">Total Employees</span>
        <span class="card-value">{{ metrics.total_employees ?? '—' }}</span>
      </GlassCard>
      <GlassCard className="summary-card">
        <span class="card-label">Active Employees</span>
        <span class="card-value">{{ metrics.active_employees ?? '—' }}</span>
      </GlassCard>
      <GlassCard className="summary-card">
        <span class="card-label">Permanent</span>
        <span class="card-value">{{ metrics.permanent ?? '—' }}</span>
      </GlassCard>
      <GlassCard className="summary-card">
        <span class="card-label">Contract</span>
        <span class="card-value">{{ metrics.contract ?? '—' }}</span>
      </GlassCard>
      <GlassCard className="summary-card">
        <span class="card-label">Incomplete Documents</span>
        <span class="card-value">{{ metrics.incomplete_documents ?? '—' }}</span>
      </GlassCard>
      <GlassCard className="summary-card">
        <span class="card-label">Contract Ending Soon</span>
        <span class="card-value">{{ metrics.contract_ending_soon ?? '—' }}</span>
      </GlassCard>
    </div>

    <!-- Feature Cards -->
    <div class="feature-grid">
      <RouterLink to="/hr-core/employees" class="card-glass hover-lift feature-card">
        <div class="feature-icon">👥</div>
        <div class="feature-title">Employee Directory</div>
        <div class="feature-desc">Manage employee records, profiles, and organizational data</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
      <RouterLink to="/hr-core/organization" class="card-glass hover-lift feature-card">
        <div class="feature-icon">🏛️</div>
        <div class="feature-title">Organization Structure</div>
        <div class="feature-desc">View and manage org units, departments, and reporting lines</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
      <RouterLink to="/hr-core/positions" class="card-glass hover-lift feature-card">
        <div class="feature-icon">💼</div>
        <div class="feature-title">Position & Job Master</div>
        <div class="feature-desc">Maintain positions, job families, and grade structures</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
      <RouterLink to="/hr-core/lifecycle" class="card-glass hover-lift feature-card">
        <div class="feature-icon">🔄</div>
        <div class="feature-title">Employment Lifecycle</div>
        <div class="feature-desc">Handle transfers, promotions, rotations, and contract changes</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
      <RouterLink to="/hr-core/documents" class="card-glass hover-lift feature-card">
        <div class="feature-icon">📄</div>
        <div class="feature-title">Personnel Documents</div>
        <div class="feature-desc">Manage employee documents, verify files, and track expiry</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
      <RouterLink to="/hr-core/change-requests" class="card-glass hover-lift feature-card">
        <div class="feature-icon">📋</div>
        <div class="feature-title">HR Data Change Request</div>
        <div class="feature-desc">Submit and approve requests for HR data changes</div>
        <div class="feature-arrow">→</div>
      </RouterLink>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import GlassCard from '@/components/ui/GlassCard.vue'
import { RouterLink } from 'vue-router'
import hrCoreService from '@/services/hrCoreService'

const metrics = ref({
  total_employees: null,
  active_employees: null,
  permanent: null,
  contract: null,
  incomplete_documents: null,
  contract_ending_soon: null,
})

onMounted(async () => {
  try {
    const res = await hrCoreService.getDashboard()
    if (res.data?.data) {
      Object.assign(metrics.value, res.data.data)
    }
  } catch (err) {
    console.error('Failed to load dashboard', err)
  }
})
</script>