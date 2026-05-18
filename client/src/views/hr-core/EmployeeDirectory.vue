<template>
  <div class="page-container">
    <!-- Page Header -->
    <section class="card-glass page-header">
      <h1>Employee Directory</h1>
      <p>Manage and view all employee records</p>
    </section>

    <!-- Filter Bar -->
    <div class="card-glass filter-bar">
      <input
        v-model="filters.search"
        type="text"
        class="form-input search-input"
        placeholder="Search by name or employee ID..."
        @input="debouncedSearch"
      />
      <select v-model="filters.status" @change="loadEmployees">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
        <option value="onboarding">Onboarding</option>
      </select>
      <select v-model="filters.employment_type" @change="loadEmployees">
        <option value="">All Types</option>
        <option value="permanent">Permanent</option>
        <option value="contract">Contract</option>
        <option value="probation">Probation</option>
      </select>
    </div>

    <!-- Data Table -->
    <div class="card-glass">
      <LoadingSpinner v-if="loading" />
      <DataTable
        v-else
        :columns="columns"
        :data="employees"
        :loading="loading"
        :icon="📭"
        title="No employees found"
        description="Try adjusting your search or filter criteria."
        @row-click="openProfile"
      >
        <template #cell-name="{ row }">
          <div style="font-weight: 600; color: var(--text-heading);">{{ row.name }}</div>
          <div style="font-size: 12px; color: var(--text-muted);">{{ row.employee_id }}</div>
        </template>
        <template #cell-status="{ row }">
          <StatusBadge :status="row.status">{{ row.status }}</StatusBadge>
        </template>
        <template #cell-data_percent="{ row }">
          <div style="display: flex; align-items: center; gap: 8px;">
            <div style="flex: 1; height: 6px; background: var(--border-color); border-radius: 999px; overflow: hidden;">
              <div :style="{ width: row.data_percent + '%', height: '100%', background: row.data_percent >= 80 ? 'var(--color-success)' : row.data_percent >= 50 ? 'var(--color-warning)' : 'var(--color-danger)', borderRadius: '999px' }"></div>
            </div>
            <span style="font-size: 12px; font-weight: 600; min-width: 36px;">{{ row.data_percent }}%</span>
          </div>
        </template>
        <template #cell-actions="{ row }">
          <button class="btn-ghost" @click.stop="openProfile(row)">👁️</button>
        </template>
      </DataTable>

      <!-- Pagination -->
      <Pagination
        v-if="!loading && employees.length"
        :page="pagination.page"
        :total-pages="pagination.totalPages"
        :total="pagination.total"
        :per-page="pagination.limit"
        @page-change="setPage"
      />
    </div>

    <!-- Employee Profile Modal -->
    <Modal :show="profileOpen" :title="selectedEmployee?.name || 'Employee Profile'" size="xl" @close="profileOpen = false">
      <div v-if="selectedEmployee">
        <!-- Tabs -->
        <div class="tabs">
          <button
            v-for="tab in profileTabs"
            :key="tab"
            :class="['tab-item', { active: activeTab === tab }]"
            @click="activeTab = tab"
          >
            {{ tab }}
          </button>
        </div>

        <!-- Tab Content -->
        <div style="padding: 24px;">
          <!-- Overview -->
          <div v-if="activeTab === 'Overview'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Employee ID</div>
                <div style="font-weight: 600;">{{ selectedEmployee.employee_id }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Status</div>
                <StatusBadge :status="selectedEmployee.status">{{ selectedEmployee.status }}</StatusBadge>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Unit</div>
                <div style="font-weight: 600;">{{ selectedEmployee.unit }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Position</div>
                <div style="font-weight: 600;">{{ selectedEmployee.position }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Employment Type</div>
                <div style="font-weight: 600;">{{ selectedEmployee.employment_type }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Grade</div>
                <div style="font-weight: 600;">{{ selectedEmployee.grade }}</div>
              </div>
            </div>
          </div>

          <!-- Personal -->
          <div v-if="activeTab === 'Personal'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Full Name</div>
                <div style="font-weight: 600;">{{ selectedEmployee.name }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Email</div>
                <div style="font-weight: 600;">{{ selectedEmployee.email }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Phone</div>
                <div style="font-weight: 600;">{{ selectedEmployee.phone || '—' }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Date of Birth</div>
                <div style="font-weight: 600;">{{ selectedEmployee.dob || '—' }}</div>
              </div>
            </div>
          </div>

          <!-- Employment -->
          <div v-if="activeTab === 'Employment'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Join Date</div>
                <div style="font-weight: 600;">{{ selectedEmployee.join_date || '—' }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Contract End</div>
                <div style="font-weight: 600;">{{ selectedEmployee.contract_end || '—' }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Employment Type</div>
                <div style="font-weight: 600;">{{ selectedEmployee.employment_type }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Work Location</div>
                <div style="font-weight: 600;">{{ selectedEmployee.work_location || '—' }}</div>
              </div>
            </div>
          </div>

          <!-- Organization -->
          <div v-if="activeTab === 'Organization'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Unit</div>
                <div style="font-weight: 600;">{{ selectedEmployee.unit }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Position</div>
                <div style="font-weight: 600;">{{ selectedEmployee.position }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Grade</div>
                <div style="font-weight: 600;">{{ selectedEmployee.grade }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Reports To</div>
                <div style="font-weight: 600;">{{ selectedEmployee.reports_to || '—' }}</div>
              </div>
            </div>
          </div>

          <!-- Documents -->
          <div v-if="activeTab === 'Documents'">
            <div style="text-align: center; color: var(--text-muted); padding: 32px;">Document list will be shown here</div>
          </div>

          <!-- History -->
          <div v-if="activeTab === 'History'">
            <div style="text-align: center; color: var(--text-muted); padding: 32px;">Employment history will be shown here</div>
          </div>

          <!-- Account -->
          <div v-if="activeTab === 'Account'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Email</div>
                <div style="font-weight: 600;">{{ selectedEmployee.email }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Account Status</div>
                <StatusBadge :status="selectedEmployee.account_status || 'active'">{{ selectedEmployee.account_status || 'Active' }}</StatusBadge>
              </div>
            </div>
          </div>

          <!-- Audit -->
          <div v-if="activeTab === 'Audit'">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Created At</div>
                <div style="font-weight: 600;">{{ selectedEmployee.created_at || '—' }}</div>
              </div>
              <div>
                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Last Updated</div>
                <div style="font-weight: 600;">{{ selectedEmployee.updated_at || '—' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import GlassCard from '@/components/ui/GlassCard.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import DataTable from '@/components/ui/DataTable.vue'
import LoadingSpinner from '@/components/ui/LoadingSpinner.vue'
import Modal from '@/components/ui/Modal.vue'
import Pagination from '@/components/ui/Pagination.vue'
import hrCoreService from '@/services/hrCoreService'

const loading = ref(false)
const employees = ref([])
const pagination = reactive({ page: 1, limit: 10, total: 0, totalPages: 0 })
const filters = reactive({ search: '', status: '', employment_type: '' })
const profileOpen = ref(false)
const selectedEmployee = ref(null)
const activeTab = ref('Overview')
const profileTabs = ['Overview', 'Personal', 'Employment', 'Organization', 'Documents', 'History', 'Account', 'Audit']

const columns = [
  { key: 'name', label: 'Name' },
  { key: 'unit', label: 'Unit' },
  { key: 'position', label: 'Position' },
  { key: 'grade', label: 'Grade' },
  { key: 'employment_type', label: 'Type' },
  { key: 'status', label: 'Status' },
  { key: 'email', label: 'Email' },
  { key: 'data_percent', label: 'Data %' },
  { key: 'actions', label: 'Actions' },
]

// Mock data for development
const mockEmployees = [
  { employee_id: 'EMP-001', name: 'Ahmad Wijaya', unit: 'Finance', position: 'Finance Manager', grade: 'M2', employment_type: 'Permanent', status: 'active', email: 'ahmad.wijaya@sapa.com', data_percent: 95, phone: '+62 812 3456 7890', dob: '1990-03-15', join_date: '2018-06-01', contract_end: null, work_location: 'Jakarta HQ', reports_to: 'CFO', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-11-20' },
  { employee_id: 'EMP-002', name: 'Siti Nurhaliza', unit: 'Human Capital', position: 'HC Business Partner', grade: 'M1', employment_type: 'Permanent', status: 'active', email: 'siti.nurhaliza@sapa.com', data_percent: 88, phone: '+62 813 4567 8901', dob: '1992-07-22', join_date: '2019-03-15', contract_end: null, work_location: 'Jakarta HQ', reports_to: 'Head of HC', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-10-05' },
  { employee_id: 'EMP-003', name: 'Budi Santoso', unit: 'Information Technology', position: 'System Administrator', grade: 'S2', employment_type: 'Contract', status: 'active', email: 'budi.santoso@sapa.com', data_percent: 72, phone: '+62 814 5678 9012', dob: '1995-11-08', join_date: '2021-08-01', contract_end: '2025-07-31', work_location: 'Jakarta HQ', reports_to: 'IT Manager', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-09-12' },
  { employee_id: 'EMP-004', name: 'Dewi Lestari', unit: 'Operations', position: 'Operations Supervisor', grade: 'S1', employment_type: 'Permanent', status: 'active', email: 'dewi.lestari@sapa.com', data_percent: 91, phone: '+62 815 6789 0123', dob: '1991-05-30', join_date: '2017-02-20', contract_end: null, work_location: 'Surabaya', reports_to: 'Ops Manager', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-08-30' },
  { employee_id: 'EMP-005', name: 'Rizky Ramadhan', unit: 'Finance', position: 'Accountant', grade: 'S1', employment_type: 'Probation', status: 'onboarding', email: 'rizky.ramadhan@sapa.com', data_percent: 45, phone: '+62 816 7890 1234', dob: '1997-09-12', join_date: '2025-01-06', contract_end: '2025-07-05', work_location: 'Jakarta HQ', reports_to: 'Finance Manager', account_status: 'pending', created_at: '2025-01-06', updated_at: '2025-01-06' },
  { employee_id: 'EMP-006', name: 'Putri Ayu Wulandari', unit: 'Human Capital', position: 'Recruitment Specialist', grade: 'S2', employment_type: 'Permanent', status: 'active', email: 'putri.ayu@sapa.com', data_percent: 83, phone: '+62 817 8901 2345', dob: '1993-12-18', join_date: '2020-11-01', contract_end: null, work_location: 'Jakarta HQ', reports_to: 'Head of HC', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-12-01' },
  { employee_id: 'EMP-007', name: 'Andi Prasetyo', unit: 'Information Technology', position: 'Developer', grade: 'S2', employment_type: 'Contract', status: 'active', email: 'andi.prasetyo@sapa.com', data_percent: 67, phone: '+62 818 9012 3456', dob: '1994-04-25', join_date: '2022-03-15', contract_end: '2025-03-14', work_location: 'Jakarta HQ', reports_to: 'IT Manager', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-07-20' },
  { employee_id: 'EMP-008', name: 'Maya Putri Sundari', unit: 'Legal & Compliance', position: 'Legal Officer', grade: 'S1', employment_type: 'Permanent', status: 'inactive', email: 'maya.putri@sapa.com', data_percent: 55, phone: '+62 819 0123 4567', dob: '1989-08-03', join_date: '2016-01-10', contract_end: null, work_location: 'Jakarta HQ', reports_to: 'Legal Manager', account_status: 'inactive', created_at: '2023-01-15', updated_at: '2024-05-15' },
  { employee_id: 'EMP-009', name: 'Fajar Nugroho', unit: 'Operations', position: 'Field Coordinator', grade: 'S1', employment_type: 'Contract', status: 'active', email: 'fajar.nugroho@sapa.com', data_percent: 79, phone: '+62 820 1234 5678', dob: '1996-02-14', join_date: '2023-05-01', contract_end: '2025-04-30', work_location: 'Bandung', reports_to: 'Ops Manager', account_status: 'active', created_at: '2023-05-01', updated_at: '2024-10-18' },
  { employee_id: 'EMP-010', name: 'Rini Rahmawati', unit: 'Finance', position: 'Finance Analyst', grade: 'S1', employment_type: 'Permanent', status: 'active', email: 'rini.rahmawati@sapa.com', data_percent: 92, phone: '+62 821 2345 6789', dob: '1993-06-20', join_date: '2019-09-02', contract_end: null, work_location: 'Jakarta HQ', reports_to: 'Finance Manager', account_status: 'active', created_at: '2023-01-15', updated_at: '2024-11-25' },
]

let searchTimer = null
function debouncedSearch() {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => { pagination.page = 1; loadEmployees() }, 400)
}

async function loadEmployees() {
  loading.value = true
  try {
    const res = await hrCoreService.getEmployees({ page: pagination.page, limit: pagination.limit, ...filters })
    if (res.data?.data) {
      employees.value = res.data.data
      pagination.total = res.data.meta?.total || 0
      pagination.totalPages = Math.ceil(pagination.total / pagination.limit)
    } else {
      // Use mock data
      let filtered = [...mockEmployees]
      if (filters.search) filtered = filtered.filter(e => e.name.toLowerCase().includes(filters.search.toLowerCase()) || e.employee_id.toLowerCase().includes(filters.search.toLowerCase()))
      if (filters.status) filtered = filtered.filter(e => e.status === filters.status)
      if (filters.employment_type) filtered = filtered.filter(e => e.employment_type === filters.employment_type)
      employees.value = filtered
      pagination.total = filtered.length
      pagination.totalPages = Math.ceil(pagination.total / pagination.limit)
    }
  } catch {
    let filtered = [...mockEmployees]
    if (filters.search) filtered = filtered.filter(e => e.name.toLowerCase().includes(filters.search.toLowerCase()) || e.employee_id.toLowerCase().includes(filters.search.toLowerCase()))
    if (filters.status) filtered = filtered.filter(e => e.status === filters.status)
    if (filters.employment_type) filtered = filtered.filter(e => e.employment_type === filters.employment_type)
    employees.value = filtered
    pagination.total = filtered.length
    pagination.totalPages = Math.ceil(pagination.total / pagination.limit)
  } finally {
    loading.value = false
  }
}

function setPage(p) {
  pagination.page = p
  loadEmployees()
}

function openProfile(employee) {
  selectedEmployee.value = employee
  activeTab.value = 'Overview'
  profileOpen.value = true
}

onMounted(loadEmployees)
</script>