<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <div class="page-header-content">
        <div>
          <h1>Personnel Documents</h1>
          <p>Manage employee documents and verify their completeness</p>
        </div>
        <button class="btn-brand" @click="showUploadModal = true">
          <span>＋</span> Upload Document
        </button>
      </div>
    </section>

    <!-- Summary Cards -->
    <div class="summary-grid">
      <GlassCard class="summary-card">
        <div class="summary-icon">📄</div>
        <div class="summary-value">{{ summary.total }}</div>
        <div class="summary-label">Total Documents</div>
      </GlassCard>
      <GlassCard class="summary-card">
        <div class="summary-icon">✅</div>
        <div class="summary-value">{{ summary.verified }}</div>
        <div class="summary-label">Verified</div>
      </GlassCard>
      <GlassCard class="summary-card">
        <div class="summary-icon">⏳</div>
        <div class="summary-value">{{ summary.pending }}</div>
        <div class="summary-label">Pending Review</div>
      </GlassCard>
      <GlassCard class="summary-card">
        <div class="summary-icon">❌</div>
        <div class="summary-value">{{ summary.rejected }}</div>
        <div class="summary-label">Rejected</div>
      </GlassCard>
      <GlassCard class="summary-card">
        <div class="summary-icon">⚠️</div>
        <div class="summary-value">{{ summary.expired }}</div>
        <div class="summary-label">Expired</div>
      </GlassCard>
    </div>

    <!-- Filter Bar -->
    <div class="card-glass filter-bar">
      <input v-model="filters.search" type="text" class="form-input search-input" placeholder="Search by document name or employee..." @input="debouncedSearch" />
      <select v-model="filters.status" @change="loadDocuments">
        <option value="">All Status</option>
        <option value="missing">Missing</option>
        <option value="uploaded">Uploaded</option>
        <option value="need_review">Need Review</option>
        <option value="verified">Verified</option>
        <option value="rejected">Rejected</option>
        <option value="expired">Expired</option>
      </select>
      <select v-model="filters.type_id" @change="loadDocuments">
        <option value="">All Types</option>
        <option v-for="t in documentTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
      </select>
    </div>

    <!-- Data Table -->
    <div class="card-glass">
      <DataTable :columns="columns" :data="filteredDocuments" :loading="loading" icon="📋" title="No documents found" description="Upload a document to get started.">
        <template #cell-status="{ row }">
          <StatusBadge :status="row.status" />
        </template>
        <template #cell-issue_date="{ row }">
          {{ formatDate(row.issue_date) }}
        </template>
        <template #cell-expiry_date="{ row }">
          <span :style="{ color: isExpiringSoon(row.expiry_date) ? 'var(--color-warning)' : 'inherit' }">
            {{ row.expiry_date ? formatDate(row.expiry_date) : '—' }}
          </span>
        </template>
        <template #cell-actions="{ row }">
          <div class="action-buttons">
            <button v-if="row.status === 'uploaded' || row.status === 'need_review'" class="btn-sm btn-approve" @click.stop="verifyDoc(row)">Verify</button>
            <button v-if="row.status === 'uploaded' || row.status === 'need_review'" class="btn-sm btn-danger-ghost" @click.stop="rejectDoc(row)">Reject</button>
            <button class="btn-ghost" @click.stop="viewDoc(row)">👁️</button>
          </div>
        </template>
      </DataTable>
      <Pagination v-if="filteredDocuments.length" :page="pagination.page" :total-pages="pagination.totalPages" :total="pagination.total" :per-page="pagination.limit" @page-change="setPage" />
    </div>

    <!-- Upload Modal -->
    <Modal :show="showUploadModal" title="Upload Document" size="lg" @close="showUploadModal = false">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Employee *</label>
          <select v-model="form.employee_id" class="form-input">
            <option value="">Select Employee</option>
            <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.full_name }} ({{ e.employee_number }})</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Document Type *</label>
          <select v-model="form.document_type_id" class="form-input">
            <option value="">Select Type</option>
            <option v-for="t in documentTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Document Name *</label>
          <input v-model="form.document_name" type="text" class="form-input" placeholder="KTP" />
        </div>
        <div class="form-group">
          <label class="form-label">Document Number</label>
          <input v-model="form.document_number" type="text" class="form-input" placeholder="3375082101800001" />
        </div>
        <div class="form-group">
          <label class="form-label">Issue Date</label>
          <input v-model="form.issue_date" type="date" class="form-input" />
        </div>
        <div class="form-group">
          <label class="form-label">Expiry Date</label>
          <input v-model="form.expiry_date" type="date" class="form-input" />
        </div>
        <div class="form-group full-width">
          <label class="form-label">File</label>
          <input type="file" class="form-input" @change="handleFileChange" />
        </div>
      </div>
      <template #footer>
        <button class="btn-ghost" @click="showUploadModal = false">Cancel</button>
        <button class="btn-brand" @click="uploadDocument">Upload</button>
      </template>
    </Modal>

    <!-- View Document Modal -->
    <Modal :show="showViewModal" :title="selectedDoc?.document_name || 'Document'" size="lg" @close="showViewModal = false">
      <div v-if="selectedDoc" class="detail-grid">
        <div class="detail-item"><label>Document Name</label><span>{{ selectedDoc.document_name }}</span></div>
        <div class="detail-item"><label>Employee</label><span>{{ selectedDoc.employee_name }}</span></div>
        <div class="detail-item"><label>Type</label><span>{{ selectedDoc.type }}</span></div>
        <div class="detail-item"><label>Status</label><StatusBadge :status="selectedDoc.status" /></div>
        <div class="detail-item"><label>Document Number</label><span>{{ selectedDoc.document_number || '—' }}</span></div>
        <div class="detail-item"><label>Issue Date</label><span>{{ formatDate(selectedDoc.issue_date) }}</span></div>
        <div class="detail-item"><label>Expiry Date</label><span>{{ selectedDoc.expiry_date ? formatDate(selectedDoc.expiry_date) : '—' }}</span></div>
        <div class="detail-item"><label>Verified By</label><span>{{ selectedDoc.verified_by || '—' }}</span></div>
        <div class="detail-item full-width"><label>Remarks</label><span>{{ selectedDoc.remarks || '—' }}</span></div>
      </div>
    </Modal>

    <!-- Confirm Dialog -->
    <ConfirmDialog :show="confirmDialog.show" :title="confirmDialog.title" :message="confirmDialog.message" :type="confirmDialog.type" :confirm-text="confirmDialog.confirmText" @confirm="confirmDialog.onConfirm" @cancel="confirmDialog.show = false" />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import GlassCard from '@/components/ui/GlassCard.vue'
