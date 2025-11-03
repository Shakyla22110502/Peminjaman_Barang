# 🔐 Sistem Autentikasi

Sistem login menggunakan **Laravel Sanctum** untuk otentikasi token.

---

## 🔑 Alur Login
1. User mengirim `email` dan `password` ke `/api/login`
2. Jika valid, sistem menghasilkan token
3. Token disimpan di localStorage frontend 


---

## 👥 Role Pengguna
| Role | Hak Akses |
|------|------------|
| Admin | CRUD semua data, kelola user, laporan |
| User | Melihat dan membuat peminjaman |

---

## 🔓 Logout
Menghapus token dari localStorage dan backend dengan:
POST /api/logout


