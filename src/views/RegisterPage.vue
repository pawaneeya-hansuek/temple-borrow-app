<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

const form = ref({
  fullname: '',
  username: '',
  password: '',
  confirmPassword: '',
  role: 'user' // ค่าเริ่มต้นเป็นผู้ใช้ทั่วไป
})

const error = ref('')
const isLoading = ref(false)

const handleRegister = async () => {
  // 1. Validation เบื้องต้น
  if (!form.value.fullname || !form.value.username || !form.value.password) {
    error.value = 'กรุณากรอกข้อมูลให้ครบทุกช่อง'
    return
  }

  if (form.value.password !== form.value.confirmPassword) {
    error.value = 'รหัสผ่านไม่ตรงกัน'
    return
  }

  isLoading.value = true
  error.value = ''

  try {
    // 2. ส่งข้อมูลไปยัง Backend API (ปรับ URL ตามจริงของคุณ)
    const response = await axios.post('http://localhost:3000/api/register', {
      fullname: form.value.fullname,
      username: form.value.username,
      password: form.value.password,
      role: form.value.role
    })

    if (response.status === 201 || response.status === 200) {
      alert('ลงทะเบียนสำเร็จแล้ว!')
      router.push('/login') // สมัครเสร็จให้ไปหน้า Login
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="register-page">
    <div class="register-card">
      <div class="header-section">
        <div class="icon-wrapper">
          <span class="temple-icon">📜</span>
        </div>
        <h1>ลงทะเบียนสมาชิก</h1>
        <p class="subtitle">ระบบยืม-คืนของสงฆ์</p>
      </div>

      <div class="form-body">
        <div class="input-group">
          <label>ชื่อ-นามสกุล</label>
          <input v-model="form.fullname" type="text" placeholder="ชื่อจริง - นามสกุล" />
        </div>

        <div class="input-group">
          <label>ชื่อผู้ใช้งาน (Username)</label>
          <input v-model="form.username" type="text" placeholder="ใช้สำหรับเข้าสู่ระบบ" />
        </div>

        <div class="input-group">
          <label>รหัสผ่าน</label>
          <input v-model="form.password" type="password" placeholder="ตั้งรหัสผ่านของคุณ" />
        </div>

        <div class="input-group">
          <label>ยืนยันรหัสผ่านอีกครั้ง</label>
          <input v-model="form.confirmPassword" type="password" placeholder="กรอกรหัสผ่านเดิมอีกครั้ง" />
        </div>

        <div class="input-group">
          <label>ประเภทผู้ใช้งาน</label>
          <select v-model="form.role">
            <option value="user">ผู้ใช้งานทั่วไป (ยืม-คืน)</option>
            <option value="admin">ผู้ดูแลระบบ (Admin)</option>
          </select>
        </div>

        <button 
          :disabled="isLoading" 
          @click="handleRegister" 
          class="register-button"
        >
          <span v-if="!isLoading">ยืนยันการลงทะเบียน</span>
          <span v-else class="loader"></span>
        </button>

        <p v-if="error" class="error-text">⚠️ {{ error }}</p>

        <div class="footer-section">
          <p>มีบัญชีอยู่แล้ว? <router-link to="/login">เข้าสู่ระบบที่นี่</router-link></p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap');

.register-page {
  font-family: 'Sarabun', sans-serif;
  min-height: 100vh;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #fffcf5 0%, #f7e8d0 100%);
  padding: 40px 20px;
}

.register-card {
  background: #ffffff;
  padding: 2.5rem;
  border-radius: 24px;
  width: 100%;
  max-width: 450px;
  box-shadow: 0 15px 35px rgba(139, 115, 85, 0.15);
  border: 1px solid rgba(212, 175, 55, 0.1);
}

.header-section { text-align: center; margin-bottom: 1.5rem; }

.icon-wrapper {
  background: #fff9eb;
  width: 70px;
  height: 70px;
  border-radius: 50%;
  margin: 0 auto 1rem;
  display: flex;
  justify-content: center;
  align-items: center;
  border: 2px solid #f2e0ba;
}

.temple-icon { font-size: 2rem; }

h1 { font-size: 1.4rem; color: #5d4037; font-weight: 700; margin: 0; }

.subtitle { color: #a1887f; font-size: 0.9rem; }

.input-group { margin-bottom: 1rem; }

label {
  display: block;
  font-size: 0.85rem;
  color: #795548;
  margin-bottom: 5px;
  font-weight: 600;
}

input, select {
  width: 100%;
  padding: 10px 14px;
  border-radius: 10px;
  border: 1.5px solid #ece0d1;
  background-color: #fdfbf8;
  font-size: 0.95rem;
  outline: none;
  box-sizing: border-box;
}

input:focus, select:focus {
  border-color: #d4af37;
  box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
}

.register-button {
  width: 100%;
  padding: 14px;
  margin-top: 1rem;
  border: none;
  border-radius: 12px;
  background: #d4af37;
  color: white;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.register-button:hover { background: #c19b2e; }

.error-text {
  color: #d32f2f;
  background: #fff1f0;
  padding: 8px;
  border-radius: 8px;
  font-size: 0.85rem;
  margin-top: 1rem;
  text-align: center;
}

.footer-section {
  margin-top: 1.5rem;
  font-size: 0.85rem;
  text-align: center;
  color: #8d6e63;
}

.footer-section a {
  color: #d4af37;
  text-decoration: none;
  font-weight: bold;
}
</style>