import DataTable from '@/components/ui/DataTable.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import Modal from '@/components/ui/Modal.vue'
import Pagination from '@/components/ui/Pagination.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'

const loading = ref(false)
const showUploadModal = ref(false)
const showViewModal = ref(false)
const selectedDoc = ref(null)
const confirmDialog = ref({ show: false, title: '', message: '', type: 'danger', confirmText: 'Confirm', onConfirm: () => {} })

const filters = ref({ search: '', status: '', type_id: '' })
const pagination = ref({ page: 1, limit: 10, total: 0, totalPages: 1 })
const form = ref({ employee_id: '', document_type_id: '', document_name: '', document_number: '', issue_date: '', expiry_date: '', file: null })

const columns = [
  { key: 'document_name', label: 'Document Name' },
  { key: 'employee_name', label: 'Employee' },
  { key: 'type', label: 'Type' },
  { key: 'status', label: 'Status' },
  { key: 'issue_date', label: 'Issued Date' },
  { key: 'expiry_date', label: 'Expiry Date' },
  { key: 'actions', label: '' },
]

const documentTypes = [
  { id: 'dt-1', name: 'KTP' },
  { id: 'dt-2', name: 'NPWP' },
  { id: 'dt-3', name: 'Kartu Keluarga' },
  { id: 'dt-4', name: 'Ijazah' },
  { id: 'dt-5', name: 'Kontrak Kerja' },
  { id: 'dt-6', name: 'Sertifikat' },
]

const employees = [
  { id: 'emp-1', full_name: 'Budi Santoso', employee_number: 'EMS-2024-001' },
  { id: 'emp-2', full_name: 'Dewi Rahmawati', employee_number: 'EMS-2024-002' },
]

