<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <div class="page-header-content">
        <div>
          <h1>HR Data Change Request</h1>
          <p>Submit and manage employee data change requests</p>
        </div>
        <button class="btn-brand" @click="showCreateModal = true">
          <span>＋</span> New Request
        </button>
      </div>
    </section>

    <!-- Filter Bar -->
    <div class="card-glass filter-bar">
      <input v-model="filters.search" type="text" class="form-input search-input" placeholder="Search by request # or employee name..." @input="debouncedSearch" />
      <select v-model="filters.status" @change="loadRequests">
        <option value="">All Status</option>
        <option value="draft">Draft</option>
        <option value="submitted">Submitted</option>
        <option value="under_review">Under Review</option>
        <option value="need_revision">Need Revision</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
        <option value="applied">Applied</option>
      </select>
      <select v-model="filters.category" @change="loadRequests">
        <option value="">All Categories</option>
        <option value="personal_data">Personal Data</option>
        <option value="employment变更">Employment变更</option>
        <option value="organization_assignment">Organization Assignment</option>
        <option value="position_change">Position Change</option>
        <option value="document_update">Document Update</option>
      </select>
    </div>

    <!-- Data Table -->
    <div class="card-glass">
      <DataTable :columns="columns" :data="filteredRequests" :loading="loading" icon="📋" title="No change requests found" description="Create a new request to get started.">
        <template #cell-status="{ row }">
          <StatusBadge :status="row.status" />
        </template>
        <template #cell-submitted_at="{ row }">
          {{ formatDateTime(row.submitted_at) }}
        </template>
        <template #cell-actions="{ row }">
          <div class="action-buttons">
            <button v-if="row.status === 'draft'" class="btn-sm btn-brand" @click.stop="submitRequest(row)">Submit</button>
            <button v-if="row.status === 'submitted'" class="btn-sm btn-info" @click.stop="reviewRequest(row)">Review</button>
            <button v-if="row.status === 'under_review'" class="btn-sm btn-approve" @click.stop="approveRequest(row)">Approve</button>
            <button v-if="row.status === 'under_review'" class="btn-sm btn-danger-ghost" @click.stop="rejectRequest(row)">Reject</button>
            <button v-if="row.status === 'approved'" class="btn-sm btn-accent" @click.stop="applyRequest(row)">Apply</button>
            <button class="btn-ghost" @click.stop="viewRequest(row)">👁️</button>
          </div>
        </template>
      </DataTable>
      <Pagination v-if="filteredRequests.length" :page="pagination.page" :total-pages="pagination.totalPages" :total="pagination.total" :per-page="pagination.limit" @page-change="setPage" />
    </div>

    <!-- Create / Edit Modal -->
    <Modal :show="showCreateModal || showEditModal" :title="showEditModal ? 'Edit Request' : 'New Change Request'" size="xl" @close="closeModals">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Employee *</label>
          <select v-model="form.employee_id" class="form-input">
            <option value="">Select Employee</option>
            <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.full_name }} ({{ e.employee_number }})</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Category *</label>
          <select v-model="form.category" class="form-input">
            <option value="">Select Category</option>
            <option value="personal_data">Personal Data</option>
            <option value="employment变更">Employment变更</option>
            <option value="organization_assignment">Organization Assignment</option>
            <option value="position_change">Position Change</option>
            <option value="document_update">Document Update</option>
          </select>
        </div>
        <div class="form-group full-width">
          <label class="form-label">Reason for Change *</label>
          <textarea v-model="form.reason" class="form-input" rows="3" placeholder="Explain the reason for this change request..."></textarea>
        </div>
      </div>

      <!-- Change Items -->
      <div class="change-items-section">
        <div class="section-header">
          <h3>Field Changes</h3>
          <button class="btn-ghost btn-sm" @click="addItem">＋ Add Field</button>
        </div>
        <div v-for="(item, index) in form.items" :key="index" class="change-item-row">
          <select v-model="item.field_name" class="form-input">
            <option value="">Select Field</option>
            <option value="full_name">Full Name</option>
            <option value="corporate_email">Corporate Email</option>
            <option value="employment_type">Employment Type</option>
            <option value="employment_status">Employment Status</option>
            <option value="unit">Organization Unit</option>
            <option value="position">Position</option>
            <option value="grade">Grade</option>
            <option value="work_location">Work Location</option>
            <option value="national_id">National ID</option>
            <option value="npwp">NPWP</option>
          </select>
          <input v-model="item.old_value" type="text" class="form-input" placeholder="Old Value" />
          <input v-model="item.new_value" type="text" class="form-input" placeholder="New Value" />
          <button class="btn-ghost btn-danger" @click="removeItem(index)">🗑️</button>
        </div>
      </div>
      <template #footer>
        <button class="btn-ghost" @click="closeModals">Cancel</button>
        <button class="btn-brand" @click="saveRequest">{{ showEditModal ? 'Update' : 'Create' }}</button>
      </template>
    </Modal>

    <!-- View Request Modal -->
    <Modal :show="showViewModal" :title="`Request: ${selectedRequest?.request_number || ''}`" size="xl" @close="showViewModal = false">
      <div v-if="selectedRequest" class="detail-section">
        <div class="detail-grid">
          <div class="detail-item"><label>Request #</label><span>{{ selectedRequest.request_number }}</span></div>
          <div class="detail-item"><label>Employee</label><span>{{ selectedRequest.employee_name }}</span></div>
          <div class="detail-item"><label>Category</label><span>{{ formatCategory(selectedRequest.category) }}</span></div>
          <div class="detail-item"><label>Status</label><StatusBadge :status="selectedRequest.status" /></div>
          <div class="detail-item"><label>Submitted By</label><span>{{ selectedRequest.submitted_by || '—' }}</span></div>
          <div class="detail-item"><label>Submitted At</label><span>{{ formatDateTime(selectedRequest.submitted_at) }}</span></div>
          <div class="detail-item full-width"><label>Reason</label><span>{{ selectedRequest.reason || '—' }}</span></div>
        </div>
        <h4 style="margin-top: 20px; margin-bottom: 12px;">Field Changes</h4>
        <table class="data-table">
          <thead>
            <tr><th>Field</th><th>Old Value</th><th>New Value</th></tr>
          </thead>
          <tbody>
            <tr v-for="(item, idx) in selectedRequest.items" :key="idx">
              <td>{{ item.field_name }}</td>
              <td><span class="old-value">{{ item.old_value || '—' }}</span></td>
              <td><span class="new-value">{{ item.new_value || '—' }}</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </Modal>

    <!-- Confirm Dialog -->
    <ConfirmDialog :show="confirmDialog.show" :title="confirmDialog.title" :message="confirmDialog.message" :type="confirmDialog.type" :confirm-text="confirmDialog.confirmText" @confirm="confirmDialog.onConfirm" @cancel="confirmDialog.show = false" />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import Pagination from '@/components/ui/Pagination.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'

