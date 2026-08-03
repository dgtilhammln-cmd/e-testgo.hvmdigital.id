# E-TestGo - Premium Digital CBT Platform

E-TestGo adalah platform Computer Based Test (CBT) dan e-learning berbasis web yang didesain secara spesifik untuk menyelenggarakan kompetisi, olimpiade, dan ujian sekolah berskala menengah hingga besar dengan tampilan UI/UX yang sangat premium, modern, dan *mobile-friendly*.

---

## 👨‍💻 Developer & Dukungan

**Dikembangkan oleh:** HVM Digital (hvmdigital.id)

**Tech Stack & Teknologi Utama:** 
- **Backend Framework:** Laravel 11 (PHP 8.2+) dengan arsitektur MVC.
- **Database:** MySQL 8.x / MariaDB yang telah dioptimasi dengan indexing ketat.
- **Frontend / Client-Side:** JavaScript Vanilla (ES6+) murni, Fetch API untuk AJAX, dan Web Storage API. Tidak menggunakan jQuery atau framework JS berat seperti React/Vue agar load time instan.
- **Styling:** CSS Native/Vanilla (Custom Properties, Flexbox/Grid, Animations). Tidak menggunakan framework eksternal seperti Tailwind/Bootstrap demi kebebasan desain pixel-perfect, ukuran file super kecil, dan performa rendering UI maksimal (Hardware Acceleration).
- **Asset Management:** Intervention Image (Auto WebP compression) & domPDF (untuk generate sertifikat/ID Card).

---

## 🎯 Tujuan & Fungsi Utama

1. **Penyelenggaraan Ujian Skala Besar:** Memfasilitasi instansi, sekolah, maupun organizer kompetisi untuk mengadakan ujian dengan sistem gugur (Bracket/Babak) atau sistem poin akumulatif.
2. **Keterlibatan Peserta (Engagement):** Memiliki fitur Live Leaderboard (Klasemen Real-time) dan ID Card interaktif (bisa diunduh ke PDF) yang membuat sensasi kompetisi semakin hidup layaknya game/e-sport.
3. **Integritas Ujian:** Sistem penguncian layar otomatis (Kiosk/Fullscreen Mode), Anti-Tab, Anti-Minimize, dan wajib tonton video tutorial untuk meminimalisir kecurangan atau kebingungan peserta.

---

## ✨ Fitur Unggulan & Kelebihan Utama

Platform ini memiliki berbagai **kelebihan absolut** dibandingkan CBT konvensional:
- **Performa Ekstra Cepat & Super Ringan:** Berkat arsitektur Vanilla JS dan CSS Native, peserta tidak perlu mendownload puluhan kilobyte file CSS/JS yang tidak perlu. Aplikasi langsung *render* secara instan.
- **Sistem Multi-Babak (Qualification/Bracket System):** Penyelenggara dapat membuat alur kompetisi dari Penyisihan, Semifinal, hingga Final dengan meloloskan peserta tertentu secara otomatis.
- **Sistem Poin Akumulatif:** Menjumlahkan seluruh skor peserta dari setiap babak secara otomatis.
- **Live Leaderboard (Klasemen Real-Time):** Papan peringkat publik yang diperbarui secara otomatis tanpa perlu *refresh* halaman secara manual (menggunakan mekanisme AJAX polling asinkron yang sangat ringan).
- **Desain UI/UX Tingkat Enterprise:** Tampilan elegan bergaya *glassmorphism*, gradien warna dinamis, animasi halus, dan sepenuhnya responsif (100% Mobile-Friendly). Desainnya tidak membosankan seperti ujian CBT pada umumnya, melainkan terasa seperti e-sport/kompetisi profesional.
- **ID Card Peserta Custom & Sertifikat:** Modal ID Card eksklusif untuk tiap peserta yang bisa diubah *background*-nya oleh Organizer dan diunduh sebagai PDF tajam tanpa *blur*. E-Sertifikat dikirim massal dalam sekali klik.
- **Anti-Skip Tutorial & Kepatuhan:** Penyelenggara dapat mewajibkan peserta menonton video instruksi (YouTube) selama durasi tertentu tanpa bisa di-skip sebelum ujian dimulai.

---

