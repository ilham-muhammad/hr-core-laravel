<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <div class="page-header-content">
        <div>
          <h1>Employment Lifecycle</h1>
          <p>Track and manage employee lifecycle events</p>
        </div>
        <button class="btn-brand" @click="showCreateModal = true">
          <span>＋</span> Create Event
        </button>
      </div>
    </section>

    <!-- Filter Bar -->
    <div class="card-glass filter-bar">
      <input v-model="filters.search" type="text" class="form-input search-input" placeholder="Search by employee name or event ID..." @input="debouncedSearch" />
      <select v-model="filters.event_type" @change="loadEvents">
        <option value="">All Event Types</option>
        <option value="transfer">Transfer</option>
        <option value="promotion">Promotion</option>
        <option value="demotion">Demotion</option>
        <option value="rotation">Rotation</option>
        <option value="contract_extension">Contract Extension</option>
        <option value="contract_termination">Contract Termination</option>
        <option value="resignation">Resignation</option>
        <option value="retirement">Retirement</option>
      </select>
      <select v-model="filters.status" @change="loadEvents">
        <option value="">All Status</option>
        <option value="draft">Draft</option>
        <option value="submitted">Submitted</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
        <option value="applied">Applied</option>
      </select>
    </div>

    <!-- Data Table -->
    <div class="card-glass">
      <DataTable :columns="columns" :data="filteredEvents" :loading="loading" icon="🔄" title="No lifecycle events found" description="Create a new event to get started.">
        <template #cell-event_type="{ row }">
          <span class="event-type-badge">{{ formatEventType(row.event_type) }}</span>
        </template>
        <template #cell-status="{ row }">
          <StatusBadge :status="row.status" />
        </template>
        <template #cell-effective_date="{ row }">
          {{ formatDate(row.effective_date) }}
        </template>
        <template #cell-actions="{ row }">
          <div class="action-buttons">
            <button v-if="row.status === 'draft'" class="btn-sm btn-brand" @click.stop="submitEvent(row)">Submit</button>
            <button v-if="row.status === 'submitted'" class="btn-sm btn-approve" @click.stop="approveEvent(row)">Approve</button>
            <button v-if="row.status === 'submitted'" class="btn-sm btn-danger-ghost" @click.stop="rejectEvent(row)">Reject</button>
            <button v-if="row.status === 'approved'" class="btn-sm btn-accent" @click.stop="applyEvent(row)">Apply</button>
            <button class="btn-ghost" @click.stop="viewEvent(row)">👁️</button>
          </div>
        </template>
      </DataTable>
      <Pagination v-if="filteredEvents.length" :page="pagination.page" :total-pages="pagination.totalPages" :total="pagination.total" :per-page="pagination.limit" @page-change="setPage" />
    </div>

    <!-- Create / Edit Modal -->
    <Modal :show="showCreateModal || showEditModal" :title="showEditModal ? 'Edit Event' : 'Create Lifecycle Event'" size="lg" @close="closeModals">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Employee *</label>
          <select v-model="form.employee_id" class="form-input">
            <option value="">Select Employee</option>
            <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.full_name }} ({{ e.employee_number }})</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Event Type *</label>
          <select v-model="form.event_type" class="form-input">
            <option value="">Select Type</option>
            <option value="transfer">Transfer</option>
            <option value="promotion">Promotion</option>
            <option value="demotion">Demotion</option>
            <option value="rotation">Rotation</option>
            <option value="contract_extension">Contract Extension</option>
            <option value="contract_termination">Contract Termination</option>
            <option value="resignation">Resignation</option>
            <option value="retirement">Retirement</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">From Unit</label>
          <select v-model="form.from_unit_id" class="form-input">
            <option value="">Select Unit</option>
            <option v-for="u in orgUnits" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">To Unit</label>
          <select v-model="form.to_unit_id" class="form-input">
            <option value="">Select Unit</option>
            <option v-for="u in orgUnits" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Effective Date *</label>
          <input v-model="form.effective_date" type="date" class="form-input" />
        </div>
        <div class="form-group">
          <label class="form-label">Remarks</label>
          <textarea v-model="form.remarks" class="form-input" rows="3" placeholder="Additional remarks..."></textarea>
        </div>
      </div>
      <template #footer>
        <button class="btn-ghost" @click="closeModals">Cancel</button>
        <button class="btn-brand" @click="saveEvent">{{ showEditModal ? 'Update' : 'Create' }}</button>
      </template>
    </Modal>

    <!-- View Modal -->
    <Modal :show="showViewModal" :title="`Event: ${selectedEvent?.id || ''}`" size="lg" @close="showViewModal = false">
      <div v-if="selectedEvent" class="detail-grid">
        <div class="detail-item"><label>Event ID</label><span>{{ selectedEvent.id }}</span></div>
        <div class="detail-item"><label>Employee</label><span>{{ selectedEvent.employee_name }}</span></div>
        <div class="detail-item"><label>Event Type</label><span class="event-type-badge">{{ formatEventType(selectedEvent.event_type) }}</span></div>
        <div class="detail-item"><label>Status</label><StatusBadge :status="selectedEvent.status" /></div>
        <div class="detail-item"><label>From Unit</label><span>{{ selectedEvent.from_unit || '—' }}</span></div>
        <div class="detail-item"><label>To Unit</label><span>{{ selectedEvent.to_unit || '—' }}</span></div>
        <div class="detail-item"><label>Effective Date</label><span>{{ formatDate(selectedEvent.effective_date) }}</span></div>
        <div class="detail-item"><label>Submitted By</label><span>{{ selectedEvent.submitted_by || '—' }}</span></div>
        <div class="detail-item full-width"><label>Remarks</label><span>{{ selectedEvent.remarks || '—' }}</span></div>
      </div>
    </Modal>

    <!-- Confirm Dialog -->
    <ConfirmDialog
      :show="confirmDialog.show"
      :title="confirmDialog.title"
      :message="confirmDialog.message"
      :type="confirmDialog.type"
      :confirm-text="confirmDialog.confirmText"
      @confirm="confirmDialog.onConfirm"
      @cancel="confirmDialog.show = false"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import Pagination from '@/components/ui/Pagination.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import LoadingSpinner from '@/components/ui/LoadingSpinner.vue'