const loading = ref(false)
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showViewModal = ref(false)
const selectedRequest = ref(null)
const confirmDialog = ref({ show: false, title: '', message: '', type: 'danger', confirmText: 'Confirm', onConfirm: () => {} })

const filters = ref({ search: '', status: '', category: '' })
const pagination = ref({ page: 1, limit: 10, total: 0, totalPages: 1 })

const form = ref({ employee_id: '', category: '', reason: '', items: [{ field_name: '', old_value: '', new_value: '' }] })

const columns = [
  { key: 'request_number', label: 'Request #' },
  { key: 'employee_name', label: 'Employee' },
  { key: 'category', label: 'Category' },
  { key: 'status', label: 'Status' },
  { key: 'submitted_by', label: 'Submitted By' },
  { key: 'submitted_at', label: 'Submitted At' },
  { key: 'actions', label: '' },
]

const employees = [
  { id: 'emp-1', full_name: 'Budi Santoso', employee_number: 'EMS-2024-001' },
  { id: 'emp-2', full_name: 'Dewi Rahmawati', employee_number: 'EMS-2024-002' },
  { id: 'emp-3', full_name: 'Ahmad Wijaya', employee_number: 'EMS-2024-003' },
]

const requests = ref([
  { id: 'cr-1', request_number: 'CR-2025-001', employee_name: 'Budi Santoso', category: 'personal_data', status: 'draft', submitted_by: null, submitted_at: null, reason: 'Update residential address after moving to新的城市', items: [{ field_name: 'address', old_value: 'Jl. Merdeka No.10 Jakarta', new_value: 'Jl. Sudirman No.88 Jakarta' }] },
  { id: 'cr-2', request_number: 'CR-2025-002', employee_name: 'Dewi Rahmawati', category: 'position_change', status: 'submitted', submitted_by: 'HR Admin', submitted_at: '2025-01-15 10:30:00', reason: 'Promotion to Senior HRBP after annual review', items: [{ field_name: 'position', old_value: 'HRBP G4', new_value: 'Senior HRBP G5' }, { field_name: 'grade', old_value: 'G4', new_value: 'G5' }] },
  { id: 'cr-3', request_number: 'CR-2025-003', employee_name: 'Ahmad Wijaya', category: 'organization_assignment', status: 'under_review', submitted_by: 'Finance Manager', submitted_at: '2025-01-14 08:15:00', reason: 'Transfer from Finance to Treasury division', items: [{ field_name: 'unit', old_value: 'Finance Division', new_value: 'Treasury Division' }] },
  { id: 'cr-4', request_number: 'CR-2025-004', employee_name: 'Siti Nurhaliza', category: 'employment变更', status: 'approved', submitted_by: 'HR Admin', submitted_at: '2025-01-13 14:00:00', reason: 'Contract extension for 1 year', items: [{ field_name: 'employment_type', old_value: 'Contract', new_value: 'Permanent' }] },
  { id: 'cr-5', request_number: 'CR-2025-005', employee_name: 'Joko Pramono', category: 'personal_data', status: 'rejected', submitted_by: 'HR Admin', submitted_at: '2025-01-12 09:00:00', reason: 'Update NPWP number', items: [{ field_name: 'npwp', old_value: '01.111.111.1-111.111', new_value: '02.222.222.2-222.222' }] },
  { id: 'cr-6', request_number: 'CR-2025-006', employee_name: 'Rina Kusuma', category: 'document_update', status: 'applied', submitted_by: 'HR Admin', submitted_at: '2025-01-10 11:30:00', reason: 'Upload new diploma scan', items: [{ field_name: 'ijazah', old_value: 'S1-2018-scan.pdf', new_value: 'S1-2024-update.pdf' }] },
])

