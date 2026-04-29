<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const username = ref('')
const password = ref('')
const router = useRouter()
const auth = useAuthStore()

const handleLogin = () => {
  // ตรวจสอบค่าว่างเบื้องต้นก่อนส่งไป Store
  if (!username.value || !password.value) {
    return
  }
  
  const ok = auth.login(username.value, password.value)
  if (ok) {
    router.push('/dashboard')
  }
}
</script>

<template>
  <div class="login-page">
    <div class="login-card">
      <div class="header-section">
        <div class="icon-wrapper">
          <span class="temple-icon">🛕</span>
        </div>
        <h1>ระบบยืม-คืนของสงฆ์</h1>
        <p class="subtitle">วัดเมตตาธรรม (ตัวอย่าง)</p>
      </div>

      <div class="form-body">
        <div class="input-group">
          <label for="username">ชื่อผู้ใช้งาน</label>
          <input 
            id="username"
            v-model="username" 
            type="text" 
            placeholder="กรอกชื่อผู้ใช้งาน" 
            @keyup.enter="handleLogin"
            autocomplete="username"
          />
        </div>

        <div class="input-group">
          <label for="password">รหัสผ่าน</label>
          <input 
            id="password"
            v-model="password" 
            type="password" 
            placeholder="กรอกรหัสผ่าน" 
            @keyup.enter="handleLogin"
            autocomplete="current-password"
          />
        </div>

        <button 
          :disabled="auth.isLoading" 
          @click="handleLogin" 
          class="login-button"
        >
          <span v-if="!auth.isLoading">เข้าสู่ระบบ</span>
          <span v-else class="loader"></span>
        </button>

        <Transition name="fade">
          <p v-if="auth.error" class="error-text">
            ⚠️ {{ auth.error }}
          </p>
        </Transition>
      </div>

      <div class="footer-section">
        <p>หากลืมรหัสผ่าน กรุณาติดต่อเจ้าหน้าที่ห้องพัสดุ</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* นำเข้าฟอนต์ภาษาไทยที่ดูสุภาพ */
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap');

.login-page {
  font-family: 'Sarabun', sans-serif;
  height: 100vh;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  /* แก้ไข Background Gradient ให้เต็มจอและไม่เป็นแถบ */
  background: linear-gradient(135deg, #fffcf5 0%, #f7e8d0 100%);
  margin: 0;
  padding: 0;
  overflow: hidden;
}

.login-card {
  background: #ffffff;
  padding: 2.5rem;
  border-radius: 24px;
  width: 100%;
  max-width: 380px;
  box-shadow: 0 15px 35px rgba(139, 115, 85, 0.15);
  border: 1px solid rgba(212, 175, 55, 0.1);
  text-align: center;
}

.header-section {
  margin-bottom: 2rem;
}

.icon-wrapper {
  background: #fff9eb;
  width: 80px;
  height: 80px;
  line-height: 80px;
  border-radius: 50%;
  margin: 0 auto 1rem;
  display: flex;
  justify-content: center;
  align-items: center;
  border: 2px solid #f2e0ba;
}

.temple-icon {
  font-size: 2.5rem;
}

h1 {
  font-size: 1.4rem;
  color: #5d4037;
  margin: 0;
  font-weight: 700;
}

.subtitle {
  color: #a1887f;
  font-size: 0.9rem;
  margin-top: 4px;
}

.form-body {
  text-align: left;
}

.input-group {
  margin-bottom: 1.2rem;
}

label {
  display: block;
  font-size: 0.85rem;
  color: #795548;
  margin-bottom: 6px;
  font-weight: 600;
}

input {
  width: 100%;
  padding: 12px 16px;
  border-radius: 12px;
  border: 1.5px solid #ece0d1;
  background-color: #fdfbf8;
  font-size: 1rem;
  box-sizing: border-box;
  transition: all 0.3s ease;
  outline: none;
}

input:focus {
  border-color: #d4af37;
  background-color: #fff;
  box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
}

.login-button {
  width: 100%;
  padding: 14px;
  margin-top: 0.5rem;
  border: none;
  border-radius: 12px;
  background: #d4af37;
  color: white;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}

.login-button:hover:not(:disabled) {
  background: #c19b2e;
  transform: translateY(-1px);
  box-shadow: 0 6px 15px rgba(212, 175, 55, 0.4);
}

.login-button:active {
  transform: translateY(0);
}

.login-button:disabled {
  background: #d7ccc8;
  cursor: not-allowed;
  box-shadow: none;
}

.error-text {
  color: #d32f2f;
  background: #fff1f0;
  padding: 10px;
  border-radius: 8px;
  font-size: 0.85rem;
  margin-top: 1rem;
  text-align: center;
  border-left: 4px solid #d32f2f;
}

.footer-section {
  margin-top: 2rem;
  font-size: 0.8rem;
  color: #bcaaa4;
}

/* Animation สำหรับ Error Message */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* สำหรับมือถือ */
@media (max-width: 480px) {
  .login-card {
    margin: 20px;
    padding: 2rem 1.5rem;
  }
}
</style>