const loading = ref(false)
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showViewModal = ref(false)
const selectedEvent = ref(null)

const confirmDialog = ref({ show: false, title: '', message: '', type: 'danger', confirmText: 'Confirm', onConfirm: () => {} })

const filters = ref({ search: '', event_type: '', status: '' })
const pagination = ref({ page: 1, limit: 10, total: 0, totalPages: 1 })

const form = ref({ employee_id: '', event_type: '', from_unit_id: '', to_unit_id: '', effective_date: '', remarks: '' })

const columns = [
  { key: 'id', label: 'Event ID' },
  { key: 'employee_name', label: 'Employee' },
  { key: 'event_type', label: 'Event Type' },
  { key: 'from_unit', label: 'From Unit' },
  { key: 'to_unit', label: 'To Unit' },
  { key: 'effective_date', label: 'Effective Date' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: '' },
]

const orgUnits = [
  { id: 'ou-1', name: 'Directorate of HC' },
  { id: 'ou-2', name: 'HC Division' },
  { id: 'ou-3', name: 'Finance Division' },
  { id: 'ou-4', name: 'Technology Division' },
]

const employees = [
  { id: 'emp-1', full_name: 'Budi Santoso', employee_number: 'EMS-2024-001' },
  { id: 'emp-2', full_name: 'Dewi Rahmawati', employee_number: 'EMS-2024-002' },
  { id: 'emp-3', full_name: 'Ahmad Wijaya', employee_number: 'EMS-2024-003' },
]