const filteredRequests = computed(() => {
  let result = requests.value
  if (filters.value.status) result = result.filter(r => r.status === filters.value.status)
  if (filters.value.category) result = result.filter(r => r.category === filters.value.category)
  if (filters.value.search) {
    const q = filters.value.search.toLowerCase()
    result = result.filter(r => r.request_number.toLowerCase().includes(q) || r.employee_name.toLowerCase().includes(q))
  }
  return result
})

function formatCategory(cat) { return cat.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ') }
function formatDateTime(dt) { if (!dt) return '—'; return new Date(dt).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }

let searchTimer = null
function debouncedSearch() { clearTimeout(searchTimer); searchTimer = setTimeout(() => loadRequests(), 400) }
function loadRequests() {}
function setPage(p) { pagination.value.page = p }

function addItem() { form.value.items.push({ field_name: '', old_value: '', new_value: '' }) }
function removeItem(index) { form.value.items.splice(index, 1) }

function submitRequest(req) { req.status = 'submitted'; req.submitted_by = 'HR Admin'; req.submitted_at = new Date().toISOString() }
function reviewRequest(req) { req.status = 'under_review' }
function approveRequest(req) { req.status = 'approved' }
function rejectRequest(req) {
  confirmDialog.value = {
    show: true, title: 'Reject Request', message: `Reject request ${req.request_number}?`,
    type: 'danger', confirmText: 'Reject',
    onConfirm: () => { req.status = 'rejected'; confirmDialog.value.show = false }
  }
}
function applyRequest(req) {
  confirmDialog.value = {
    show: true, title: 'Apply Request', message: `Apply request ${req.request_number}? This will update employee data.`,
    type: 'success', confirmText: 'Apply',
    onConfirm: () => { req.status = 'applied'; confirmDialog.value.show = false }
  }
}

function viewRequest(req) { selectedRequest.value = req; showViewModal.value = true }

function saveRequest() {
  console.log('Saving request', form.value)
  closeModals()
}

function closeModals() {
  showCreateModal.value = false
  showEditModal.value = false
  showViewModal.value = false
  form.value = { employee_id: '', category: '', reason: '', items: [{ field_name: '', old_value: '', new_value: '' }] }
}
</script>

<style scoped>
.page-header-content { display: flex; justify-content: space-between; align-items: center; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full-width { grid-column: 1 / -1; }
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.detail-item { display: flex; flex-direction: column; gap: 4px; }
.detail-item label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; }
.detail-item.full-width { grid-column: 1 / -1; }
.change-items-section { margin-top: 24px; border-top: 1px solid var(--border-color); padding-top: 16px; }
.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.section-header h3 { font-size: 14px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; }
.change-item-row { display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 12px; margin-bottom: 12px; }
.action-buttons { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
.btn-sm { padding: 4px 12px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 600; cursor: pointer; border: none; }
.btn-info { background: var(--color-info); color: white; }
.btn-approve { background: var(--color-success); color: white; }
.btn-danger-ghost { background: transparent; color: var(--color-danger); border: 1px solid var(--color-danger); }
.btn-accent { background: var(--color-accent); color: var(--color-primary-dark); }
.old-value { color: var(--text-muted); text-decoration: line-through; }
.new-value { color: var(--color-success); font-weight: 600; }
</style>