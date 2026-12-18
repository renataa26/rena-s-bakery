# Arsitektur

## Struktur
- server.mjs menangani permintaan aplikasi dan penyimpanan JSON.
- public/index.html menyediakan kerangka halaman.
- public/app.js mengelola tampilan dan interaksi.
- public/styles.css mengatur tampilan responsif.
- data/store.json dibuat otomatis saat pertama dijalankan.

## Aliran data
Browser mengirim permintaan ke server lokal. Server membaca katalog dan pesanan, menjalankan aturan bisnis, lalu menyimpan perubahan ke berkas JSON. Browser mengambil data terbaru setelah tindakan.

## Model
Product menyimpan id, name, category, price, stock, description.
Order menyimpan id, customerId, customerName, address, items, subtotal, shipping, total, status, courierId, createdAt.
Item menyimpan productId, name, price, quantity.

## Batasan
Penyimpanan berkas dan pemilihan identitas demo ditujukan untuk penggunaan lokal satu proses. Untuk peluncuran nyata, diperlukan layanan identitas, basis data transaksional, pengelolaan data pribadi, pembayaran resmi bila digunakan, dan pengujian operasional.

