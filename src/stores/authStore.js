import { defineStore } from 'pinia'

// ข้อมูล admin จำลอง (production ควรใช้ PHP API + session จริง)
const ADMINS = [
  { id: 1, username: 'admin',  password: 'admin1234', name: 'พระอาจารย์ใหญ่',   role: 'admin' },
  { id: 2, username: 'monk1',  password: 'monk1234',  name: 'พระมหาสมชาย',      role: 'staff' },
  { id: 3, username: 'staff1', password: 'staff1234', name: 'นายวิชัย สุขใจ',   role: 'staff' },
]

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('temple_user') || 'null'),
    error: null,
  }),

  getters: {
    isLoggedIn: (state) => !!state.user,
    isAdmin:    (state) => state.user?.role === 'admin',
    userName:   (state) => state.user?.name || '',
    userRole:   (state) => state.user?.role || '',
  },

  actions: {
    login(username, password) {
      this.error = null
      const found = ADMINS.find(
        u => u.username === username && u.password === password
      )
      if (found) {
        const { password: _, ...safe } = found
        this.user = safe
        localStorage.setItem('temple_user', JSON.stringify(safe))
        return true
      } else {
        this.error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'
        return false
      }
    },
    logout() {
      this.user = null
      localStorage.removeItem('temple_user')
    },
  },
})