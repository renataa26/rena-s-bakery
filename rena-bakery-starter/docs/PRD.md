# PRD — Rena’s Bakery

## 1. Ringkasan
Rena’s Bakery menjual roti, pastry, dan kue melalui web. Pelanggan memilih produk dan memesan. Admin menyiapkan pesanan dan menugaskan pengantar. Pengantar memperbarui perjalanan hingga selesai.

## 2. Tujuan
- Memudahkan pelanggan menemukan produk dan mengetahui total biaya sebelum memesan.
- Membantu toko mengelola stok dan memproses pesanan secara konsisten.
- Memberikan status pengantaran yang mudah dipahami.
- Ukur jumlah pesanan selesai, pembatalan, dan waktu dari diterima hingga selesai.

## 3. Pengguna
| Peran | Kebutuhan | Tindakan |
| --- | --- | --- |
| Pelanggan | Memilih produk dan memantau pesanan | Melihat katalog, mengisi alamat, checkout, melihat riwayat |
| Pengantar | Mengetahui tugas pengantaran | Melihat tugas, mulai antar, menandai selesai |
| Admin | Mengelola toko | Mengubah katalog dan stok, menyiapkan pesanan, menugaskan pengantar |

## 4. Ruang lingkup
Versi starter mencakup katalog, pencarian, keranjang, checkout simulasi, pengurangan stok, riwayat, pengelolaan produk, penugasan, dan perubahan status. Pemilihan peran digunakan untuk demonstrasi lokal. Pembayaran nyata, akun produksi, peta, notifikasi eksternal, dan pengiriman otomatis berada di luar versi starter.

## 5. Cerita pengguna dan kriteria penerimaan
- Sebagai pelanggan, saya ingin mencari produk agar mudah memilih. Hasil mengikuti kata pencarian dan kategori.
- Sebagai pelanggan, saya ingin melihat total sebelum checkout. Total mencakup harga item dan ongkir tetap yang ditampilkan.
- Sebagai pelanggan, saya ingin memantau pesanan. Riwayat menunjukkan status terbaru dan rincian item.
- Sebagai admin, saya ingin mengubah harga dan stok. Katalog menampilkan nilai terbaru.
- Sebagai admin, saya ingin menugaskan pengantar setelah pesanan siap. Tugas muncul pada pengantar yang dipilih.
- Sebagai pengantar, saya ingin menyelesaikan tugas. Status berubah dan terlihat oleh pelanggan serta admin.

## 6. Alur status
Pesanan diterima → disiapkan → siap diantar → dalam pengantaran → selesai.
Admin dapat membatalkan sebelum pengantaran dimulai. Pembatalan mengembalikan stok sekali. Admin menugaskan pengantar ketika pesanan siap.

## 7. Aturan bisnis
- Harga dan stok dihitung ulang dari katalog saat pesanan dibuat.
- Jumlah item harus bilangan bulat positif dan tidak melebihi stok.
- Stok berkurang ketika pesanan dibuat.
- Harga pada pesanan disimpan sebagai salinan agar perubahan katalog tidak mengubah riwayat.
- Ongkir starter memakai tarif tetap Rp10.000.
- Pembayaran ditampilkan sebagai simulasi dan tidak menagih pelanggan.

## 8. Arah desain
Gunakan krem hangat, espresso, dan merah ceri. Judul memakai serif, teks antarmuka memakai sans-serif. Foto produk menjadi fokus jika tersedia. Hindari gradien mencolok, kartu berulang tanpa fungsi, dan slogan generik. Tata letak harus nyaman di ponsel, memiliki fokus keyboard yang terlihat, serta pesan kesalahan yang jelas.

## 9. Kriteria selesai
Alur checkout sampai selesai berjalan dengan data lokal. Admin dapat mengubah produk dan menugaskan pengantar. Data tetap tersedia setelah server dimulai ulang. Pengguna dapat memahami keadaan kosong dan kesalahan.

