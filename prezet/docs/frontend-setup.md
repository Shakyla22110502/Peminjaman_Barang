# 💻 Setup Frontend (Vue 3)

Frontend dibangun dengan **Vue 3 + Vite + Axios**.

---

## ⚙️ 1. Instalasi
```bash
cd frontend
npm install
npm run dev

📡 2. Koneksi ke Backend

File: src/api/axios.js

import axios from 'axios'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    Accept: 'application/json'
  }
})

export default api

🧭 3. Routing Frontend

Gunakan vue-router:

import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: HomeView },
    { path: '/login', component: LoginView },
  ]
})

export default router

🧱 4. Komunikasi Data

Contoh ambil data barang:

import api from '../api/axios'

const loadBarang = async () => {
  const res = await api.get('/barang')
  console.log(res.data)
}


---
