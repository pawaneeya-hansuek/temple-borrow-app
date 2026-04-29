<template>
  <div>
    <div class="section-h">รายการที่ยังไม่คืน</div>
    <div class="alert-ok" v-if="success">{{ success }}</div>
    <div class="table-wrap">
      <table>
        <tr>
          <th>#</th><th>สิ่งของ</th><th>ผู้ยืม</th>
          <th>กำหนดคืน</th><th>สถานะ</th><th>จัดการ</th>
        </tr>
        <tr v-for="b in store.activeBorrows" :key="b.id">
          <td>{{ b.id }}</td>
          <td>{{ b.item_name }} x{{ b.quantity }}</td>
          <td>{{ b.borrower_name }}<br>
              <small style="color:#888">{{ b.borrower_phone }}</small></td>
          <td>{{ b.due_date }}</td>
          <td>
            <span class="badge"
              :class="b.status==='overdue' ? 'badge-overdue' : 'badge-borrowed'">
              {{ b.status==='overdue' ? 'เกินกำหนด' : 'กำลังยืม' }}
            </span>
          </td>
          <td>
            <button class="btn btn-green"
              style="font-size:12px;padding:5px 12px"
              @click="doReturn(b.id)">
              บันทึกคืน
            </button>
          </td>
        </tr>
        <tr v-if="!store.activeBorrows.length">
          <td colspan="6" style="text-align:center;color:#888;padding:20px">
            ไม่มีรายการค้างคืน
          </td>
        </tr>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useBorrowStore } from '@/stores/borrowStore'

const store   = useBorrowStore()
const success = ref('')

async function doReturn(id) {
  if (!confirm('ยืนยันการคืนสิ่งของนี้?')) return
  await store.returnItem(id)
  success.value = 'บันทึกการคืนสำเร็จ!'
  setTimeout(() => success.value = '', 3000)
}

onMounted(() => store.fetchBorrows())
</script>