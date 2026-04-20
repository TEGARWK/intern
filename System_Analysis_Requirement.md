# System Analysis Requirement (SAR)

**Proyek:** Sistem Manajemen Magang / Magang (Intern Solutions v1)
**Tanggal Analisis:** 2026-02-23

---

## 1. Executive Summary

Aplikasi ini adalah **Sistem Manajemen Magang (Internship Management System) terintegrasi** yang dirancang untuk mengelola siklus hidup peserta magang dari awal masuk hingga lulus (menjadi alumni). Sistem ini tidak hanya berfokus pada administrasi SDM dasar seperti presensi (kehadiran) dan cuti/izin, tetapi juga mengusung konsep **Gamifikasi dan Reward Keuangan (Finance)**. Peserta magang dapat mengerjakan misi, mendapatkan XP untuk naik peringkat (Leaderboard Rank), serta mengumpulkan imbalan ke dalam dompet digital (Wallet) untuk kebutuhan personal atau tabungan perpisahan (Farewell). Admin memiliki kontrol penuh dari pengaturan mainframe, manajemen misi, hingga audit log keamanan.

---

## 2. Tech Stack Detail

Berdasarkan analisis file _dependency_ (`composer.json`), file aplikasi ini dibangun menggunakan stack:

- **Backend / Framework Utama:**
    - **PHP 8.2**
    - **Laravel Framework ^12.0**
- **Frontend & UI Rendering:**
    - **Livewire ^4.1** (Pendekatan berbasis komponen reaktif tanpa perlu framework SPA terpisah seperti React/Vue).
    - Biasanya dipadukan dengan Alpine.js dan TailwindCSS (standar Livewire).
- **3rd Party Libraries Utama:**
    - `barryvdh/laravel-dompdf` (^3.1): Digunakan untuk melakukan kompilasi HTML/View menjadi file PDF. Sangat relevan untuk fitur cetak **ID Card Peserta** dan **Sertifikat Kelulusan**.
    - `simplesoftwareio/simple-qrcode` (^4.2): Digunakan untuk men-generate QR Code unik bagi setiap peserta magang, yang difungsikan untuk proses identifikasi/presensi (Scan QR Petugas/Admin).
- **Dev Tools:** Pest, PHPUnit, Pint, Sail.

---

## 3. User Roles & Persona

Aplikasi ini memiliki 3 peran aktor utama berdasarkan model `App\Models\User` dan _routes middleware_:

1. **Admin (HR / System Manager)**
    - _Persona:_ Pengendali penuh sistem dan manajer HRD.
    - _Akses:_ `admin.*`
    - _Fungsi:_ Mengelola data master (Batch/Angkatan, Interns), memantau kehadiran, memproses cuti/izin, mengatur aturan kehadiran (jam masuk, toleransi telat), membagikan _Missions_, mengelola keuangan (XP Leaderboard & Wallet manual adjustment), mengkonfigurasi sistem (Mainframe), hingga audit keamanan sistem.
2. **Petugas (Scanner / Event Manager)**
    - _Persona:_ Anggota staf khusus atau perangkat di lokasi/gerbang pendaftaran.
    - _Akses:_ `petugas.*`
    - _Fungsi:_ Memiliki hak akses khusus untuk rute`/scan`. Berperan melakukan proses pindai (Scan QR Code) dari ID Card Intern untuk mencatatkan kehadiran secara manual / tervalidasi oleh pihak terpercaya.
3. **Intern (Peserta Magang / Mahasiswa / Siswa)**
    - _Persona:_ Pengguna akhir yang sedang menjalankan program magang.
    - _Akses:_ `intern.*`
    - _Fungsi:_ Melakukan _Check-In/Out_ harian secara mandiri (via dashboard), mengajukan Izin/Cuti, menerima dan mengerjakan _Missions_ (termasuk laporan harian), melihat peringkat XP (Leaderboard), memeriksa saldo _Rewards Wallet_ (Personal/Farewell), dan mengklaim _Rewards_. Dapat memperbarui profil dan melihat riwayat (History).

---

## 4. Key Features List

Berikut adalah daftar fitur fungsional dari relasi rute dan _schema_ database:

### A. Modul Core HR & Kelengkapan Data

- **Manajemen Batch & Intern:** CRUD data Batch/Angkatan dan Intern. Interns menyimpan data institusi/sekolah, domisili provinsi/kabupaten (AJAX regions), dan status (Active/Alumni). Memiliki fitur generate ID Card (PDF) dan konversi status menjadi Alumni (Graduate) termasuk penerbitan Sertifikat Kelulusan.
- **Profil Mandiri (Intern):** Peserta dapat melakukan _update_ data pribadi secara spesifik dan AJAX pemetaan letak _Regions_ di Indonesia.

### B. Modul Kehadiran (Attendance) & Izin (Leave Requests)

