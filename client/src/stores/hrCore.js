import { defineStore } from 'pinia'
import { ref } from 'vue'
import hrCoreService from '@/services/hrCoreService'

export const useHrCoreStore = defineStore('hrCore', () => {
  const dashboard = ref(null)
  const employees = ref([])
  const loading = ref(false)

  async function fetchDashboard() {
    loading.value = true
    try {
      const res = await hrCoreService.getDashboard()
      dashboard.value = res.data.data
    } catch (err) {
      console.error('Failed to fetch dashboard', err)
    } finally {
      loading.value = false
    }
  }

  async function fetchEmployees(params = {}) {
    loading.value = true
    try {
      const res = await hrCoreService.getEmployees(params)
      employees.value = res.data.data || []
      return res.data
    } catch (err) {
      console.error('Failed to fetch employees', err)
      return { data: [], meta: { total: 0 } }
    } finally {
      loading.value = false
    }
  }

  return { dashboard, employees, loading, fetchDashboard, fetchEmployees }
})