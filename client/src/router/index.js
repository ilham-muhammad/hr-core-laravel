import { createRouter, createWebHistory } from 'vue-router'
import AppLayout from '@/components/layout/AppLayout.vue'

const routes = [
  {
    path: '/',
    component: AppLayout,
    children: [
      { path: '', redirect: '/hr-core' },
      { path: 'hr-core', component: () => import('@/views/hr-core/Dashboard.vue') },
      { path: 'hr-core/employees', component: () => import('@/views/hr-core/EmployeeDirectory.vue') },
      { path: 'hr-core/organization', component: () => import('@/views/hr-core/OrganizationStructure.vue') },
      { path: 'hr-core/positions', component: () => import('@/views/hr-core/PositionMaster.vue') },
      { path: 'hr-core/lifecycle', component: () => import('@/views/hr-core/EmploymentLifecycle.vue') },
      { path: 'hr-core/documents', component: () => import('@/views/hr-core/PersonnelDocuments.vue') },
      { path: 'hr-core/change-requests', component: () => import('@/views/hr-core/ChangeRequests.vue') },
      { path: 'hr-core/master-data', component: () => import('@/views/hr-core/MasterDataSettings.vue') },
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router