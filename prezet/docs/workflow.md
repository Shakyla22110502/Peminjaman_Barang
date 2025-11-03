# 🔄 Alur Sistem (Workflow)

Berikut alur utama aplikasi Peminjaman Barang:

---

## 🧍‍♀️ 1. Login
User melakukan login → sistem memberi token → disimpan di frontend.

---

## 📦 2. Lihat Barang
User melihat daftar barang dari endpoint `/api/barang`.

---

## 📝 3. Ajukan Peminjaman
User memilih barang dan mengirim data ke `/api/peminjaman`.

Backend:
- Mengecek stok
- Menyimpan data ke tabel `peminjaman`
- Mengubah status barang jadi “Dipinjam”

---

## 📬 4. Pengembalian Barang
Admin atau user mengupdate status di `/api/peminjaman/{id}`  
Status berubah dari `Dipinjam` → `Dikembalikan`.

---

## 📊 5. Laporan
Admin bisa men-generate laporan peminjaman dalam rentang waktu tertentu.

---

## ⚙️ Database Utama
| Tabel | Deskripsi |
|--------|------------|
| users | Data akun admin & user |
| barang | Data barang yang tersedia |
| peminjaman | Transaksi peminjaman |
| log_aktivitas | Catatan perubahan status (opsional) |