# Laporan QA Per-Role

Tanggal: **04 Maret 2026**  
Lingkungan uji: **Local (MySQL)**  
Metode: **Automated feature testing (Laravel/PHPUnit)**

## Ringkasan Hasil

- Total suite per-role: **25 test**, **95 assertion**, **100% pass**.
- Seluruh role utama telah diuji: **admin**, **intern**, **petugas**, **dosen**.
- Validasi notifikasi yang diuji: **berjalan (pass)** pada skenario bisnis utama.

Perintah agregat:

```bash
DB_CONNECTION=mysql DB_DATABASE=intern DB_HOST=127.0.0.1 DB_PORT=3306 DB_USERNAME=root DB_PASSWORD= php artisan test --filter=RoleFeatureTest
```

Hasil agregat:
- **PASS** `Tests\Feature\Admin\AdminRoleFeatureTest`
- **PASS** `Tests\Feature\Intern\InternRoleFeatureTest`
- **PASS** `Tests\Feature\Petugas\PetugasRoleFeatureTest`
- **PASS** `Tests\Feature\Dosen\DosenRoleFeatureTest`

---

## Cakupan Uji Per Role

## 1) Role Admin

File test: `tests/Feature/Admin/AdminRoleFeatureTest.php`

### Cakupan
- Akses halaman inti admin (dashboard, attendance, audit, batches, finance, gallery, gamification, interns, leave, logbooks, missions, rank rewards, security, settings, universities, users, alumni).
- Guard role: non-admin tidak boleh mengakses dashboard admin.
- Validasi input mission: request kosong memicu error validasi sesuai field wajib.
- Skenario notifikasi 1: saat admin membuat mission dan assign intern, notifikasi `MissionAssigned` terkirim ke intern.
- Skenario notifikasi 2: saat admin approve weekly report, notifikasi `LogbookApprovedNotification` terkirim ke dosen batch terkait.

### Hasil
- **5 test pass**
- **37 assertion pass**

---

## 2) Role Intern

File test: `tests/Feature/Intern/InternRoleFeatureTest.php`

### Cakupan
- Akses halaman inti intern (`/intern/dashboard`, `/intern/missions`, `/intern/history`, `/intern/leave`, `/intern/logbook`, `/intern/profile`, `/intern/rewards`, `/intern/ai-chat`).
- Guard role: non-intern tidak boleh mengakses dashboard intern.
- Flow mission:
  - intern dapat menerima mission publik,
  - intern dapat submit laporan mission,
  - intern tidak dapat menerima mission private.
- Skenario notifikasi: saat intern submit klaim reward, notifikasi `AdminRewardClaimNotification` terkirim ke admin.
- Flow AI chat dasar: create conversation, get messages, delete conversation.
- Validasi leave request: tanggal lampau ditolak.

### Hasil
- **7 test pass**
- **29 assertion pass**

---

## 3) Role Petugas

File test: `tests/Feature/Petugas/PetugasRoleFeatureTest.php`

### Cakupan
- Akses halaman scanner petugas (`/petugas/scan`).
- Guard role: non-petugas tidak boleh akses scanner.
- Flow scan:
  - scan pertama menghasilkan check-in,
  - scan kedua menghasilkan check-out,
  - kode tidak dikenal ditolak dengan response error.

### Hasil
- **4 test pass**
- **8 assertion pass**

Catatan notifikasi:
- Pada flow petugas tidak ada pengiriman notifikasi eksplisit yang terdefinisi sebagai output bisnis; yang tervalidasi adalah proses scan, status response, dan konsistensi alur endpoint.

---

## 4) Role Dosen

File test: `tests/Feature/Dosen/DosenRoleFeatureTest.php`

### Cakupan
- Akses halaman inti dosen (`/dosen/profile`, `/dosen/students`, `/dosen/reports`, detail student, detail logbook).
- Guard role: non-dosen tidak boleh akses area dosen.
- Otorisasi lintas batch:
  - dosen tidak bisa membuka detail mahasiswa di batch lain,
  - dosen tidak bisa membuka logbook mahasiswa batch lain.
- Update profile dosen berhasil (name/email).
- Export PDF logbook dosen untuk mahasiswa batch sendiri berjalan (`assertDownload`).
- Filter laporan dosen tervalidasi: hanya report `approved` dari batch dosen yang tampil.
- Notifikasi dosen tervalidasi:
  - mark single notification as read,
  - mark all notifications as read.

### Hasil
- **9 test pass**
- **21 assertion pass**

Catatan notifikasi:
- Dosen sebagai penerima notifikasi logbook approved dan flow baca notifikasi (`/notifications/{id}/read`, `/notifications/read-all`) sudah tervalidasi.

---

## Daftar File Test yang Ditambahkan

- `tests/Feature/Admin/AdminRoleFeatureTest.php`
- `tests/Feature/Intern/InternRoleFeatureTest.php`
- `tests/Feature/Petugas/PetugasRoleFeatureTest.php`
- `tests/Feature/Dosen/DosenRoleFeatureTest.php`

---

## Gap Cakupan (Belum Diuji End-to-End)

- Uji browser real (visual/UI interaksi JavaScript) belum dilakukan dalam laporan ini.
- Uji notifikasi delivery channel selain database (mis. email/push) belum tercakup.
- Uji performa/load dan concurrency (race condition) belum masuk scope suite ini.
- Sebagian endpoint destruktif/high-impact (delete/purge skala besar) belum dijalankan sebagai safety non-intrusive.

---

## Rekomendasi Lanjutan

- Tambah layer E2E browser test (Playwright/Dusk) untuk validasi UI dan journey aktual user.
- Tambah skenario negative/security test per role (IDOR indikatif, boundary payload, repeated submit).
- Integrasikan suite per-role ini ke CI agar regression cepat terdeteksi setiap perubahan.