const events = ref([
  { id: 'EVT-001', employee_name: 'Budi Santoso', event_type: 'transfer', from_unit: 'HC Division', to_unit: 'Finance Division', effective_date: '2025-02-01', status: 'draft', submitted_by: null, remarks: 'Transfer to support finance team expansion' },
  { id: 'EVT-002', employee_name: 'Dewi Rahmawati', event_type: 'promotion', from_unit: 'HC Division', to_unit: 'HC Division', effective_date: '2025-03-01', status: 'submitted', submitted_by: 'HR Admin', remarks: 'Promotion to Senior HRBP' },
  { id: 'EVT-003', employee_name: 'Ahmad Wijaya', event_type: 'rotation', from_unit: 'Finance Division', to_unit: 'Treasury Division', effective_date: '2025-02-15', status: 'approved', submitted_by: 'Finance Manager', remarks: 'Rotation for cross-functional exposure' },
  { id: 'EVT-004', employee_name: 'Siti Nurhaliza', event_type: 'contract_extension', from_unit: 'HC Division', to_unit: 'HC Division', effective_date: '2025-04-01', status: 'applied', submitted_by: 'HR Admin', remarks: 'Contract renewal for 1 year' },
  { id: 'EVT-005', employee_name: 'Joko Pramono', event_type: 'resignation', from_unit: 'Technology Division', to_unit: null, effective_date: '2025-01-31', status: 'rejected', submitted_by: 'Tech Lead', remarks: 'Resignation due to personal reasons' },
  { id: 'EVT-006', employee_name: 'Rina Kusuma', event_type: 'promotion', from_unit: 'Operations Division', to_unit: 'Operations Division', effective_date: '2025-03-15', status: 'draft', submitted_by: null, remarks: 'Promotion to Operations Supervisor' },
])

const filteredEvents = computed(() => {
  let result = events.value
  if (filters.value.status) result = result.filter(e => e.status === filters.value.status)
  if (filters.value.event_type) result = result.filter(e => e.event_type === filters.value.event_type)
  if (filters.value.search) {
    const q = filters.value.search.toLowerCase()
    result = result.filter(e => e.employee_name.toLowerCase().includes(q) || e.id.toLowerCase().includes(q))
  }
  return result
})

function formatEventType(type) {
  return type.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ')
}

function formatDate(date) {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
}

let searchTimer = null
function debouncedSearch() { clearTimeout(searchTimer); searchTimer = setTimeout(() => loadEvents(), 400) }
function loadEvents() {}

function setPage(p) { pagination.value.page = p; loadEvents() }

function viewEvent(evt) { selectedEvent.value = evt; showViewModal.value = true }

function submitEvent(evt) {
  evt.status = 'submitted'
  evt.submitted_by = 'HR Admin'
}

function approveEvent(evt) {
  evt.status = 'approved'
}

function rejectEvent(evt) {
  evt.status = 'rejected'
}

function applyEvent(evt) {
  confirmDialog.value = {
    show: true, title: 'Apply Event', message: `Apply event ${evt.id} for ${evt.employee_name}? This will make the change effective.`,
    type: 'success', confirmText: 'Apply',
    onConfirm: () => { evt.status = 'applied'; confirmDialog.value.show = false }
  }
}

function saveEvent() {
  console.log('Saving event', form.value)
  closeModals()
}

function closeModals() {
  showCreateModal.value = false
  showEditModal.value = false
  showViewModal.value = false
  form.value = { employee_id: '', event_type: '', from_unit_id: '', to_unit_id: '', effective_date: '', remarks: '' }
}
</script>

<style scoped>
.page-header-content { display: flex; justify-content: space-between; align-items: center; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.detail-item { display: flex; flex-direction: column; gap: 4px; }
.detail-item label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; }
.detail-item.full-width { grid-column: 1 / -1; }
.event-type-badge {
  background: rgba(31, 51, 126, 0.08);
  color: var(--color-primary);
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 12px;
  font-weight: 600;
}
.action-buttons { display: flex; gap: 6px; align-items: center; }
.btn-sm { padding: 4px 12px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 600; cursor: pointer; border: none; }
.btn-approve { background: var(--color-success); color: white; }
.btn-danger-ghost { background: transparent; color: var(--color-danger); border: 1px solid var(--color-danger); }
.btn-accent { background: var(--color-accent); color: var(--color-primary-dark); }
</style>