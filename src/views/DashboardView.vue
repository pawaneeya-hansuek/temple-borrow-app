<template>
  <div>
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-num" style="color:#7B5900">{{ store.stats.total_items }}</div>
        <div class="stat-label">รายการทั้งหมด</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" style="color:#2D6A4F">{{ store.stats.available_items }}</div>
        <div class="stat-label">พร้อมให้ยืม</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" style="color:#D2691E">{{ store.stats.active_borrows }}</div>
        <div class="stat-label">กำลังถูกยืม</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" style="color:#9B2335">{{ store.stats.overdue_borrows }}</div>
        <div class="stat-label">เกินกำหนดคืน</div>
      </div>
    </div>

    <div class="section-h">การยืมล่าสุด</div>
    <div class="table-wrap">
      <table>
        <tr><th>สิ่งของ</th><th>ผู้ยืม</th><th>กำหนดคืน</th><th>สถานะ</th></tr>
        <tr v-for="b in store.borrows.slice(0,8)" :key="b.id">
          <td>{{ b.item_name }}</td>
          <td>{{ b.borrower_name }}</td>
          <td>{{ b.due_date }}</td>
          <td>
            <span class="badge"
              :class="{
                'badge-borrowed':  b.status==='borrowed',
                'badge-overdue':   b.status==='overdue',
                'badge-returned':  b.status==='returned'
              }">
              {{ statusLabel(b.status) }}
            </span>
          </td>
        </tr>
        <tr v-if="!store.borrows.length">
          <td colspan="4" style="text-align:center;color:#888;padding:20px">ยังไม่มีรายการยืม</td>
        </tr>
      </table>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useBorrowStore } from '@/stores/borrowStore'

const store = useBorrowStore()
const statusLabel = (s) =>
  ({ borrowed:'กำลังยืม', returned:'คืนแล้ว', overdue:'เกินกำหนด' }[s] || s)

onMounted(() => {
  store.fetchStats()
  store.fetchBorrows()
})
</script>

<style scoped>
.stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:20px; }
.stat-card { background:#FFFBF0; border:1px solid #E8D5A3; border-radius:12px;
             padding:16px; text-align:center; }
.stat-num  { font-size:28px; font-weight:700; }
.stat-label{ font-size:12px; color:#6B4E2A; margin-top:4px; }
</style>