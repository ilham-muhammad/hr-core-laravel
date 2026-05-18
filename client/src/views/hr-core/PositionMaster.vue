<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <div class="page-header-content">
        <div>
          <h1>Position & Job Master</h1>
          <p>Manage positions, job families, functions, and grades</p>
        </div>
        <button class="btn-brand" @click="showAddModal = true">
          <span>＋</span> Add Position
        </button>
      </div>
    </section>

    <!-- Tabs -->
    <div class="tabs">
      <button
        v-for="tab in tabs"
        :key="tab.key"
        :class="['tab-item', { active: activeTab === tab.key }]"
        @click="activeTab = tab.key"
      >
        {{ tab.label }}
        <span class="tab-count">{{ tab.count }}</span>
      </button>
    </div>

    <!-- Filter Bar -->
    <div class="card-glass filter-bar">
      <input
        v-model="filters.search"
        type="text"
        class="form-input search-input"
        placeholder="Search position code or name..."
        @input="debouncedSearch"
      />
      <select v-model="filters.unit_id" @change="loadPositions">
        <option value="">All Units</option>
        <option v-for="unit in orgUnits" :key="unit.id" :value="unit.id">{{ unit.name }}</option>
      </select>
      <select v-model="filters.job_family_id" @change="loadPositions">
        <option value="">All Families</option>
        <option v-for="family in jobFamilies" :key="family.id" :value="family.id">{{ family.name }}</option>
      </select>
      <select v-model="filters.status" @change="loadPositions">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>

    <!-- Data Table -->
    <div class="card-glass">
      <DataTable
        :columns="columns"
        :data="filteredPositions"
        :loading="loading"
        icon="💼"
        title="No positions found"
        description="Try adjusting your search or filter criteria."
        @row-click="openPosition"
      >
        <template #cell-status="{ row }">
          <StatusBadge :status="row.status" />
        </template>
        <template #cell-grade="{ row }">
          <span class="badge-glass">{{ row.grade }}</span>
        </template>
        <template #cell-actions="{ row }">
          <button class="btn-ghost" @click.stop="openPosition(row)">👁️</button>
          <button class="btn-ghost" @click.stop="editPosition(row)">✏️</button>
        </template>
      </DataTable>
    </div>

    <!-- Add/Edit Position Modal -->
    <Modal :show="showAddModal || showEditModal" :title="showEditModal ? 'Edit Position' : 'Add New Position'" size="lg" @close="closeModals">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Position Code *</label>
          <input v-model="form.code" type="text" class="form-input" placeholder="POS-HC-001" />
        </div>
        <div class="form-group">
          <label class="form-label">Position Name *</label>
          <input v-model="form.name" type="text" class="form-input" placeholder="HR Business Partner" />
        </div>
        <div class="form-group">
          <label class="form-label">Job Family *</label>
          <select v-model="form.job_family_id" class="form-input">
            <option value="">Select Family</option>
            <option v-for="f in jobFamilies" :key="f.id" :value="f.id">{{ f.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Job Function *</label>
          <select v-model="form.job_function_id" class="form-input">
            <option value="">Select Function</option>
            <option v-for="fn in jobFunctions" :key="fn.id" :value="fn.id">{{ fn.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Job Grade *</label>
          <select v-model="form.grade_id" class="form-input">
            <option value="">Select Grade</option>
            <option v-for="g in jobGrades" :key="g.id" :value="g.id">{{ g.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Org Unit *</label>
          <select v-model="form.unit_id" class="form-input">
            <option value="">Select Unit</option>
            <option v-for="u in orgUnits" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Head Employee</label>
          <select v-model="form.head_employee_id" class="form-input">
            <option value="">Select Employee</option>
            <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.full_name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select v-model="form.status" class="form-input">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="form-group full-width">
          <label class="form-label">Description</label>
          <textarea v-model="form.description" class="form-input" rows="3" placeholder="Position description..."></textarea>
        </div>
      </div>
      <template #footer>
        <button class="btn-ghost" @click="closeModals">Cancel</button>
        <button class="btn-brand" @click="savePosition">{{ showEditModal ? 'Update' : 'Create' }}</button>
      </template>
    </Modal>

    <!-- Position Detail Modal -->
    <Modal :show="showDetailModal" :title="selectedPosition?.name || 'Position Detail'" size="lg" @close="showDetailModal = false">
      <div v-if="selectedPosition" class="detail-grid">
        <div class="detail-item">
          <label>Position Code</label>
          <span>{{ selectedPosition.code }}</span>
        </div>
        <div class="detail-item">
          <label>Job Family</label>
          <span>{{ selectedPosition.job_family }}</span>
        </div>
        <div class="detail-item">
          <label>Job Function</label>
          <span>{{ selectedPosition.job_function }}</span>
        </div>
        <div class="detail-item">
          <label>Grade</label>
          <span class="badge-glass">{{ selectedPosition.grade }}</span>
        </div>
        <div class="detail-item">
          <label>Unit</label>
          <span>{{ selectedPosition.unit }}</span>
        </div>
        <div class="detail-item">
          <label>Status</label>
          <StatusBadge :status="selectedPosition.status" />
        </div>
        <div class="detail-item">
          <label>Head</label>
          <span>{{ selectedPosition.head_name || '—' }}</span>
        </div>
        <div class="detail-item">
          <label>Level</label>
          <span>{{ selectedPosition.level }}</span>
        </div>
        <div class="detail-item full-width">
          <label>Description</label>
          <span>{{ selectedPosition.description || 'No description' }}</span>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import LoadingSpinner from '@/components/ui/LoadingSpinner.vue'

const loading = ref(false)
const activeTab = ref('active')
const showAddModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const selectedPosition = ref(null)

const tabs = [
  { key: 'active', label: 'Active Positions', count: 8 },
  { key: 'mapped', label: 'Mapped', count: 5 },
  { key: 'unmapped', label: 'Unmapped', count: 3 },
]

const filters = ref({ search: '', unit_id: '', job_family_id: '', status: 'active' })

const form = ref({
  code: '', name: '', job_family_id: '', job_function_id: '', grade_id: '',
  unit_id: '', head_employee_id: '', status: 'active', description: ''
})

const columns = [
  { key: 'code', label: 'Position Code' },
  { key: 'name', label: 'Position Name' },
  { key: 'job_family', label: 'Job Family' },
  { key: 'job_function', label: 'Job Function' },
  { key: 'grade', label: 'Grade' },
  { key: 'unit', label: 'Unit' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: '' },
]

const jobFamilies = [
  { id: 'jf-1', name: 'Human Capital' },
  { id: 'jf-2', name: 'Finance' },
  { id: 'jf-3', name: 'Technology' },
  { id: 'jf-4', name: 'Operations' },
  { id: 'jf-5', name: 'Sales' },
]

const jobFunctions = [
  { id: 'fn-1', name: 'HC Service' },
  { id: 'fn-2', name: 'HC Business Partner' },
  { id: 'fn-3', name: 'Finance Accounting' },
  { id: 'fn-4', name: 'Technology Engineering' },
]

const jobGrades = [
  { id: 'jg-1', name: 'G1' },
  { id: 'jg-2', name: 'G2' },
  { id: 'jg-3', name: 'G3' },
  { id: 'jg-4', name: 'G4' },
  { id: 'jg-5', name: 'G5' },
]

const orgUnits = [
  { id: 'ou-1', name: 'Directorate of HC' },
  { id: 'ou-2', name: 'HC Division' },
  { id: 'ou-3', name: 'Finance Directorate' },
]

const employees = []

const positions = ref([
  { id: 'pos-1', code: 'POS-HC-001', name: 'HR Business Partner', job_family: 'Human Capital', job_function: 'HC Business Partner', grade: 'G4', unit: 'HC Division', status: 'active', level: 'Senior', head_name: 'Dewi Rahmawati', description: 'Handles business partnership for HC initiatives' },
  { id: 'pos-2', code: 'POS-HC-002', name: 'Talent Acquisition Lead', job_family: 'Human Capital', job_function: 'HC Service', grade: 'G4', unit: 'HC Division', status: 'active', level: 'Senior', head_name: null, description: 'Lead recruitment operations' },
  { id: 'pos-3', code: 'POS-FIN-001', name: 'Financial Accounting Manager', job_family: 'Finance', job_function: 'Finance Accounting', grade: 'G5', unit: 'Finance Division', status: 'active', level: 'Manager', head_name: 'Ahmad Wijaya', description: 'Manages financial accounting operations' },
  { id: 'pos-4', code: 'POS-TECH-001', name: 'Software Engineer Lead', job_family: 'Technology', job_function: 'Technology Engineering', grade: 'G4', unit: 'Tech Division', status: 'active', level: 'Senior', head_name: null, description: 'Lead engineering team' },
  { id: 'pos-5', code: 'POS-OPS-001', name: 'Operations Supervisor', job_family: 'Operations', job_function: 'Operations Support', grade: 'G3', unit: 'Operations Division', status: 'active', level: 'Mid', head_name: null, description: 'Supervise daily operations' },
  { id: 'pos-6', code: 'POS-SALES-001', name: 'Business Development Manager', job_family: 'Sales', job_function: 'Sales Business Dev', grade: 'G5', unit: 'Sales Division', status: 'active', level: 'Manager', head_name: null, description: 'Manage BD activities' },
  { id: 'pos-7', code: 'POS-HC-003', name: 'HC Analyst', job_family: 'Human Capital', job_function: 'HC Service', grade: 'G2', unit: 'HC Division', status: 'inactive', level: 'Junior', head_name: null, description: null },
  { id: 'pos-8', code: 'POS-TECH-002', name: 'Data Engineer', job_family: 'Technology', job_function: 'Technology Engineering', grade: 'G3', unit: 'Tech Division', status: 'active', level: 'Mid', head_name: null, description: 'Build data pipelines' },
])

const filteredPositions = computed(() => {
  let result = positions.value
  if (activeTab.value === 'active') result = result.filter(p => p.status === 'active')
  else if (activeTab.value === 'unmapped') result = result.filter(p => !p.unit)
  else if (activeTab.value === 'mapped') result = result.filter(p => p.unit)
  if (filters.value.search) {
    const q = filters.value.search.toLowerCase()
    result = result.filter(p => p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q))
  }
  return result
})

let searchTimer = null
function debouncedSearch() {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => loadPositions(), 400)
}

function loadPositions() {}

function openPosition(pos) {
  selectedPosition.value = pos
  showDetailModal.value = true
}

function editPosition(pos) {
  selectedPosition.value = pos
  form.value = { ...pos }
  showEditModal.value = true
}

function closeModals() {
  showAddModal.value = false
  showEditModal.value = false
  showDetailModal.value = false
  form.value = { code: '', name: '', job_family_id: '', job_function_id: '', grade_id: '', unit_id: '', head_employee_id: '', status: 'active', description: '' }
}

function savePosition() {
  console.log('Saving position', form.value)
  closeModals()
}

onMounted(() => {})
</script>

<style scoped>
.page-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full-width { grid-column: 1 / -1; }
.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.detail-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.detail-item label {
  font-size: 12px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}
.detail-item.full-width { grid-column: 1 / -1; }
.tab-count {
  background: var(--border-color);
  padding: 2px 8px;
  border-radius: var(--radius-full);
  font-size: 12px;
  margin-left: 6px;
}
</style>