<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <h1>Organization Structure</h1>
      <p>View and manage your organizational hierarchy</p>
    </section>

    <!-- Org Tree -->
    <div class="card-glass" style="padding: 24px;">
      <div v-if="loading" class="loading-spinner"><div class="spinner"></div></div>
      <div v-else>
        <div
          v-for="unit in orgTree"
          :key="unit.code"
          class="org-node"
        >
          <div class="org-node-header" @click="toggleNode(unit.code)">
            <span class="org-toggle">{{ openNodes.includes(unit.code) ? '▼' : '▶' }}</span>
            <span class="org-type-badge">{{ unit.type }}</span>
            <span class="org-code">{{ unit.code }}</span>
            <span class="org-name">{{ unit.name }}</span>
            <span v-if="unit.head_name" class="org-head">👤 {{ unit.head_name }}</span>
            <span class="org-count">{{ unit.employee_count }} employees</span>
          </div>

          <div v-if="openNodes.includes(unit.code) && unit.children?.length" class="org-children">
            <div
              v-for="child in unit.children"
              :key="child.code"
              class="org-node-child"
            >
              <div class="org-node-header child" @click="toggleNode(child.code)">
                <span class="org-toggle">{{ openNodes.includes(child.code) ? '▼' : '▶' }}</span>
                <span class="org-type-badge">{{ child.type }}</span>
                <span class="org-code">{{ child.code }}</span>
                <span class="org-name">{{ child.name }}</span>
                <span v-if="child.head_name" class="org-head">👤 {{ child.head_name }}</span>
                <span class="org-count">{{ child.employee_count }} employees</span>
              </div>

              <div v-if="openNodes.includes(child.code) && child.children?.length" class="org-children">
                <div
                  v-for="grandchild in child.children"
                  :key="grandchild.code"
                  class="org-node-child"
                >
                  <div class="org-node-header child" @click="selectUnit(grandchild)">
                    <span class="org-type-badge">{{ grandchild.type }}</span>
                    <span class="org-code">{{ grandchild.code }}</span>
                    <span class="org-name">{{ grandchild.name }}</span>
                    <span v-if="grandchild.head_name" class="org-head">👤 {{ grandchild.head_name }}</span>
                    <span class="org-count">{{ grandchild.employee_count }} employees</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Unit Detail Drawer -->
    <div v-if="selectedUnit" class="drawer-overlay" @click.self="selectedUnit = null"></div>
    <div v-if="selectedUnit" class="drawer">
      <div class="drawer-header">
        <div>
          <h3>{{ selectedUnit.name }}</h3>
          <span class="badge-glass">{{ selectedUnit.code }}</span>
        </div>
        <button class="close-btn" @click="selectedUnit = null">✕</button>
      </div>
      <div class="drawer-body">
        <div class="unit-detail-grid">
          <div>
            <div class="detail-label">Type</div>
            <div class="detail-value">{{ selectedUnit.type }}</div>
          </div>
          <div>
            <div class="detail-label">Head</div>
            <div class="detail-value">{{ selectedUnit.head_name || '—' }}</div>
          </div>
          <div>
            <div class="detail-label">Employees</div>
            <div class="detail-value">{{ selectedUnit.employee_count }}</div>
          </div>
        </div>

        <div class="divider"></div>
        <h4 style="margin-bottom: 12px;">Employees in this Unit</h4>
        <div v-if="selectedUnit.employees?.length" style="display: flex; flex-direction: column; gap: 8px;">
          <div
            v-for="emp in selectedUnit.employees"
            :key="emp.id"
            class="emp-list-item"
          >
            <div>
              <div style="font-weight: 600; font-size: 14px;">{{ emp.name }}</div>
              <div style="font-size: 12px; color: var(--text-muted);">{{ emp.position }}</div>
            </div>
            <StatusBadge :status="emp.status">{{ emp.status }}</StatusBadge>
          </div>
        </div>
        <div v-else class="empty-state">
          <div class="empty-state-icon">👤</div>
          <div class="empty-state-desc">No employees in this unit</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const loading = ref(false)
const openNodes = ref([])
const selectedUnit = ref(null)

