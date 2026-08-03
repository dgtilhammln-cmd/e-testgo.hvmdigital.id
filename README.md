# E-TestGo - Premium Digital CBT Platform

E-TestGo adalah platform Computer Based Test (CBT) dan e-learning berbasis web yang didesain secara spesifik untuk menyelenggarakan kompetisi, olimpiade, dan ujian sekolah berskala menengah hingga besar dengan tampilan UI/UX yang sangat premium, modern, dan *mobile-friendly*.

---

## 👨‍💻 Developer & Dukungan

**Dikembangkan oleh:** HVM Digital (hvmdigital.id)

**Tech Stack Utama:** 
- Backend: Laravel 11 (PHP 8.2+)
- Database: MySQL 8.x / MariaDB
- Frontend: JavaScript Vanilla (ES6+), CSS Native (tanpa framework eksternal seperti Tailwind/Bootstrap) untuk menjamin performa rendering UI maksimal dan kustomisasi pixel-perfect.

---

## 🎯 Tujuan & Fungsi Utama

1. **Penyelenggaraan Ujian Skala Besar:** Memfasilitasi instansi, sekolah, maupun organizer kompetisi untuk mengadakan ujian dengan sistem gugur (Bracket/Babak) atau sistem poin akumulatif.
2. **Keterlibatan Peserta (Engagement):** Memiliki fitur Live Leaderboard (Klasemen Real-time) dan ID Card interaktif (bisa diunduh ke PDF) yang membuat sensasi kompetisi semakin hidup layaknya game/e-sport.
3. **Integritas Ujian:** Sistem penguncian layar otomatis (Kiosk/Fullscreen Mode), Anti-Tab, Anti-Minimize, dan wajib tonton video tutorial untuk meminimalisir kecurangan atau kebingungan peserta.

---

## ✨ Fitur Unggulan & Kelebihan

- **Sistem Multi-Babak (Qualification/Bracket System):** Penyelenggara dapat membuat alur kompetisi dari Penyisihan, Semifinal, hingga Final dengan meloloskan peserta tertentu secara otomatis.
- **Sistem Poin Akumulatif:** Menjumlahkan seluruh skor peserta dari setiap babak secara otomatis.
- **Live Leaderboard:** Papan peringkat publik yang diperbarui secara otomatis *(real-time)* tanpa perlu *refresh* halaman secara manual (menggunakan AJAX polling).
- **Desain UI/UX Premium:** Tampilan elegan bergaya *glassmorphism*, gradien warna dinamis, animasi halus, dan sepenuhnya responsif untuk HP maupun Desktop.
- **ID Card Peserta Custom:** Modal ID Card eksklusif untuk tiap peserta yang bisa diubah *background*-nya oleh Organizer. Terintegrasi dengan fitur unduh ke PDF tajam.
- **Anti-Skip Tutorial:** Penyelenggara dapat mewajibkan peserta menonton video instruksi dari YouTube selama 60 detik tanpa bisa di-skip sebelum ujian dimulai.

---

## 🛡️ Arsitektur "Anti-Down" & Alur Ujian

Salah satu tantangan terbesar platform CBT adalah lonjakan *traffic* (DDoS mandiri) saat ribuan peserta login atau *submit* jawaban secara bersamaan. E-TestGo menangani ini dengan alur arsitektur berikut:

1. **Data Caching & Token Session:** Data soal tidak dimuat ulang dari database setiap kali peserta berpindah nomor. Soal di-*load* seluruhnya ke dalam memori klien (*DOM*) saat pertama kali ujian dimulai.
2. **Local Storage / State Management:** Jawaban peserta disimpan sementara secara lokal (*auto-save* ke *local storage* JavaScript) dan disinkronisasikan ke server melalui *background request* (AJAX) secara periodik. Jika koneksi terputus, jawaban tidak akan hilang dan tetap bisa dikirim ulang.
3. **Queue & Background Jobs (Opsional):** Proses kalkulasi skor di akhir ujian dapat menggunakan antrean (Jobs/Queue) untuk mencegah lonjakan pemrosesan CPU di server. 
4. **Optimasi Asset & CDN:** Semua gambar (seperti avatar dan poster) menggunakan format WebP dan dikompresi otomatis saat proses upload (menggunakan library Intervention Image). Animasi sepenuhnya mengandalkan CSS/GPU *Hardware Acceleration*.

---

## 🚀 Kapasitas & Performa (Concurrency)

Dengan konfigurasi server Linux (VPS) menengah (contoh: 4 Core CPU, 8GB RAM) yang dioptimasi dengan *OPCache* PHP:
- **Kapasitas Ujian Serentak (Concurrent Users):** Mampu menangani **5.000 hingga 10.000 peserta aktif** secara bersamaan.
- **Kapasitas Database:** Arsitektur tabel (seperti `answers` dan `exam_sessions`) yang dinormalisasi dengan baik memastikan *query* ringan, sehingga sanggup menampung jutaan baris data jawaban tanpa hambatan, asalkan konfigurasi indeks database optimal.

---

## 📁 Struktur Direktori Penting

- `app/Http/Controllers/Organizer` : Logika untuk panel penyelenggara.
- `app/Http/Controllers/Peserta` : Logika ujian dan panel peserta.
- `resources/views/leaderboard` : Tampilan klasemen real-time (Public).
- `resources/views/peserta/exam` : Core tampilan ujian (CBT) dan sistem anti-cheat JavaScript.
- `public/css/app.css` : File CSS utama yang mengatur UI/UX keseluruhan.

---
*Dokumentasi ini dikelola khusus untuk pengembang, infrastruktur, dan administrator HVM Digital.*
