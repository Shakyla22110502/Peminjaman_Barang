# 🔗 Endpoint API Utama

Semua endpoint menggunakan prefix `/api/`.

## 📦 Barang
| Method | Endpoint | Deskripsi |
|--------|-----------|-----------|
| GET | `/api/barang` | Ambil semua barang |
| GET | `/api/barang/{id}` | Ambil detail barang |
| POST | `/api/barang` | Tambah data barang |
| PUT | `/api/barang/{id}` | Ubah data barang |
| DELETE | `/api/barang/{id}` | Hapus data barang |

## 🧍 User
| Method | Endpoint | Deskripsi |
|--------|-----------|-----------|
| POST | `/api/register` | Daftar akun baru |
| POST | `/api/login` | Login pengguna |
| GET | `/api/user` | Ambil data user login (dengan token) |

## 📋 Peminjaman
| Method | Endpoint | Deskripsi |
|--------|-----------|-----------|
| GET | `/api/peminjaman` | Ambil semua data peminjaman |
| POST | `/api/peminjaman` | Tambah peminjaman baru |
| PUT | `/api/peminjaman/{id}` | Update status peminjaman |
| DELETE | `/api/peminjaman/{id}` | Hapus peminjaman |

---

## 🔒 Header Autentikasi
Gunakan **Bearer Token** pada request:
Authorization: Bearer <token_pengguna>


---

## 🧾 Contoh Response

```json
{
  "success": true,
  "message": "Data berhasil diambil",
  "data": [
    {
      "id": 1,
      "nama_barang": "Proyektor Epson",
      "stok": 3,
      "status": "Tersedia"
    }
  ]
}

---
