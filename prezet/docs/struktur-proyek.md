# 🧱 Struktur Proyek

Sistem ini terdiri dari **dua bagian utama**:

## 📦 Backend (Laravel 12)
Struktur utama:
Peminjaman_Barang/
├─ app/
│ ├─ Models/
│ ├─ Http/
│ │ ├─ Controllers/
│ │ └─ Requests/
│ └─ Providers/
├─ config/
├─ routes/
│ ├─ api.php
│ ├─ web.php
│ └─ prezet.php
├─ prezet/
│ ├─ content/ ← Blog system
│ └─ docs/ ← Dokumentasi sistem
└─ public/


## 💻 Frontend (Vue 3)
Struktur umum proyek frontend:


frontend/
├─ src/
│ ├─ api/
│ ├─ views/
│ ├─ components/
│ └─ router/
└─ package.json


---

## 🔗 Koneksi
- Backend berjalan di: `http://127.0.0.1:8000`
- Frontend di: `http://localhost:5173`