- **Time Tracking (Log Harian):** Fitur Check-In, Check-Out, dan jam istirahat (Break Start/End).
- **Verifikasi Scanning (Scan QR Code):** Validasi kehadiran khusus melalui akun Petugas.
- **Attendance Rules & Geofence:** Admin mengatur batasan jam kerja, toleransi keterlambatan, dan (dari history migration) ada implementasi radius/pembatasan area absensi (Geofencing) untuk kehadiran Interns.
- **Konfigurasi Cuti & Izin:** Mengajukan/memilih jenis ketidakhadiran dengan mekanisme _Approve/Reject_ oleh Admin.

### C. Modul Misi, Gamifikasi, & Leaderboard

- **Distribusi Misi (Missions):** Admin membuat _task_ bertenggat waktu dengan nilai saldo (`total_reward`) dan Interns menerima tugasnya, mencatat persentase kontribusi (Contribution), dan mengunggah laporan harian.
- **Gamifikasi & PeringkatXP:** Point logs yang mencatat pendapatan XP dari _Attendance_, _Missions_, maupun apresiasi. Sistem Papan Peringkat (Leaderboard) dengan fitur 'Special Rank' (Penyesuaian paksa posisi dari admin) serta fitur Klaim Hadiah Peringkat (_Rank Rewards Claims_).

### D. Modul Keuangan (Wallet) & Nexus

- **Multi-Wallet Model:** Setiap Intern mendapat 2 buku rekening: _Personal Wallet_ dan _Farewell Wallet_ (Saldo tabungan kelulusan).
- **Wallet Ledger:** Logging lengkap _credit/debit_ yang merinci transaksi pemberian _reward_ dari penyelesaian misi atau penyesuaian (_Adjust_) secara manual yang dimasukkan Admin.
- **Gallery (Media & Nexus):** Modul penyimpanan aset foto/video per batch serta tautan YouTube.

### E. Modul Utility & Mainframe Sistem

- **Mainframe Settings & Holidays:** Setting global, penetapan libur.
- **Audit Logs:** Rekam jejak _security_ tiap ubahan _record_ yang dilakukan akun manapun (`action`, `target_table`, `metadata`).
- **Notification & OTP Request:** Pengiriman notifikasi lokal (Read/Unread system) dan manajemen _channel_ OTP (Email/Telegram) jika ada verifikasi _password_ / fitur penting lain.

---

## 5. Rekomendasi Pengembangan & Prioritas Refactor

Berdasarkan pembacaan skema "Legacy" yang di-_handover_ ini, ada tiga sorotan utama jika dilakukan refactor atau penambahan fitur baru:

1. **Prioritas Refactor 1: Race Condition & ACID Compliance pada Modul Finance/XP Log**
    - **Analisis:** Modul Misi (Rewards), Attendance, dan XP _adjustments_ (Wallet Transactions & Points Logs) sangat rentan saling timpa (_race condition_), apalagi ketika banyak intern yang _checkout_ dari _misson_ dalam waktu yang sama persis (contoh: _cron distribution_ atau submit klaim massal).
    - **Tindakan:** Pastikan penggunaan _Database Transactions_ (`DB::transaction`) di semua _controller_ yang mengedit _balance_ Wallet dan menginput/mengalkulasikan `points` atau `amount`. Terapkan skema _Locking_ (`локForUpdate()`) di _Eloquent builder_ saat menarik saldo awal/akhir user.
2. **Prioritas Security 2: Geolocation & Spoofing Validasi `Check-In`**
    - **Analisis:** Rute `intern.attendance.checkin` hanya diproses via _Post_. Jika aturan Geofencing/RADIUS benar-benar digunakan, fitur ini rawan ditembus (diakali dengan Fake GPS) kecuali disertakan proteksi lain (seperti _OTP validation_ saat absen, foto _Selfie_, atau paksaan untuk diseken oleh `Petugas`).
    - **Tindakan:** Pastikan pengecekan jarak _(distance computation)_ ada pada _Backend_ (Controller/Service), BUKAN percaya pada metadata JSON yang dilempar dari JavaScript Frontend.
3. **Prioritas Refactor 3: Authorization Checks (Insecure Direct Object Reference / IDOR)**
    - **Analisis:** Di route `intern`, fungsi seperti `/leave/{leaveRequest}` pakai metode DELETE dan `/missions/{mission}/accept`.
    - **Tindakan:** Wajib divalidasi kuat melalui _Policy / Gates_ agar seorang Intern A tidak bisa menghapus `leaveRequest` Intern B, atau mensubmit log harian ke `missionMember` yang bukan miliknya. Refactor semua pengecekan tersebut dengan _Form Request Authorization_ atau Laravel Policies (`$user->can()`).
4. **Prioritas Refactor 4: Skalabilitas Log Absensi**
    - **Analisis:** Menyorot ukuran tipe kolom yang dipusatkan di `attendance_logs` dengan status "normal, flagged, rejected", yang berpotensi memiliki jutaan baris dalam 1-2 batch magang.
    - **Tindakan:** Pastikan sudah ada _Index_ komposit pada kolom `intern_id` + `scan_time` pada file `2026_02_06_041000_add_performance_indexes.php` (atau dimodifikasi lagi jika lambat pada Dashboard).
