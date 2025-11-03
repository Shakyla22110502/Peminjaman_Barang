---
title: "Cara Kerja Peminjaman Barang"
slug: "cara-kerja-peminjaman-barang"
date: 2025-10-27
author: shakyla 
image: "/images/authors/shakyla.jpg"
description: "Penjelasan tentang alur kerja sistem peminjaman barang di aplikasi ini."
---



# Cara Kerja Peminjaman Barang

Dokumentasi ini menjelaskan alur kerja sistem **Peminjaman Barang** yang digunakan untuk mengelola proses peminjaman, pengembalian, dan pemantauan stok barang.

---

## 1. Login Pengguna
Pengguna harus login terlebih dahulu untuk mengakses fitur peminjaman barang.  
Terdapat tiga role utama:
- **SuperAdmin** mengelola data barang, pengguna dan peminjaman.
- **Admin:** mengelola data barang, pengguna, dan peminjaman.  
- **User:** melakukan peminjaman dan pengembalian barang.

---

## 2. Pencarian dan Pemilihan Barang
User dapat melihat daftar barang yang tersedia.  
Jika barang yang dicari tidak tersedia, sistem akan menampilkan status “Sedang Dipinjam”.

---

## 3. Proses Peminjaman
1. User memilih barang yang ingin dipinjam.  
2. Sistem akan menghasilkan **QR Code** unik untuk transaksi peminjaman tersebut.  
3. QR Code digunakan untuk memverifikasi barang saat pengambilan dan pengembalian.

---

## 4. Scan QR Code
- QR Code discan untuk mencatat aktivitas peminjaman dan pengembalian.  
- Jika berhasil, data peminjaman otomatis tersimpan di database.  
- Jika gagal, sistem menampilkan pesan error agar dapat diperiksa kembali.

---

## 5. Pengembalian Barang
Setelah barang dikembalikan:
1. User atau petugas melakukan scan QR barang.  
2. Sistem memperbarui status barang menjadi “Tersedia”.  
3. Riwayat peminjaman disimpan untuk laporan.

---

## 6. Laporan
Admin dapat melihat laporan peminjaman dan pengembalian barang melalui dashboard, termasuk:
- Total barang dipinjam  
- Barang tersedia  
- Riwayat peminjam

---

## Status Pengembangan
✅ Scan QR berfungsi dengan baik  
⚠️ Masih ada kendala tampilan data peminjaman yang belum muncul di frontend

---

**Dibuat oleh:** Shakyla Shafitriani  
**Tanggal:** 27 Oktober 2025