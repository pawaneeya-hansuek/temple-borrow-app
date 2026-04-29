<template>
  <div id="app">
    <template v-if="auth.isLoggedIn">
      <header class="topbar">
        <div class="topbar-left">
          <span class="topbar-logo">❖</span>
          <div>
            <div class="topbar-title">ระบบยืม-คืนของใช้วัด</div>
            <div class="topbar-sub">จัดการสิ่งของอย่างเป็นระบบ</div>
          </div>
        </div>
        <div class="topbar-right">
          <span class="topbar-name">{{ auth.userName }}</span>
          <span class="topbar-role" :class="auth.isAdmin ? 'role-admin' : 'role-staff'">
            {{ auth.isAdmin ? '👑 ผู้ดูแลระบบ' : '👤 เจ้าหน้าที่' }}
          </span>
          <button class="btn-logout" @click="logout">ออกจากระบบ</button>
        </div>
      </header>

      <nav class="tabs">
        <RouterLink to="/"        class="tab"><span class="tab-icon">⊹</span>ภาพรวม</RouterLink>
        <RouterLink to="/items"   class="tab"><span class="tab-icon">◈</span>รายการสิ่งของ</RouterLink>
        <RouterLink to="/borrow"  class="tab"><span class="tab-icon">◇</span>ยืมของ</RouterLink>
        <RouterLink to="/return"  class="tab"><span class="tab-icon">◆</span>คืนของ</RouterLink>
        <RouterLink to="/history" class="tab"><span class="tab-icon">≡</span>ประวัติ</RouterLink>
        <RouterLink v-if="auth.isAdmin" to="/admin" class="tab tab-admin">
          <span class="tab-icon">⚙</span>จัดการระบบ
        </RouterLink>
      </nav>
    </template>

    <main :class="auth.isLoggedIn ? 'content' : 'content-login'">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/authStore'
