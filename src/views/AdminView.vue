<script setup>
import { useAuthStore } from '@/stores/authStore'
const auth = useAuthStore()
</script>

<template>
  <div class="admin-container">
    <div class="admin-header">
      <h2>⚙️ จัดการระบบ (Admin Only)</h2>
      <p>ยินดีต้อนรับคุณ: {{ auth.userName }} (สิทธิ์: {{ auth.userRole }})</p>
    </div>

    <div class="admin-grid">
      <div class="stat-card">
        <h3>จำนวนสมาชิก</h3>
        <p class="count">120</p>
      </div>
      <div class="stat-card">
        <h3>ของที่กำลังถูกยืม</h3>
        <p class="count">45</p>
      </div>
      <div class="stat-card danger">
        <h3>ของที่เกินกำหนดคืน</h3>
        <p class="count">3</p>
      </div>
    </div>

    <div class="user-table">
      <h3>จัดการรายชื่อสมาชิก</h3>
      <table>
        <thead>
          <tr>
            <th>ชื่อ-นามสกุล</th>
            <th>บทบาท</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>นายสมชาย มีดี</td>
            <td>User</td>
            <td><span class="badge active">ปกติ</span></td>
            <td><button class="btn-edit">แก้ไข</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
.admin-container {
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
  font-family: 'Sarabun', sans-serif;
}

.admin-header {
  margin-bottom: 30px;
  border-bottom: 2px solid #eee;
  padding-bottom: 10px;
}

.admin-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.stat-card {
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  text-align: center;
}

.stat-card h3 { font-size: 0.9rem; color: #666; }
.stat-card .count { font-size: 2rem; font-weight: bold; color: #d4af37; }
.stat-card.danger .count { color: #d32f2f; }

.user-table {
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

th, td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #eee;
}

.badge {
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 0.8rem;
}

.badge.active { background: #e8f5e9; color: #2e7d32; }

.btn-edit {
  background: #f4f4f4;
  border: 1px solid #ddd;
  padding: 5px 10px;
  border-radius: 5px;
  cursor: pointer;
}
</style>