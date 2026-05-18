import { ref, computed, watch } from 'vue'

export function useServerPagination(fetchFn, options = {}) {
  const { immediate = true } = options
  const data = ref([])
  const loading = ref(false)
  const page = ref(1)
  const limit = ref(10)
  const total = ref(0)
  const totalPages = computed(() => Math.ceil(total.value / limit.value))

  const load = async () => {
    loading.value = true
    try {
      const res = await fetchFn({ page: page.value, limit: limit.value })
      data.value = res.data.data || res.data
      total.value = res.data.meta?.total || 0
    } catch (err) {
      console.error('Pagination load error', err)
    } finally {
      loading.value = false
    }
  }

  const setPage = (p) => {
    page.value = p
    load()
  }

  if (immediate) load()

  return { data, loading, page, limit, total, totalPages, setPage, reload: load }
}