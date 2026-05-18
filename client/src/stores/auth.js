import { defineStore } from 'pinia'
import { ref } from 'vue'
import axios from 'axios'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('token') || null)
  const loading = ref(false)

  const API = import.meta.env.VITE_API_BASE_URL || '/api'

  async function login(email, password) {
    loading.value = true
    try {
      const res = await axios.post(`${API}/auth/login`, { email, password })
      token.value = res.data.data?.token
      localStorage.setItem('token', token.value)
      axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
      await fetchUser()
      return { success: true }
    } catch (err) {
      return { success: false, message: err.response?.data?.message || 'Login failed' }
    } finally {
      loading.value = false
    }
  }

  async function fetchUser() {
    try {
      const res = await axios.get(`${API}/auth/me`)
      user.value = res.data.data
    } catch (err) {
      logout()
    }
  }

  function logout() {
    user.value = null
    token.value = null
    localStorage.removeItem('token')
    delete axios.defaults.headers.common['Authorization']
  }

  if (token.value) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
  }

  return { user, token, loading, login, logout, fetchUser }
})