<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <div class="page-header-content">
        <div>
          <h1>Master Data Settings</h1>
          <p>Configure HR system master data and reference tables</p>
        </div>
        <button class="btn-brand" @click="showAddModal = true">
          <span>＋</span> Add Setting
        </button>
      </div>
    </section>

    <!-- Category Tabs -->
    <div class="tabs master-tabs">
      <button
        v-for="tab in categoryTabs"
        :key="tab.key"
        :class="['tab-item', { active: activeCategory === tab.key }]"
        @click="activeCategory = tab.key"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Settings Table -->
    <div class="card-glass">
      <div class="table-header">
        <h3>{{ currentCategoryLabel }}</h3>
        <span class="record-count">{{ filteredSettings.length }} records</span>
      </div>
      <DataTable :columns="columns" :data="filteredSettings" :loading="loading" icon="⚙️" title="No settings found" description="Add a new setting to get started.">
        <template #cell-status="{ row }">
          <label class="toggle-switch">
            <input type="checkbox" :checked="row.is_active" @change="toggleStatus(row)" />
            <span class="toggle-slider"></span>
          </label>
        </template>
        <template #cell-actions="{ row }">
          <button class="btn-ghost" @click.stop="editSetting(row)">✏️</button>
          <button class="btn-ghost" @click.stop="deleteSetting(row)">🗑️</button>
        </template>
      </DataTable>
    </div>

    <!-- Add / Edit Modal -->
    <Modal :show="showAddModal || showEditModal" :title="showEditModal ? 'Edit Setting' : 'Add New Setting'" size="md" @close="closeModals">
      <div class="form-stack">
        <div class="form-group">
          <label class="form-label">Category *</label>
          <select v-model="form.category" class="form-input" :disabled="showEditModal">
            <option value="">Select Category</option>
            <option v-for="tab in categoryTabs" :key="tab.key" :value="tab.key">{{ tab.label }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Setting Key / Name *</label>
          <input v-model="form.setting_key" type="text" class="form-input" :placeholder="getPlaceholder('key')" :disabled="showEditModal" />
        </div>
        <div class="form-group">
          <label class="form-label">Value</label>
          <input v-model="form.setting_value" type="text" class="form-input" :placeholder="getPlaceholder('value')" />
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea v-model="form.description" class="form-input" rows="2" placeholder="Optional description..."></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select v-model="form.is_active" class="form-input">
            <option :value="true">Active</option>
            <option :value="false">Inactive</option>
          </select>
        </div>
      </div>
      <template #footer>
        <button class="btn-ghost" @click="closeModals">Cancel</button>
        <button class="btn-brand" @click="saveSetting">{{ showEditModal ? 'Update' : 'Create' }}</button>
      </template>
    </Modal>

    <!-- Confirm Delete -->
    <ConfirmDialog :show="confirmDialog.show" title="Delete Setting" message="Are you sure you want to delete this setting? This action cannot be undone." type="danger" confirm-text="Delete" @confirm="confirmDelete" @cancel="confirmDialog.show = false" />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const loading = ref(false)
const activeCategory = ref('employment_types')
const showAddModal = ref(false)
const showEditModal = ref(false)
const confirmDialog = ref({ show: false, onConfirm: () => {} })
const selectedSetting = ref(null)

const categoryTabs = [
  { key: 'employment_types', label: 'Employment Types' },
  { key: 'employment_statuses', label: 'Employment Statuses' },
  { key: 'job_levels', label: 'Job Levels' },
  { key: 'grades', label: 'Grades' },
  { key: 'job_families', label: 'Job Families' },
  { key: 'job_functions', label: 'Job Functions' },
  { key: 'position_types', label: 'Position Types' },
  { key: 'unit_types', label: 'Unit Types' },
  { key: 'document_types', label: 'Document Types' },
  { key: 'lifecycle_event_types', label: 'Lifecycle Event Types' },
  { key: 'work_locations', label: 'Work Locations' },
  { key: 'cost_centers', label: 'Cost Centers' },
  { key: 'change_request_categories', label: 'Change Request Categories' },
]

const currentCategoryLabel = computed(() => categoryTabs.find(t => t.key === activeCategory.value)?.label || '')

const columns = [
  { key: 'setting_key', label: 'Name / Key' },
  { key: 'setting_value', label: 'Value' },
  { key: 'description', label: 'Description' },
  { key: 'is_active', label: 'Status' },
  { key: 'actions', label: '' },
]

const form = ref({ category: '', setting_key: '', setting_value: '', description: '', is_active: true })

const settings = ref([
  // Employment Types
  { id: 's-1', category: 'employment_types', setting_key: 'Permanent', setting_value: 'permanent', description: 'Full-time employee with no contract end date', is_active: true },
  { id: 's-2', category: 'employment_types', setting_key: 'Contract', setting_value: 'contract', description: 'Fixed-term contract employee', is_active: true },
  { id: 's-3', category: 'employment_types', setting_key: 'Probation', setting_value: 'probation', description: 'Employee in probation period', is_active: true },
  { id: 's-4', category: 'employment_types', setting_key: 'Part-time', setting_value: 'part_time', description: 'Part-time employee', is_active: false },
  // Employment Statuses
  { id: 's-5', category: 'employment_statuses', setting_key: 'Active', setting_value: 'active', description: 'Currently active employee', is_active: true },
  { id: 's-6', category: 'employment_statuses', setting_key: 'Onboarding', setting_value: 'onboarding', description: 'New employee yet to start', is_active: true },
  { id: 's-7', category: 'employment_statuses', setting_key: 'Inactive', setting_value: 'inactive', description: 'Temporarily inactive', is_active: true },
  { id: 's-8', category: 'employment_statuses', setting_key: 'Terminated', setting_value: 'terminated', description: 'Employment ended', is_active: true },
  // Grades
  { id: 's-9', category: 'grades', setting_key: 'G1 - Entry', setting_value: 'G1', description: 'Entry level grade', is_active: true },
  { id: 's-10', category: 'grades', setting_key: 'G2 - Junior', setting_value: 'G2', description: 'Junior level grade', is_active: true },
  { id: 's-11', category: 'grades', setting_key: 'G3 - Mid', setting_value: 'G3', description: 'Mid level grade', is_active: true },
  { id: 's-12', category: 'grades', setting_key: 'G4 - Senior', setting_value: 'G4', description: 'Senior level grade', is_active: true },
  { id: 's-13', category: 'grades', setting_key: 'G5 - Lead', setting_value: 'G5', description: 'Lead / Manager level grade', is_active: true },
  { id: 's-14', category: 'grades', setting_key: 'G6 - Manager', setting_value: 'G6', description: 'Manager level grade', is_active: true },
  { id: 's-15', category: 'grades', setting_key: 'G7 - Senior Manager', setting_value: 'G7', description: 'Senior Manager', is_active: true },
  { id: 's-16', category: 'grades', setting_key: 'G8 - Director', setting_value: 'G8', description: 'Director level grade', is_active: true },
  // Job Families
  { id: 's-17', category: 'job_families', setting_key: 'Human Capital', setting_value: 'HC', description: 'HR and People functions', is_active: true },
  { id: 's-18', category: 'job_families', setting_key: 'Finance', setting_value: 'FIN', description: 'Finance and Accounting', is_active: true },
  { id: 's-19', category: 'job_families', setting_key: 'Technology', setting_value: 'TECH', description: 'IT and Technology', is_active: true },
  { id: 's-20', category: 'job_families', setting_key: 'Operations', setting_value: 'OPS', description: 'Operations and Logistics', is_active: true },
  { id: 's-21', category: 'job_families', setting_key: 'Sales', setting_value: 'SALES', description: 'Sales and Marketing', is_active: true },
  { id: 's-22', category: 'job_families', setting_key: 'Legal', setting_value: 'LEGAL', description: 'Legal and Compliance', is_active: true },
  { id: 's-23', category: 'job_families', setting_key: 'Corporate', setting_value: 'CORP', description: 'Corporate Functions', is_active: true },
  // Job Functions
  { id: 's-24', category: 'job_functions', setting_key: 'HC Service', setting_value: 'HC-SVC', description: 'HC Service delivery', is_active: true },
  { id: 's-25', category: 'job_functions', setting_key: 'HC Business Partner', setting_value: 'HC-BP', description: 'HC Business partnership', is_active: true },
  { id: 's-26', category: 'job_functions', setting_key: 'Finance Accounting', setting_value: 'FIN-ACC', description: 'Financial accounting', is_active: true },
  { id: 's-27', category: 'job_functions', setting_key: 'Technology Engineering', setting_value: 'TECH-ENG', description: 'Tech engineering', is_active: true },
  // Work Locations
  { id: 's-28', category: 'work_locations', setting_key: 'Jakarta HQ', setting_value: 'JKT-HQ', description: 'Jakarta Headquarters - Jl. Sudirman', is_active: true },
  { id: 's-29', category: 'work_locations', setting_key: 'Jakarta CBD', setting_value: 'JKT-CBD', description: 'Jakarta Central Business District', is_active: true },
  { id: 's-30', category: 'work_locations', setting_key: 'Surabaya', setting_value: 'SUB', description: 'Surabaya Office', is_active: true },
  { id: 's-31', category: 'work_locations', setting_key: 'Bandung', setting_value: 'BDG', description: 'Bandung Office', is_active: true },
  { id: 's-32', category: 'work_locations', setting_key: 'Bali', setting_value: 'UOB', description: 'Bali Ubud Office', is_active: true },
  // Document Types
  { id: 's-33', category: 'document_types', setting_key: 'KTP', setting_value: 'KTP', description: 'Indonesian National ID Card', is_active: true },
  { id: 's-34', category: 'document_types', setting_key: 'NPWP', setting_value: 'NPWP', description: 'Tax ID Number', is_active: true },
  { id: 's-35', category: 'document_types', setting_key: 'Kartu Keluarga', setting_value: 'KK', description: 'Family Card', is_active: true },
  { id: 's-36', category: 'document_types', setting_key: 'Ijazah', setting_value: 'IJAZAH', description: 'Education Certificate', is_active: true },
  { id: 's-37', category: 'document_types', setting_key: 'Kontrak Kerja', setting_value: 'CONTRACT', description: 'Employment Contract', is_active: true },
  // Lifecycle Event Types
  { id: 's-38', category: 'lifecycle_event_types', setting_key: 'Transfer', setting_value: 'transfer', description: 'Movement between units', is_active: true },
  { id: 's-39', category: 'lifecycle_event_types', setting_key: 'Promotion', setting_value: 'promotion', description: 'Grade/position elevation', is_active: true },
  { id: 's-40', category: 'lifecycle_event_types', setting_key: 'Demotion', setting_value: 'demotion', description: 'Grade/position reduction', is_active: true },
  { id: 's-41', category: 'lifecycle_event_types', setting_key: 'Rotation', setting_value: 'rotation', description: 'Lateral movement', is_active: true },
  { id: 's-42', category: 'lifecycle_event_types', setting_key: 'Contract Extension', setting_value: 'contract_extension', description: 'Renewal of contract', is_active: true },
  { id: 's-43', category: 'lifecycle_event_types', setting_key: 'Resignation', setting_value: 'resignation', description: 'Voluntary termination', is_active: true },
  { id: 's-44', category: 'lifecycle_event_types', setting_key: 'Retirement', setting_value: 'retirement', description: 'End of service due to age', is_active: true },
  // Change Request Categories
  { id: 's-45', category: 'change_request_categories', setting_key: 'Personal Data', setting_value: 'personal_data', description: 'Changes to personal information', is_active: true },
  { id: 's-46', category: 'change_request_categories', setting_key: 'Employment变更', setting_value: 'employment变更', description: 'Changes to employment terms', is_active: true },
  { id: 's-47', category: 'change_request_categories', setting_key: 'Organization Assignment', setting_value: 'organization_assignment', description: 'Changes to org unit assignment', is_active: true },
  { id: 's-48', category: 'change_request_categories', setting_key: 'Position Change', setting_value: 'position_change', description: 'Changes to position or grade', is_active: true },
])

const filteredSettings = computed(() => settings.value.filter(s => s.category === activeCategory.value))

function getPlaceholder(type) {
  const placeholders = {
    employment_types: { key: 'e.g. Permanent', value: 'e.g. permanent' },
    employment_statuses: { key: 'e.g. Active', value: 'e.g. active' },
    grades: { key: 'e.g. G4 - Senior', value: 'e.g. G4' },
    job_families: { key: 'e.g. Human Capital', value: 'e.g. HC' },
    work_locations: { key: 'e.g. Jakarta HQ', value: 'e.g. JKT-HQ' },
  }
  const cat = placeholders[activeCategory.value]
  return cat ? cat[type] : ''
}

function toggleStatus(setting) { setting.is_active = !setting.is_active }

function editSetting(setting) {
  selectedSetting.value = setting
  form.value = { category: setting.category, setting_key: setting.setting_key, setting_value: setting.setting_value, description: setting.description, is_active: setting.is_active }
  showEditModal.value = true
}

function deleteSetting(setting) {
  selectedSetting.value = setting
  confirmDialog.value = {
    show: true,
    onConfirm: () => {
      settings.value = settings.value.filter(s => s.id !== setting.id)
      confirmDialog.value.show = false
    }
  }
}

function confirmDelete() { confirmDialog.value.onConfirm() }

function saveSetting() {
  if (showEditModal.value) {
    const idx = settings.value.findIndex(s => s.id === selectedSetting.value.id)
    if (idx !== -1) settings.value[idx] = { ...settings.value[idx], ...form.value }
  } else {
    settings.value.push({ id: `s-${Date.now()}`, ...form.value })
  }
  closeModals()
}

function closeModals() {
  showAddModal.value = false
  showEditModal.value = false
  form.value = { category: '', setting_key: '', setting_value: '', description: '', is_active: true }
}
</script>

<style scoped>
.page-header-content { display: flex; justify-content: space-between; align-items: center; }
.master-tabs { overflow-x: auto; white-space: nowrap; padding-bottom: 4px; }
.master-tabs .tab-item { display: inline-flex; }
.table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color); }
.table-header h3 { font-size: 16px; color: var(--text-heading); }
.record-count { font-size: 13px; color: var(--text-muted); background: var(--bg-input); padding: 4px 12px; border-radius: var(--radius-full); }
.form-stack { display: flex; flex-direction: column; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.toggle-switch { position: relative; width: 44px; height: 24px; }
.toggle-switch input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; cursor: pointer; inset: 0; background: var(--border-color); border-radius: var(--radius-full); transition: 0.3s; }
.toggle-slider:before { position: absolute; content: ''; height: 18px; width: 18px; left: 3px; bottom: 3px; background: white; border-radius: 50%; transition: 0.3s; }
.toggle-switch input:checked + .toggle-slider { background: var(--color-success); }
.toggle-switch input:checked + .toggle-slider:before { transform: translateX(20px); }
</style>