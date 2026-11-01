# Task: Implement Basic SEO for Singgah Ngopi Website

Saya ingin menerapkan Basic SEO pada website Singgah Ngopi yang dibangun menggunakan Laravel.

**Website:** https://singgah-ngopi.lbbmkrm.me/

## 1. Tujuan

Tujuan utama adalah meningkatkan kemungkinan website muncul ketika pengguna mencari nama usaha **"Singgah Ngopi"** melalui Google.

Fokus utama adalah Brand SEO, yaitu memastikan identitas usaha dan website dapat dikenali oleh mesin pencari.

Tidak perlu menerapkan strategi SEO tingkat lanjut. Prioritaskan implementasi yang sederhana, relevan, dan sesuai dengan struktur proyek yang sudah ada.

## 2. Informasi Bisnis

Gunakan informasi berikut sebagai dasar konten SEO:

- Nama usaha: Singgah Ngopi
- Jenis usaha: Kedai kopi lokal
- Lokasi: Desa Sei Mencirim, Kecamatan Sunggal, Kabupaten Deli Serdang
- Mulai beroperasi: 2018
- Menu unggulan: Kopi sanger
- Produk: Minuman kopi, minuman non-kopi, dan camilan
- Kisaran harga minuman: Rp8.000–Rp20.000
- Karakter usaha: Kedai kopi sederhana dengan suasana santai dan akrab
- Target pengunjung: Masyarakat sekitar, anak muda, mahasiswa, dan orang yang mencari tempat nongkrong.

Gunakan bahasa Indonesia yang natural. Hindari keyword stuffing atau pengulangan nama usaha secara berlebihan.

Jangan membuat informasi yang belum terverifikasi, seperti nomor telepon, koordinat, jam operasional, alamat jalan lengkap, fasilitas, sertifikasi, kualitas bahan baku, atau klaim khusus lainnya.

## 3. Implementasi SEO

Periksa struktur proyek terlebih dahulu, kemudian implementasikan hal berikut:

### A. Metadata

- Tambahkan title yang unik dan relevan.
- Tambahkan meta description.
- Tambahkan meta charset dan viewport jika belum tersedia.
- Tambahkan canonical URL yang mengarah ke URL utama website.
- Gunakan title yang mengandung nama "Singgah Ngopi".
- Pastikan setiap halaman publik memiliki metadata yang sesuai.

Contoh homepage:

- Title: Singgah Ngopi | Kedai Kopi di Sei Mencirim
- Description: Singgah Ngopi merupakan kedai kopi lokal di Desa Sei Mencirim, Kecamatan Sunggal. Nikmati kopi sanger dan pilihan minuman lainnya dengan suasana santai dan akrab.

### B. Struktur HTML

- Pastikan setiap halaman memiliki satu H1 utama.
- Gunakan H2 dan H3 secara hierarkis.
- Gunakan elemen HTML semantik seperti header, main, section, article, dan footer jika sesuai.
- Pastikan konten utama dapat dibaca oleh crawler mesin pencari.

### C. Konten

Pastikan halaman utama menjelaskan:

- Nama usaha Singgah Ngopi.
- Bahwa Singgah Ngopi merupakan kedai kopi.
- Lokasi usaha di Desa Sei Mencirim, Kecamatan Sunggal.
- Menu kopi sanger sebagai salah satu menu unggulan.
- Karakter kedai sebagai tempat berkumpul dengan suasana santai dan akrab.

Sesuaikan konten dengan desain website yang sudah ada. Jangan mengubah desain secara drastis.

### D. Open Graph dan Social Metadata

Tambahkan metadata dasar:

- og:title
- og:description
- og:type
- og:url
- og:image

Gunakan gambar yang memang tersedia di proyek, misalnya logo atau gambar utama website. Jangan membuat path gambar baru yang belum tersedia.

### E. Sitemap XML

- Buat sitemap.xml yang sesuai dengan mekanisme Laravel.
- Masukkan hanya halaman publik yang memang dapat diakses.
- Jangan memasukkan halaman login, dashboard, kasir, atau halaman internal lainnya.
- Pastikan URL menggunakan HTTPS dan domain utama.

### F. Robots.txt

Buat atau perbarui robots.txt agar crawler dapat mengakses halaman publik.
Cantumkan lokasi sitemap jika sitemap sudah tersedia.
Jangan mengandalkan robots.txt sebagai mekanisme keamanan halaman internal.

### G. Favicon

Pastikan favicon menggunakan logo Singgah Ngopi yang sudah tersedia di proyek.

### H. Structured Data

Jika memungkinkan, tambahkan structured data JSON-LD sederhana menggunakan tipe bisnis yang sesuai, seperti CafeOrCoffeeShop atau LocalBusiness.
Gunakan hanya informasi yang benar-benar tersedia dan terverifikasi.
Jangan mengarang alamat lengkap, nomor telepon, koordinat, atau jam operasional.

## 4. Batasan Implementasi

- Gunakan arsitektur Laravel yang sudah ada.
- Jangan menginstal package tambahan jika tidak diperlukan.
- Jangan mengubah sistem autentikasi, POS, database, atau fitur internal.
- Jangan mengubah desain UI secara drastis.
- Jangan membuat halaman baru jika belum diperlukan.
- Jangan menghapus atau mengubah fungsi yang sudah berjalan.
- Pastikan metadata tidak menyebabkan duplikasi atau konflik antarhalaman.
- Perhatikan mekanisme Blade layout/component yang sudah digunakan proyek.

## 5. Verifikasi

Setelah implementasi:

1. Periksa hasil HTML melalui browser atau View Page Source.
2. Pastikan title dan meta description muncul dengan benar.
3. Pastikan canonical URL benar.
4. Pastikan sitemap.xml dapat diakses.
5. Pastikan robots.txt dapat diakses.
6. Pastikan halaman publik dapat diindeks.
7. Pastikan halaman internal tidak dimasukkan ke sitemap.
8. Jalankan pemeriksaan route dan konfigurasi Laravel yang relevan.
9. Pastikan tidak ada error pada halaman website.

## 6. Laporan Hasil

Setelah selesai, berikan laporan yang mencakup:

- File yang diubah atau dibuat.
- Penjelasan perubahan yang dilakukan.
- Metadata yang diterapkan.
- URL sitemap dan robots.txt.
- Hasil verifikasi.
- Hal yang masih memerlukan informasi atau konfirmasi dari pemilik usaha.

Kerjakan secara bertahap. Periksa struktur proyek terlebih dahulu sebelum mengubah kode. Jangan berasumsi mengenai struktur file atau cara pemanggilan layout Blade.
