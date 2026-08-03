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

| Keunggulan | Deskripsi Detail |
|------------|------------------|
| **Performa Ekstra Cepat & Super Ringan** | Berkat arsitektur Vanilla JS dan CSS Native, peserta tidak perlu mendownload puluhan kilobyte file CSS/JS yang tidak perlu. Aplikasi langsung *render* secara instan. |
| **Sistem Multi-Babak (Qualification/Bracket)** | Penyelenggara dapat membuat alur kompetisi dari Penyisihan, Semifinal, hingga Final dengan meloloskan peserta tertentu secara otomatis. |
| **Sistem Poin Akumulatif** | Menjumlahkan seluruh skor peserta dari setiap babak secara otomatis tanpa campur tangan manual. |
| **Live Leaderboard (Klasemen Real-Time)** | Papan peringkat publik yang diperbarui secara otomatis tanpa perlu *refresh* halaman (menggunakan AJAX polling asinkron ringan). |
| **Desain UI/UX Tingkat Enterprise** | Tampilan elegan bergaya *glassmorphism*, gradien warna dinamis, animasi halus, dan sepenuhnya responsif (100% Mobile-Friendly). Desain terasa seperti e-sport/kompetisi profesional. |
| **ID Card Peserta & Sertifikat Massal** | Modal ID Card eksklusif yang bisa diubah *background*-nya dan diunduh sebagai PDF tajam tanpa *blur*. E-Sertifikat dikirim massal dalam sekali klik. |
| **Anti-Skip Tutorial & Kepatuhan** | Penyelenggara dapat mewajibkan peserta menonton video instruksi (YouTube) selama durasi tertentu tanpa bisa di-skip sebelum ujian dimulai. |

---

## 🛡️ Arsitektur "Anti-Down" & Alur Ujian

Salah satu tantangan terbesar platform CBT adalah lonjakan *traffic* (DDoS mandiri) saat ribuan peserta login atau *submit* bersamaan. E-TestGo telah meminimalisir risiko *server down* melalui lapisan optimasi berikut:

| Lapis Proteksi | Mekanisme & Penjelasan Teknis |
|----------------|-------------------------------|
| **Client-Side Rendering (DOM Caching)** | Data soal tidak dimuat ulang (query DB) setiap pindah nomor. Seluruh paket soal di-*load* ke memori klien (*browser*) sekali di awal. Pindah nomor murni manipulasi CSS tanpa HTTP Request baru. |
| **Auto-Save & Local Storage Sync** | Jawaban disimpan otomatis di *local storage browser* dan dikirim ke server (*sync*) via AJAX API secara asinkron (*batching*). Tidak ada penumpukan request besar saat tombol 'Submit' diklik. |
| **Optimasi Anti-Double Submit** | Tombol 'Akhiri Ujian' menggunakan sistem perlindungan klik ganda (Debounce/Disable otomatis) via JS untuk mencegah *spam request* berulang. |
| **Polling Real-Time Super Ringan** | *Live Leaderboard* tidak me-reload HTML utuh, melainkan hanya *API Polling* JSON Data setiap 30 detik. Sangat menghemat *bandwidth* dibanding *full page refresh* atau WebSockets. |
| **Optimasi Load Aset & Gambar (WebP)** | Server tidak mengirim beban berat gambar. Semua gambar otomatis dikompres ke format `.webp` yang ultra-ringan, dan menggunakan *browser cache headers*. |

---

## 🚀 Kapasitas & Performa (Concurrency)

Dengan konfigurasi server **Hostinger Business Web Hosting** (Spesifikasi: 2 Core CPU, 3GB RAM, 60 Entry Processes, Web Server LiteSpeed, dan PHP 8.3):

| Metrik Kapasitas | Estimasi & Penjelasan |
|------------------|-----------------------|
| **1 Sesi Serentak (Aman & Stabil)** | Maksimal **100 – 150 peserta aktif** dalam waktu bersamaan dalam satu sesi ujian. Di angka ini server masih beroperasi nyaman dengan sisa headroom yang aman. |
| **1 Sesi Serentak (Batas Maksimal)** | Bisa dipaksa hingga **200 – 300 peserta**, namun beresiko memperlambat respons server jika banyak peserta melakukan *submit* di waktu yang berdekatan. |
| **Multi-Sesi / Gelombang (Total Per Hari)** | Jika dibagi 3–5 sesi/gelombang berbeda waktu, platform sanggup melayani **500 hingga 1.000+ peserta per harinya** tanpa beban berlebih. |
| **Limitasi Server Shared (Entry Processes)** | Server *Shared* memiliki batas maksimal 60 koneksi HTTP/PHP per detik. Berkat *DOM Caching* dan *AJAX Sync*, koneksi HTTP tidak menumpuk sehingga batas ini lebih sulit tertembus. |
| **Kapasitas Database** | Arsitektur tabel dinormalisasi agar *query* sangat ringan. Mampu menampung jutaan baris jawaban asalkan limit 300 *Active Database Connections* dari paket hosting tidak dilampaui. |

> **💡 Rekomendasi Aman:** Untuk satu sesi ujian serentak, batas paling aman adalah **100 peserta**. Di atas 150, disarankan membagi ke dalam beberapa gelombang waktu yang berbeda.

---

## 📁 Struktur Direktori Penting

- `app/Http/Controllers/Organizer` : Logika untuk panel penyelenggara.
- `app/Http/Controllers/Peserta` : Logika ujian dan panel peserta.
- `resources/views/leaderboard` : Tampilan klasemen real-time (Public).
- `resources/views/peserta/exam` : Core tampilan ujian (CBT) dan sistem anti-cheat JavaScript.
- `public/css/app.css` : File CSS utama yang mengatur UI/UX keseluruhan.

---
*Dokumentasi ini dikelola khusus untuk pengembang, infrastruktur, dan administrator HVM Digital.*
