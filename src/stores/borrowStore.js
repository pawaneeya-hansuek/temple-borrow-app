import { defineStore } from 'pinia'
import axios from 'axios'

const API = 'http://localhost/temple-borrow-app/backend/api'

export const useBorrowStore = defineStore('borrow', {
  state: () => ({
    items: [],
    borrows: [],
    stats: { total_items: 0, available_items: 0, active_borrows: 0, overdue_borrows: 0 },
    loading: false,
    error: null
  }),

  getters: {
    availableItems: (state) => state.items.filter(i => i.available_quantity > 0),
    activeBorrows:  (state) => state.borrows.filter(b => b.status !== 'returned'),
  },

  actions: {
    async fetchStats() {
      const { data } = await axios.get(`${API}/stats.php`)
      this.stats = data
    },
    async fetchItems(params = {}) {
      this.loading = true
      const { data } = await axios.get(`${API}/items.php`, { params })
      this.items   = data
      this.loading = false
    },
    async addItem(formData) {
      const { data } = await axios.post(`${API}/items.php`, formData)
      await this.fetchItems()
      return data
    },
    async fetchBorrows(status = null) {
      const params = status ? { status } : {}
      const { data } = await axios.get(`${API}/borrows.php`, { params })
      this.borrows = data
    },
    async addBorrow(formData) {
      this.error = null
      try {
        const { data } = await axios.post(`${API}/borrows.php`, formData)
        await this.fetchBorrows()
        await this.fetchItems()
        await this.fetchStats()
        return data
      } catch (e) {
        this.error = e.response?.data?.error || 'เกิดข้อผิดพลาด'
        throw e
      }
    },
    async returnItem(borrowId) {
      await axios.post(`${API}/returns.php`, { borrow_id: borrowId })
      await this.fetchBorrows()
      await this.fetchItems()
      await this.fetchStats()
    }
  }
})