import { useRouter } from 'vue-router'
const auth   = useAuthStore()
const router = useRouter()
function logout() {
  auth.logout()
  router.push('/login')
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap');
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { width: 100%; height: 100%; }
body {
  width: 100%; min-height: 100vh;
  font-family: 'Sarabun', sans-serif;
  background: #FDF8EE; color: #2C1A0A;
  font-size: 14px; line-height: 1.6;
}
#app { width: 100%; min-height: 100vh; display: flex; flex-direction: column; }

/* Topbar */
.topbar {
  width: 100%;
  background: linear-gradient(135deg, #3D2208 0%, #7B5900 50%, #3D2208 100%);
  padding: 14px 32px;
  display: flex; align-items: center; justify-content: space-between;
  flex-shrink: 0; box-shadow: 0 2px 16px rgba(0,0,0,0.3);
}
.topbar-left  { display: flex; align-items: center; gap: 14px; }
.topbar-logo  { font-size: 26px; color: #F5E6A3; }
.topbar-title { color: #F5E6A3; font-size: 19px; font-weight: 700; }
.topbar-sub   { color: #C8A84B; font-size: 12px; }
.topbar-right { display: flex; align-items: center; gap: 10px; }
.topbar-name  { color: #F5E6A3; font-size: 14px; font-weight: 500; }
.topbar-role  { font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
.role-admin   { background: #F5E6A3; color: #4A2C0A; }
.role-staff   { background: #FFFFFF22; color: #F5E6A3; border: 1px solid #F5E6A344; }
.btn-logout {
  background: transparent; border: 1px solid #F5E6A355; color: #F5E6A3;
  font-family: 'Sarabun', sans-serif; font-size: 13px;
  padding: 5px 14px; border-radius: 8px; cursor: pointer; transition: all 0.2s;
}
.btn-logout:hover { background: #F5E6A318; }

/* Nav */
.tabs { width: 100%; display: flex; background: #FFFDF7; border-bottom: 2px solid #E8D5A3; flex-shrink: 0; }
.tab {
  flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px;
  padding: 14px 8px; font-size: 14px; font-weight: 500; color: #6B4E2A;
  text-decoration: none; border-bottom: 3px solid transparent;
  transition: all 0.2s; position: relative; top: 2px;
}
.tab:hover { color: #7B5900; background: #F5E6A320; }
.tab.router-link-active { color: #7B5900; border-bottom: 3px solid #B8860B; background: #F5E6A328; font-weight: 600; }
.tab-admin { color: #7A1A28 !important; }
.tab-admin.router-link-active { border-bottom-color: #9B2335 !important; background: #9B233510 !important; }
.tab-icon { font-size: 14px; }

/* Content */
.content { width: 100%; max-width: 1280px; margin: 0 auto; padding: 28px 32px; flex: 1; }
.content-login {
  width: 100%; flex: 1; display: flex; align-items: center; justify-content: center;
  padding: 20px; background: linear-gradient(160deg, #3D2208 0%, #7B5900 40%, #FDF8EE 100%);
  min-height: 100vh;
}

/* Card */
.card { background: #FFFBF0; border: 1px solid #E8D5A3; border-radius: 14px; padding: 24px; }

/* Section heading */
.section-h {
  font-size: 16px; font-weight: 600; color: #4A2C0A;
  border-left: 4px solid #B8860B; padding-left: 12px;
  margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between;
}

/* Buttons */
.btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 10px 20px; border-radius: 9px;
  font-family: 'Sarabun', sans-serif; font-size: 14px; font-weight: 500;
  cursor: pointer; border: none; transition: all 0.15s; white-space: nowrap;
}
.btn:hover  { opacity: 0.87; transform: translateY(-1px); }
.btn:active { transform: translateY(0); }
.btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
.btn-gold   { background: #7B5900; color: #FDF8EE; }
.btn-gray   { background: #fff; border: 1px solid #D8C590; color: #6B4E2A; }
.btn-green  { background: #2D6A4F18; color: #1E5A3F; border: 1px solid #2D6A4F55; }
.btn-red    { background: #9B233518; color: #7A1A28; border: 1px solid #9B233555; }
.btn-danger { background: #9B2335; color: #fff; }
.btn-sm     { padding: 6px 14px; font-size: 13px; }

/* Badge */
.badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.badge-borrowed  { background: #D2691E18; color: #8B3A0A; }
.badge-available { background: #2D6A4F18; color: #1E5A3F; }
.badge-overdue   { background: #9B233518; color: #7A1A28; }
.badge-returned  { background: #18888818; color: #0F6060; }
.badge-admin     { background: #F5E6A3; color: #4A2C0A; }
.badge-staff     { background: #DEC98A44; color: #5A3E1E; }

/* Form */
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 16px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; color: #5A3E1E; margin-bottom: 7px; }
input, select, textarea {
  width: 100%; padding: 10px 14px; border: 1px solid #DEC98A; border-radius: 9px;
  font-family: 'Sarabun', sans-serif; font-size: 14px;
  background: #FFFDF7; color: #2C1A0A; outline: none; transition: border-color 0.2s, box-shadow 0.2s;
}
input:focus, select:focus, textarea:focus { border-color: #B8860B; box-shadow: 0 0 0 3px #B8860B14; }
input:disabled, select:disabled { background: #F5EDD5; color: #999; cursor: not-allowed; }

/* Alert */
.alert-ok  { background: #2D6A4F12; color: #1E5A3F; border: 1px solid #2D6A4F40; border-radius: 9px; padding: 12px 16px; margin-bottom: 16px; font-size: 14px; }
.alert-err { background: #9B233512; color: #7A1A28; border: 1px solid #9B233540; border-radius: 9px; padding: 12px 16px; margin-bottom: 16px; font-size: 14px; }

/* Table */
.table-wrap { background: #FFFBF0; border: 1px solid #E8D5A3; border-radius: 14px; overflow: hidden; }
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th { background: #7B590012; color: #4A2C0A; padding: 13px 16px; text-align: left; font-weight: 600; border-bottom: 1px solid #E8D5A3; white-space: nowrap; }
td { padding: 12px 16px; border-bottom: 1px solid #E8D5A322; vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #F5E6A310; }

/* Search bar */
.search-bar { display: flex; gap: 12px; margin-bottom: 18px; align-items: center; }
.empty-state { text-align: center; color: #A08050; padding: 40px 20px; font-size: 15px; }
.divider { border: none; border-top: 1px solid #E8D5A3; margin: 20px 0; }

@media (max-width: 768px) {
  .content { padding: 16px; }
  .topbar  { padding: 12px 16px; flex-wrap: wrap; gap: 8px; }
  .form-row { grid-template-columns: 1fr; }
  .tab  { font-size: 11px; padding: 10px 4px; }
  .tab-icon { display: none; }
}
</style>