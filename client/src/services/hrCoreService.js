import api from './api'

export default {
  async getDashboard() {
    const res = await api.get('/hr-core/dashboard')
    return res
  },
  async getEmployees(params = {}) {
    const res = await api.get('/hr-core/employees', { params })
    return res
  },
  async getEmployee(id) {
    const res = await api.get(`/hr-core/employees/${id}`)
    return res
  },
  async getOrganization() {
    const res = await api.get('/hr-core/organization')
    return res
  },
  async getPositions(params = {}) {
    const res = await api.get('/hr-core/positions', { params })
    return res
  },
  async getLifecycleEvents(params = {}) {
    const res = await api.get('/hr-core/lifecycle-events', { params })
    return res
  },
  async getDocuments(params = {}) {
    const res = await api.get('/hr-core/documents', { params })
    return res
  },
  async getChangeRequests(params = {}) {
    const res = await api.get('/hr-core/change-requests', { params })
    return res
  },
  async getMasterData(category) {
    const res = await api.get(`/hr-core/master-data/${category}`)
    return res
  },
}