// Mock org data
const mockOrgTree = [
  {
    code: 'ROOT',
    name: 'PT SAPA',
    type: 'Company',
    head_name: 'Board of Directors',
    employee_count: 156,
    children: [
      {
        code: 'FIN',
        name: 'Finance',
        type: 'Division',
        head_name: 'Ahmad Wijaya',
        employee_count: 28,
        children: [
          { code: 'FIN-AC', name: 'Accounting', type: 'Department', head_name: 'Rini Rahmawati', employee_count: 12 },
          { code: 'FIN-TAX', name: 'Tax & Compliance', type: 'Department', head_name: 'Dian Hutapea', employee_count: 8 },
          { code: 'FIN-TRE', name: 'Treasury', type: 'Department', head_name: 'Hendra Wijaya', employee_count: 8 },
        ]
      },
      {
        code: 'HC',
        name: 'Human Capital',
        type: 'Division',
        head_name: 'Siti Nurhaliza',
        employee_count: 22,
        children: [
          { code: 'HC-RC', name: 'Recruitment', type: 'Department', head_name: 'Putri Ayu Wulandari', employee_count: 7 },
          { code: 'HC-OD', name: 'Organization Development', type: 'Department', head_name: 'Bayu Firmansyah', employee_count: 6 },
          { code: 'HC-BP', name: 'HR Business Partner', type: 'Department', head_name: 'Eko Prasetyo', employee_count: 9 },
        ]
      },
      {
        code: 'IT',
        name: 'Information Technology',
        type: 'Division',
        head_name: 'Dedy Kurniawan',
        employee_count: 18,
        children: [
          { code: 'IT-DEV', name: 'Development', type: 'Department', head_name: 'Andi Prasetyo', employee_count: 8 },
          { code: 'IT-OP', name: 'IT Operations', type: 'Department', head_name: 'Budi Santoso', employee_count: 10 },
        ]
      },
      {
        code: 'OPS',
        name: 'Operations',
        type: 'Division',
        head_name: 'Joko Susilo',
        employee_count: 55,
        children: [
          { code: 'OPS-PRD', name: 'Production', type: 'Department', head_name: 'Agus Setiawan', employee_count: 30 },
          { code: 'OPS-QC', name: 'Quality Control', type: 'Department', head_name: 'Nurul Hidayah', employee_count: 12 },
          { code: 'OPS-WH', name: 'Warehouse', type: 'Department', head_name: 'Fajar Nugroho', employee_count: 13 },
        ]
      },
      {
        code: 'MKT',
        name: 'Marketing',
        type: 'Division',
        head_name: 'Ratna Kumala',
        employee_count: 20,
        children: [
          { code: 'MKT-CM', name: 'Corporate Marketing', type: 'Department', head_name: 'Diana Putri', employee_count: 10 },
          { code: 'MKT-DG', name: 'Digital Marketing', type: 'Department', head_name: 'Rizky Ferdian', employee_count: 10 },
        ]
      },
    ]
  }
]

const orgTree = ref([])

function toggleNode(code) {
  const idx = openNodes.value.indexOf(code)
  if (idx >= 0) openNodes.value.splice(idx, 1)
  else openNodes.value.push(code)
}

function selectUnit(unit) {
  selectedUnit.value = {
    ...unit,
    employees: mockEmployees.filter(e => e.unit.toLowerCase().includes(unit.name.toLowerCase())).map(e => ({
      id: e.employee_id,
      name: e.name,
      position: e.position,
      status: e.status,
    }))
  }
}

// Reference for employees
const mockEmployees = [
  { employee_id: 'EMP-001', name: 'Ahmad Wijaya', unit: 'Finance', position: 'Finance Manager', status: 'active' },
  { employee_id: 'EMP-002', name: 'Siti Nurhaliza', unit: 'Human Capital', position: 'HC Business Partner', status: 'active' },
  { employee_id: 'EMP-003', name: 'Budi Santoso', unit: 'Information Technology', position: 'System Administrator', status: 'active' },
  { employee_id: 'EMP-004', name: 'Dewi Lestari', unit: 'Operations', position: 'Operations Supervisor', status: 'active' },
  { employee_id: 'EMP-005', name: 'Rizky Ramadhan', unit: 'Finance', position: 'Accountant', status: 'onboarding' },
  { employee_id: 'EMP-006', name: 'Putri Ayu Wulandari', unit: 'Human Capital', position: 'Recruitment Specialist', status: 'active' },
  { employee_id: 'EMP-007', name: 'Andi Prasetyo', unit: 'Information Technology', position: 'Developer', status: 'active' },
  { employee_id: 'EMP-008', name: 'Maya Putri Sundari', unit: 'Legal & Compliance', position: 'Legal Officer', status: 'inactive' },
  { employee_id: 'EMP-009', name: 'Fajar Nugroho', unit: 'Operations', position: 'Field Coordinator', status: 'active' },
  { employee_id: 'EMP-010', name: 'Rini Rahmawati', unit: 'Finance', position: 'Finance Analyst', status: 'active' },
]

onMounted(async () => {
  loading.value = true
  await new Promise(r => setTimeout(r, 500))
  orgTree.value = mockOrgTree
  openNodes.value = ['ROOT', 'FIN', 'HC', 'IT', 'OPS', 'MKT']
  loading.value = false
})
</script>

<style scoped>
.org-node {
  margin-bottom: 8px;
}

.org-node-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  background: var(--bg-input);
  border-radius: var(--radius-sm);
  cursor: pointer;
  transition: all 150ms ease;
}

.org-node-header:hover {
  background: rgba(31, 51, 126, 0.05);
}

.org-toggle {
  font-size: 10px;
  color: var(--text-muted);
  width: 16px;
}

.org-type-badge {
  background: var(--color-primary);
  color: white;
  font-size: 10px;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: var(--radius-full);
  text-transform: uppercase;
}

.org-code {
  font-size: 12px;
  font-weight: 700;
  color: var(--color-primary);
  background: rgba(31, 51, 126, 0.08);
  padding: 2px 8px;
  border-radius: 4px;
}

.org-name {
  font-weight: 700;
  color: var(--text-heading);
  flex: 1;
}

.org-head {
  font-size: 13px;
  color: var(--text-secondary);
}

.org-count {
  font-size: 12px;
  color: var(--text-muted);
}

.org-children {
  margin-left: 32px;
  margin-top: 6px;
  padding-left: 16px;
  border-left: 2px solid var(--border-color);
}

.org-node-child {
  margin-bottom: 6px;
}

.org-node-header.child {
  background: rgba(255, 255, 255, 0.8);
}

.unit-detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 16px;
  margin-bottom: 20px;
}

.detail-label {
  font-size: 12px;
  color: var(--text-muted);
  margin-bottom: 4px;
  font-weight: 600;
}

.detail-value {
  font-weight: 700;
  color: var(--text-heading);
}

.emp-list-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 16px;
  background: var(--bg-input);
  border-radius: var(--radius-sm);
}
</style>