const documents = ref([
  { id: 'doc-1', document_name: 'KTP', employee_name: 'Budi Santoso', type: 'KTP', status: 'verified', document_number: '3375082101800001', issue_date: '2018-03-15', expiry_date: '2028-03-15', verified_by: 'HR Admin', remarks: null },
  { id: 'doc-2', document_name: 'NPWP', employee_name: 'Budi Santoso', type: 'NPWP', status: 'verified', document_number: '01.234.567.8-901.000', issue_date: '2018-06-01', expiry_date: null, verified_by: 'HR Admin', remarks: null },
  { id: 'doc-3', document_name: 'Ijazah S1', employee_name: 'Dewi Rahmawati', type: 'Ijazah', status: 'need_review', document_number: 'UGM-2015-12345', issue_date: '2015-07-20', expiry_date: null, verified_by: null, remarks: null },
  { id: 'doc-4', document_name: 'Kontrak Kerja', employee_name: 'Dewi Rahmawati', type: 'Kontrak Kerja', status: 'uploaded', document_number: 'KT-2024-002', issue_date: '2024-01-15', expiry_date: '2025-01-14', verified_by: null, remarks: null },
  { id: 'doc-5', document_name: 'KTP', employee_name: 'Ahmad Wijaya', type: 'KTP', status: 'missing', document_number: null, issue_date: null, expiry_date: null, verified_by: null, remarks: 'Employee has not uploaded ID card' },
  { id: 'doc-6', document_name: 'Sertifikat Training', employee_name: 'Siti Nurhaliza', type: 'Sertifikat', status: 'expired', document_number: 'TRN-2022-001', issue_date: '2022-05-10', expiry_date: '2024-05-10', verified_by: 'HR Admin', remarks: null },
])

const summary = computed(() => ({
  total: documents.value.length,
  verified: documents.value.filter(d => d.status === 'verified').length,
  pending: documents.value.filter(d => d.status === 'need_review' || d.status === 'uploaded').length,
  rejected: documents.value.filter(d => d.status === 'rejected').length,
  expired: documents.value.filter(d => d.status === 'expired').length,
}))

const filteredDocuments = computed(() => {
  let result = documents.value
  if (filters.value.status) result = result.filter(d => d.status === filters.value.status)
  if (filters.value.type_id) result = result.filter(d => d.type_id === filters.value.type_id)
  if (filters.value.search) {
    const q = filters.value.search.toLowerCase()
    result = result.filter(d => d.document_name.toLowerCase().includes(q) || d.employee_name.toLowerCase().includes(q))
  }
  return result
})

function formatDate(date) {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })
}

function isExpiringSoon(date) {
  if (!date) return false
  const days = (new Date(date) - new Date()) / (1000 * 60 * 60 * 24)
  return days > 0 && days < 30
}

function debouncedSearch() {}
function loadDocuments() {}
function setPage(p) { pagination.value.page = p }

function handleFileChange(e) { form.value.file = e.target.files[0] }

function verifyDoc(doc) {
  confirmDialog.value = {
    show: true, title: 'Verify Document', message: `Verify ${doc.document_name} for ${doc.employee_name}?`,
    type: 'success', confirmText: 'Verify',
    onConfirm: () => { doc.status = 'verified'; doc.verified_by = 'HR Admin'; confirmDialog.value.show = false }
  }
}

function rejectDoc(doc) {
  confirmDialog.value = {
    show: true, title: 'Reject Document', message: `Reject ${doc.document_name}?`,
    type: 'danger', confirmText: 'Reject',
    onConfirm: () => { doc.status = 'rejected'; confirmDialog.value.show = false }
  }
}

function viewDoc(doc) { selectedDoc.value = doc; showViewModal.value = true }

function uploadDocument() {
  console.log('Uploading', form.value)
  showUploadModal.value = false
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
.action-buttons { display: flex; gap: 6px; align-items: center; }
.btn-sm { padding: 4px 12px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 600; cursor: pointer; border: none; }
.btn-approve { background: var(--color-success); color: white; }
.btn-danger-ghost { background: transparent; color: var(--color-danger); border: 1px solid var(--color-danger); }
.summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 20px; }
.summary-card { text-align: center; padding: 20px; }
.summary-icon { font-size: 28px; margin-bottom: 8px; }
.summary-value { font-size: 32px; font-weight: 700; color: var(--color-primary); }
.summary-label { font-size: 12px; color: var(--text-secondary); margin-top: 4px; }
</style>