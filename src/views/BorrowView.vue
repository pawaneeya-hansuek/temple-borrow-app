<template>
  <div class="card">
    <div class="section-h">บันทึกการยืมสิ่งของ</div>
    <div class="alert-ok"  v-if="success">{{ success }}</div>
    <div class="alert-err" v-if="store.error">{{ store.error }}</div>

    <div class="form-row">
      <div class="form-group">
        <label>ชื่อผู้ยืม *</label>
        <input v-model="form.borrower_name" placeholder="ระบุชื่อ-นามสกุล" />
      </div>
      <div class="form-group">
        <label>เบอร์โทรศัพท์</label>
        <input v-model="form.borrower_phone" placeholder="08X-XXX-XXXX" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>สิ่งของที่ยืม *</label>
        <select v-model="form.item_id">
          <option value="">-- เลือกสิ่งของ --</option>
          <option v-for="item in store.availableItems" :key="item.id" :value="item.id">
            {{ item.name }} (คงเหลือ {{ item.available_quantity }})
          </option>
        </select>
      </div>
      <div class="form-group">
        <label>จำนวน *</label>
        <input v-model.number="form.quantity" type="number" min="1" :max="maxQty" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>วันที่ยืม *</label>
        <input v-model="form.borrow_date" type="date" />
      </div>
      <div class="form-group">
        <label>กำหนดคืน *</label>
        <input v-model="form.due_date" type="date" />
      </div>
    </div>
    <div class="form-group" style="margin-bottom:16px">
      <label>วัตถุประสงค์การยืม</label>
      <input v-model="form.purpose" placeholder="เช่น ใช้ในงานทำบุญประจำปี" />
    </div>
    <div style="display:flex;gap:10px;justify-content:flex-end">
      <button class="btn btn-gray"  @click="reset">ล้างข้อมูล</button>
      <button class="btn btn-gold"  @click="submit" :disabled="store.loading">
        {{ store.loading ? 'กำลังบันทึก...' : 'บันทึกการยืม' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useBorrowStore } from '@/stores/borrowStore'

const store   = useBorrowStore()
const success = ref('')
const today   = new Date().toISOString().slice(0, 10)

const form = ref({
  borrower_name: '', borrower_phone: '',
  item_id: '', quantity: 1,
  borrow_date: today, due_date: '', purpose: ''
})

const maxQty = computed(() => {
  const found = store.items.find(i => i.id == form.value.item_id)
  return found ? found.available_quantity : 1
})

async function submit() {
  if (!form.value.borrower_name || !form.value.item_id || !form.value.due_date) {
    alert('กรุณากรอกข้อมูลที่จำเป็นให้ครบ'); return
  }
  try {
    await store.addBorrow(form.value)
    success.value = 'บันทึกการยืมสำเร็จ!'
    reset()
    setTimeout(() => success.value = '', 4000)
  } catch {}
}

function reset() {
  form.value = { borrower_name:'', borrower_phone:'', item_id:'',
    quantity:1, borrow_date:today, due_date:'', purpose:'' }
}

onMounted(() => store.fetchItems())
</script>