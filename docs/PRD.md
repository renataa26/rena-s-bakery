# PRD — Sakura Bakery 🍰

**Versi:** 1.0
**Tanggal:** 15 Desember 2026
**Produk:** Website pesanan online bakery bertema pixel art
**Stack:** Laravel 12 (PHP 8.2), Blade, JavaScript (canvas pixel animation), CSS murni

---

## 1. Ringkasan Produk

Sakura Bakery adalah website pemesanan online untuk toko bakery kecil.
Pelanggan dapat mendaftar/login, melihat beranda bertema bunga sakura
dengan animasi pixel, melihat menu roti & kue, menambahkan ke keranjang,
memesan (ambil di toko atau antar), melihat lokasi toko, serta mengatur
profil dan pengaturan akun. Pemilik toko (admin) dapat mengelola menu dan
status pesanan.

## 2. Tujuan

- Memberi pengalaman berbelanja bakery yang lucu, hangat, dan mudah.
- Menggantikan pemesanan manual lewat chat dengan alur pesanan yang tercatat.
- Menampilkan suasana toko lewat desain pixel bertema sakura.

## 3. Target Pengguna

| Persona | Kebutuhan |
|---|---|
| Pelanggan kasual | Lihat menu, pesan cepat, tahu lokasi toko |
| Pelanggan setia | Riwayat pesanan, profil, alamat tersimpan |
| Admin / pemilik toko | Kelola produk, pantau & ubah status pesanan |

## 4. Tema Desain

- **Gaya:** pixel art (8-bit), sudut kotak, border tebal bergaya "pixel", bayangan keras tanpa blur.
- **Palet warna:**
  - Pink soft `#F7C8D4` (latar utama)
  - Putih krim `#FFF9F4` (kartu)
  - Coklat `#6B4226` (teks utama)
  - Coklat muda `#A9714B` (aksen)
  - Pink tua `#E38BA4` (tombol / aksen)
  - Hijau daun sakura `#8FBF8F` (detail)
- **Font:** "Press Start 2P" untuk judul, "VT323" untuk teks isi.
- **Animasi:** kelopak sakura pixel jatuh di beranda, hover tombol bergaya game, kartu produk "pop" saat disentuh, langkah pesanan ala quest tracker.

## 5. Fitur

### 5.1 Autentikasi (MVP)
- Halaman **Daftar**: nama, email, password, konfirmasi password, setuju syarat.
- Halaman **Login**: email + password, "ingat saya".
- Validasi error ditampilkan di bawah field.
- Logout dari menu profil.
- Password di-hash (bcrypt), proteksi CSRF.

### 5.2 Beranda
- Hero bertema toko bakery + sakura, judul pixel, tombol CTA "Lihat Menu" & "Pesan Sekarang".
- Animasi kelopak sakura pixel (canvas) + ornamen pixel art.
- Bagian "Favorit" (produk unggulan), "Kenapa Sakura Bakery", cuplikan lokasi & jam buka.
- Jam buka toko ditampilkan dinamis (buka/tutup).

### 5.3 Menu
- Daftar produk dengan filter kategori (Roti, Kue, Kue Kering, Minuman) dan pencarian.
- Kartu produk: pixel art, nama, deskripsi singkat, harga, badge (Best Seller / Baru).
- Detail produk + tombol tambah ke keranjang.

### 5.4 Pemesanan
- Keranjang (session): tambah, ubah jumlah, hapus, subtotal.
- Checkout (harus login): metode **Ambil di toko** / **Antar**, alamat (jika antar), tanggal & jam, catatan, metode bayar (Bayar di toko / Transfer).
- Biaya antar datar Rp 10.000 untuk pengantaran; gratis di atas Rp 150.000.
- Kode pesanan unik `SB-YYYYMMDD-XXXX`.
- Halaman detail pesanan dengan status tracker: Menunggu → Dikonfirmasi → Dipanggang → Siap → Selesai.
- Riwayat pesanan di "Pesanan Saya".

### 5.5 Lokasi
- Daftar cabang dengan alamat, telepon, jam buka, dan peta statis bergaya pixel.
- Tombol "Buka di Google Maps".

### 5.6 Profil
- Lihat/ubah nama, email, telepon, alamat, avatar (emoji pixel pilihan).
- Ringkasan statistik: jumlah pesanan, total belanja.

### 5.7 Pengaturan
- Ganti password (password lama, password baru, konfirmasi).
- Preferensi notifikasi (email promo) disimpan di profil.
- Hapus akun (dengan konfirmasi password).

### 5.8 Admin
- Ditandai `is_admin` pada user.
- CRUD produk (tambah, edit, hapus, atur ketersediaan).
- Daftar semua pesanan + ubah status.

## 6. Alur Pengguna Utama

1. Pengunjung membuka beranda → melihat suasana toko.
2. Klik "Pesan Sekarang" → diarahkan ke login/daftar bila belum masuk.
3. Setelah login → menu → tambah keranjang → checkout → pesanan dibuat.
4. Pelanggan memantau status di "Pesanan Saya".
5. Admin mengubah status pesanan; pelanggan melihat progresnya.

## 7. Data Model

- **users**: name, email, password, phone, address, avatar, is_admin, promo_opt_in
- **products**: name, slug, category, description, price, pixel_art, badge, is_available
- **locations**: name, address, phone, open_time, close_time, maps_url, is_main
- **orders**: user_id, code, status, fulfillment, address, notes, scheduled_date, scheduled_time, payment_method, subtotal, delivery_fee, total
- **order_items**: order_id, product_id, product_name, price, qty

## 8. Non-Fungsional

- Responsif (mobile-first, breakpoint 768px & 1024px).
- Aksesibilitas: kontras teks cukup, fokus terlihat, label form eksplisit, animasi menghormati `prefers-reduced-motion`.
- Performa: aset CSS/JS lokal tanpa framework berat; animasi canvas ringan.
- Keamanan: CSRF, validasi server, otorisasi (admin middleware), hashing password.
- Bahasa antarmuka: Indonesia.

## 9. Di Luar Cakupan V1

- Pembayaran online (gateway), kurir, stok bahan baku, laporan penjualan lengkap, notifikasi email sungguhan, multi-bahasa.

## 10. Kriteria Penerimaan

- [x] Pengguna bisa daftar, login, logout, dan data tersimpan.
- [x] Beranda tampil dengan tema pixel sakura dan animasi kelopak.
- [x] Menu bisa difilter & dicari; produk bisa masuk keranjang.
- [x] Checkout membuat pesanan beserta item, total benar (subtotal + ongkir).
- [x] Halaman lokasi, profil, pengaturan berfungsi dan menyimpan data.
- [x] Admin bisa mengelola produk dan status pesanan.
- [x] Semua halaman responsif dan berbahasa Indonesia.
