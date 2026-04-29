<template>
  <div>
    <div style="display:flex;gap:10px;margin-bottom:16px">
      <input v-model="search" placeholder="🔍 ค้นหาชื่อสิ่งของ..."
             @input="load" style="flex:1" />
      <button class="btn btn-gold" @click="showAdd=true">+ เพิ่มสิ่งของ</button>
    </div>

    <!-- ฟอร์มเพิ่มสิ่งของ -->
    <div class="card" style="margin-bottom:16px" v-if="showAdd">
      <div class="section-h">เพิ่มสิ่งของใหม่</div>
      <div class="form-row">
        <div class="form-group">
          <label>ชื่อสิ่งของ *</label>
          <input v-model="newItem.name" placeholder="เช่น เชิงเทียนทองเหลือง" />
        </div>
        <div class="form-group">
          <label>หมวดหมู่</label>
          <select v-model="newItem.category">
            <option>เครื่องพิธี</option>
            <option>ตกแต่ง</option>
            <option>ผ้าและเครื่องนุ่งห่ม</option>
            <option>ภาชนะ</option>
            <option>อื่น ๆ</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>จำนวนทั้งหมด *</label>
          <input v-model.number="newItem.total_quantity" type="number" min="1" />
        </div>
        <div class="form-group">
          <label>รายละเอียด</label>
          <input v-model="newItem.description" placeholder="รายละเอียดเพิ่มเติม" />
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button class="btn btn-gray" @click="showAdd=false">ยกเลิก</button>
        <button class="btn btn-gold" @click="addItem">บันทึก</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <tr><th>ชื่อสิ่งของ</th><th>หมวดหมู่</th><th>ทั้งหมด</th><th>คงเหลือ</th><th>สถานะ</th></tr>
        <tr v-for="item in store.items" :key="item.id">
          <td>{{ item.name }}</td>
          <td>{{ item.category }}</td>
          <td>{{ item.total_quantity }}</td>
          <td>{{ item.available_quantity }}</td>
          <td>
            <span class="badge"
              :class="item.available_quantity > 0 ? 'badge-available' : 'badge-overdue'">
              {{ item.available_quantity > 0 ? 'พร้อมยืม' : 'หมด' }}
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

const store   = useBorrowStore()
const search  = ref('')
const showAdd = ref(false)
const newItem = ref({ name:'', category:'เครื่องพิธี', total_quantity:1, description:'' })

function load() { store.fetchItems({ search: search.value }) }

async function addItem() {
  if (!newItem.value.name) { alert('กรุณาระบุชื่อสิ่งของ'); return }
  await store.addItem(newItem.value)
  newItem.value = { name:'', category:'เครื่องพิธี', total_quantity:1, description:'' }
  showAdd.value = false
}

onMounted(load)
</script>