## 🛡️ Arsitektur "Anti-Down" & Alur Ujian

Salah satu tantangan terbesar platform CBT adalah lonjakan *traffic* secara bersamaan (sering disebut *DDoS mandiri*) saat ribuan peserta menekan tombol login atau mengirim (submit) jawaban pada detik yang sama. E-TestGo telah meminimalisir risiko server down melalui beberapa lapis optimasi berikut:

1. **Client-Side Rendering (DOM Caching):** Data soal beserta pilihan ganda tidak dimuat ulang (query) ke database setiap kali peserta berpindah nomor soal. Seluruh paket soal di-*load* ke dalam memori klien (*browser DOM*) hanya satu kali saat ujian pertama kali dimulai. Pemindahan nomor murni mengandalkan manipulasi CSS (hide/show) via JavaScript tanpa *loading request*.
2. **Auto-Save & Local Storage Sync:** Jawaban peserta yang dipilih otomatis tersimpan di *local storage browser* dan akan dikirim ke server (*sync*) melalui HTTP *background request* (AJAX API) dalam *batch*. Dengan cara ini, tidak ada penumpukan request saat tombol 'Submit' terakhir diklik, karena mayoritas data jawaban sudah dicicil penyimpanannya. 
3. **Optimasi Anti-Double Submit:** Tombol 'Akhiri Ujian' menggunakan sistem perlindungan klik ganda (Debounce/Disable otomatis) melalui JavaScript untuk mencegah spam *request* berulang yang sering kali mematikan server.
4. **Mekanisme Polling Real-Time Super Ringan:** Fitur *Live Leaderboard* tidak me-reload seluruh halaman HTML, melainkan melakukan *API Polling* via AJAX untuk mengambil JSON Data skor terbaru setiap 30 detik. Ini menghemat penggunaan *bandwidth* secara masif dibandingkan menggunakan *full page refresh* atau membebani server dengan koneksi konstan seperti WebSockets (kecuali jika di scale-up ke infrastruktur Redis/Pusher).
5. **Optimasi Load Aset & Gambar (WebP):** Server tidak lagi mengirim beban berat gambar. Semua foto, avatar, atau logo otomatis dikompres menjadi `.webp` yang berukuran sangat ringan, dan *browser cache headers* diterapkan untuk meminimalkan transmisi ulang gambar antar halaman ujian.

---

## 🚀 Kapasitas & Performa (Concurrency)

Dengan konfigurasi server **Hostinger Business Web Hosting** (Spesifikasi: 2 Core CPU, 3GB RAM, 60 Entry Processes, Web Server LiteSpeed, dan PHP 8.3):
- **Kapasitas Ujian Serentak (Concurrent Users):** Mampu menangani **300 hingga 500 peserta aktif** secara bersamaan. (Jika jadwal ujian dibagi menjadi beberapa sesi/gelombang, platform ini sanggup melayani ribuan peserta per harinya).
- **Limitasi Server Shared:** Perlu diperhatikan bahwa paket hosting *Shared/Business* memiliki batasan `Entry Processes` (maksimal 60 koneksi HTTP yang dieksekusi PHP secara bersamaan per detik). Namun berkat arsitektur *DOM Caching* dan *AJAX Sync* E-TestGo, batas ini sudah dioptimalkan agar koneksi tidak menumpuk.
- **Kapasitas Database:** Arsitektur tabel (seperti `answers` dan `exam_sessions`) yang dinormalisasi dengan baik memastikan *query* ringan, asalkan kuota limit database (maksimal 300 koneksi bersamaan) dari paket hosting tidak terlampaui.

---

## 📁 Struktur Direktori Penting

- `app/Http/Controllers/Organizer` : Logika untuk panel penyelenggara.
- `app/Http/Controllers/Peserta` : Logika ujian dan panel peserta.
- `resources/views/leaderboard` : Tampilan klasemen real-time (Public).
- `resources/views/peserta/exam` : Core tampilan ujian (CBT) dan sistem anti-cheat JavaScript.
- `public/css/app.css` : File CSS utama yang mengatur UI/UX keseluruhan.

---
*Dokumentasi ini dikelola khusus untuk pengembang, infrastruktur, dan administrator HVM Digital.*
