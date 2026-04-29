<template>
  <div>
    <div style="display:flex;gap:10px;margin-bottom:16px">
      <select v-model="filterStatus" @change="load" style="width:160px">
        <option value="">ทุกสถานะ</option>
        <option value="borrowed">กำลังยืม</option>
        <option value="returned">คืนแล้ว</option>
        <option value="overdue">เกินกำหนด</option>
      </select>
    </div>
    <div class="table-wrap">
      <table>
        <tr><th>#</th><th>สิ่งของ</th><th>ผู้ยืม</th><th>วันยืม</th><th>กำหนดคืน</th><th>วันคืนจริง</th><th>สถานะ</th></tr>
        <tr v-for="b in store.borrows" :key="b.id">
          <td>{{ b.id }}</td>
          <td>{{ b.item_name }} x{{ b.quantity }}</td>
          <td>{{ b.borrower_name }}</td>
          <td>{{ b.borrow_date }}</td>
          <td>{{ b.due_date }}</td>
          <td>{{ b.return_date || '-' }}</td>
          <td>
            <span class="badge" :class="`badge-${b.status==='returned'?'returned':b.status==='overdue'?'overdue':'borrowed'}`">
              {{ {borrowed:'กำลังยืม',returned:'คืนแล้ว',overdue:'เกินกำหนด'}[b.status] }}
            </span>
          </td>
        </tr>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useBorrowStore } from '@/stores/borrowStore'

const store        = useBorrowStore()
const filterStatus = ref('')

function load() { store.fetchBorrows(filterStatus.value || null) }
onMounted(load)
</script>