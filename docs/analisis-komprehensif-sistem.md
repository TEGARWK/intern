# Laporan Analisis Komprehensif Sistem

Tanggal pengujian: **04 Maret 2026**
Metode: **Black-box + source inspection terbatas (non-intrusive)**

## 1) Executive Summary

Website ini adalah sistem manajemen magang internal **Dagang Creative - Intern Solutions** berbasis Laravel, dengan modul utama: manajemen intern, absensi, misi/reward, logbook, keuangan wallet, AI chat, keamanan sesi, dan audit trail.

Secara umum, pemisahan akses per role (`admin`, `intern`, `petugas`, `dosen`) sudah jelas dan route-gating sudah konsisten memakai middleware `auth` + `role`.

### Temuan prioritas (urut severity)
1. **Critical** - Secret API key tercatat plaintext di log saat update settings.
2. **High** - Endpoint logout menerima `GET` (`/logout`) sehingga rawan CSRF logout.
3. **High** - User nonaktif (`is_active=false`) masih bisa login.
4. **High** - Approval misi tidak idempotent dan berpotensi reward ganda.
5. **High** - Debit wallet manual tidak cek saldo minimum (saldo bisa negatif).
6. **Medium** - Exception mentah ditampilkan ke UI settings (indikasi info leakage).
7. **Medium** - Force logout user belum benar-benar invalidasi sesi (placeholder).
8. **Medium** - State machine absensi longgar, berpotensi inkonsistensi status/hitung jam.
9. **Medium** - Query homepage berpotensi N+1 pada skala data besar.
10. **Medium** - Baseline test feature gagal default (`php artisan test`).

### Risiko utama
- Kebocoran kredensial API dan informasi internal.
- Ketidakakuratan finansial/reward akibat aksi non-idempotent.
- Integritas data absensi terganggu karena state transition tidak ketat.
- Kualitas rilis menurun karena baseline testing belum stabil.

### Rekomendasi prioritas
- **P0**: Hentikan logging payload sensitif, hapus GET logout, enforce cek `is_active` saat login.
- **P1**: Jadikan approval reward idempotent, tambah guard saldo wallet agar tidak negatif.
- **P2**: Refactor state machine absensi dan perkuat setup testing.

---

## 2) Dokumentasi Sistem (Fungsional)

## 2.1 Sitemap

### Public / Guest
- `GET /` - Landing page (batch + top performers)
- `GET /protocol` - Halaman protokol/informasi
- `GET /batch/{batch}` - Detail batch publik
- `GET/POST /login` - Login
- `POST /logout` - Logout
- `GET /logout` - Legacy logout endpoint (berisiko)

### Admin (`/admin/*`)
- Dashboard: `/admin/dashboard`
- Intern: `/admin/interns*`
- User account: `/admin/users*`
- Universitas: `/admin/universities*`
- Batch: `/admin/batches*`
- Attendance: `/admin/attendance*`
- Missions: `/admin/missions*`
- Finance: `/admin/finance/ledger`, `/admin/finance/savings`, `/admin/finance/adjust`
- Gamification/Rank rewards: `/admin/gamification/*`, `/admin/rank-rewards*`
- Leave: `/admin/leave*`
- Logbook review: `/admin/logbooks*`
- Alumni/certificate: `/admin/alumni*`
- Gallery: `/admin/gallery*`
- Security: `/admin/security*`
- Audit logs: `/admin/audit`
- Mainframe settings: `/admin/settings/mainframe`

### Intern (`/intern/*`)
- Dashboard: `/intern/dashboard`
- Missions/history/rewards: `/intern/missions`, `/intern/history`, `/intern/rewards`
- Attendance actions: `/intern/attendance/*`
- Leave request: `/intern/leave*`
- Logbook: `/intern/logbook*`
- Profile: `/intern/profile*`, region AJAX `/intern/regions/*`
- AI chat: `/intern/ai-chat*`

### Petugas (`/petugas/*`)
- Scanner: `/petugas/scan`
- Process scan: `/petugas/scan/process`

### Dosen (`/dosen/*`)
- Profile: `/dosen/profile`
- Students: `/dosen/students*`
- Reports: `/dosen/reports`
- Logbook detail/PDF: `/dosen/logbook/*`

### API (`/api/v1/vending/*`)
- Public health: `GET /api/v1/vending/health`
- Protected by `X-API-Key`: intern, wallet, purchase, transactions

## 2.2 Peran pengguna & hak akses
- **guest**: akses landing/protocol/batch/login.
- **intern**: dashboard pribadi, absensi, mission, reward, profile, leave, logbook, AI.
- **petugas**: scanning attendance.
- **dosen**: monitoring mahasiswa per batch dan laporan approved.
- **admin**: akses penuh semua modul operasional dan konfigurasi.

## 2.3 User journey utama

### Login flow
`Landing -> Login -> Submit Credential -> Redirect by Role (admin/dosen/petugas/intern)`

### Intern attendance flow
`Dashboard -> Check-in -> Work-start -> (Break-start -> Break-end)* -> Check-out -> XP/Penalty`

### Mission flow
`Admin Create Mission -> Assign Intern -> Intern Submit -> Admin Approve/Reject -> Reward Distribution`

### Logbook flow
`Intern Create Weekly -> Fill Daily Logs -> Submit -> Admin Review (approved/revision) -> Dosen View/Export`

## 2.4 Aturan bisnis & validasi teramati
- Login: `email` wajib format valid, `password` wajib.
- Leave intern: `start_date >= today`, `end_date >= start_date`, attachment max 2MB (`pdf/jpg/jpeg/png`).
- Mission submission: `submission_text` wajib; `submission_link` optional URL.
- Contribution mission: 0..100.
- AI chat: max 1500 karakter, 20 request/hari/user, cooldown 15 detik.
- Attendance: check-in ditolak saat holiday/weekend; ada late/early penalty; checkout berbasis min work minutes.
- Logbook: start date wajib Senin; daily log tidak boleh tanggal masa depan; submit mingguan di akhir pekan.

---

## 3) Dokumentasi Teknis (Black-box)

## 3.1 Indikasi stack/teknologi
- Backend: Laravel + PHP 8.2
- Frontend build: Vite + TailwindCSS
- Component layer: Livewire 4
- PDF: `barryvdh/laravel-dompdf`
- QR code: `simplesoftwareio/simple-qrcode`
- AI integration: Google Gemini Laravel SDK

## 3.2 Observasi API/network
- API vending:
  - `GET /api/v1/vending/health` (public)
  - protected endpoints wajib header `X-API-Key`
- Pola status code teramati: `200/400/401/403/404/500/503`.
- Web auth pakai session + CSRF token pada form.

## 3.3 Observasi state/session/redirect/caching
- Session driver: database (`SESSION_DRIVER=database`).
- Login: regenerate session setelah sukses.
- Logout: invalidate session + regenerate token.
- Caching digunakan untuk:
  - rate limiter global AI
  - threshold rank
- Asset eksternal via CDN: jsDelivr, Google Fonts, cdnjs.

## 3.4 Error handling
- Ada custom `404` dan `419` page.
- Ditemukan indikasi info leakage pada settings (exception message mentah ditampilkan).

---

## 4) Bug & Issue Register

| ID | Judul | Halaman/Modul | Severity | Langkah Repro | Expected vs Actual | Dampak | Dugaan Akar Masalah | Saran Fix | Bukti |
|---|---|---|---|---|---|---|---|---|---|
| BUG-001 | Secret API key tercatat plaintext di log | Admin Mainframe Settings | Critical | Update `gemini_api_key`/`vending_api_key`, lalu cek log | Secret harus disamarkan, tapi payload penuh tercatat | Kebocoran kredensial API | Logging `$request->all()` | Hapus/redact logging sensitif | `AdminSettingsController.php` |
| BUG-002 | Logout via GET (CSRF logout) | Auth | High | Trigger GET `/logout` saat user aktif | Logout seharusnya POST+CSRF saja, namun GET ikut memproses | User dapat di-logout tanpa niat | Legacy route GET masih aktif | Hapus route GET logout | `routes/web.php` |
| BUG-003 | User nonaktif masih bisa login | Login | High | Set `is_active=false`, coba login | Harus ditolak, namun tetap bisa login bila credential benar | Bypass kontrol akun | Login tidak cek `is_active` | Tambah syarat `is_active=1` di auth attempt | `AuthController.php` |
| BUG-004 | Approve mission berpotensi reward ganda | Admin Mission Review | High | Submit approve berkali-kali ke member yang sama | Harus idempotent, namun berpotensi double awarding | Kerugian finansial + data reward bias | Tidak ada guard status final | Tambah guard status + idempotency key | `AdminMissionController.php` |
| BUG-005 | Debit wallet tidak cek saldo minimum | Admin Finance | High | Debit lebih besar dari saldo wallet | Harus ditolak jika saldo kurang, namun tetap diproses | Saldo negatif | Tidak ada validasi saldo sebelum decrement | Validasi saldo + DB constraint non-negative | `AdminFinanceController.php` |
| BUG-006 | Exception mentah tampil di UI | Admin Settings | Medium | Trigger error update settings | User-facing error harus generik, tapi detail exception tampil | Info leakage | Return `$e->getMessage()` ke UI | Gunakan pesan generik, log detail internal | `AdminSettingsController.php` |
| BUG-007 | Force logout tidak efektif | Admin User | Medium | Admin trigger force logout user target | Harus memutus sesi user target, namun hanya audit placeholder | Kontrol keamanan sesi semu | Belum ada implementasi invalidasi sesi per user | Implement session invalidation by user | `AdminUserController.php` |
| BUG-008 | State absensi longgar/out-of-order | Intern Attendance | Medium | Panggil break/overtime di urutan tidak valid | Harus strict state transition, namun banyak transisi lolos | Inkonsistensi data absensi | Tidak ada finite-state guard yang ketat | Implement state machine formal | `AttendanceController.php` |
| BUG-009 | Potensi N+1 query di homepage | Landing Home | Medium | Data batch/intern besar lalu akses `/` | Query harus efisien, potensi loop query per batch | Degradasi performa | Per batch mencari champion terpisah | Refactor ke agregasi/subquery | `HomeController.php` |
| BUG-010 | Baseline feature test gagal default | QA/CI | Medium | Jalankan `php artisan test` | Baseline test harus hijau, namun gagal `no such table: batches` | CI tidak stabil | Test tidak setup migration/seed yang dibutuhkan | Aktifkan `RefreshDatabase` + seed minimal | `tests/Feature/ExampleTest.php` |

Catatan:
- `[Terbatas]`: validasi network/perf browser live belum dilakukan dari URL produksi.
- Semua temuan dihasilkan dengan pendekatan non-intrusive.

---

## 5) Rekomendasi Perbaikan (Roadmap)

## 5.1 Quick wins (1-3 hari)
- Hapus logging payload sensitif dan terapkan redaction (`BUG-001`) - **S**
- Hapus route `GET /logout` (`BUG-002`) - **S**
- Enforce `is_active` saat login (`BUG-003`) - **S**
- Guard idempotensi approval misi (`BUG-004`) - **M**
- Validasi saldo minimum sebelum debit wallet (`BUG-005`) - **S**

## 5.2 Mid-term (1-2 minggu)
- Implement force logout sungguhan berbasis session table (`BUG-007`) - **M**
- Refactor absensi ke finite-state machine + unit/integration test (`BUG-008`) - **M**
- Perbaiki baseline testing (`RefreshDatabase` + seed minimal) (`BUG-010`) - **M**
- Sanitasi error response agar tidak menampilkan exception mentah (`BUG-006`) - **S**

## 5.3 Long-term (inisiatif besar)
- Secret management hardening: enkripsi API key at-rest, rotasi, audit akses - **L**
- Idempotency strategy untuk transaksi finansial/reward lintas modul - **L**
- Performance tuning berbasis profiling aktual (query hotspot/caching) (`BUG-009`) - **M/L**

---

## Lampiran Ringkas Bukti Teknis
- Route terdeteksi: **153 routes** (`php artisan route:list`)
- Status migrasi: seluruh migration utama tercatat `Ran` (`php artisan migrate:status`)
- Test: 1 pass, 1 fail (`php artisan test`) - fail pada feature test `/` karena tabel `batches` tidak tersedia di sqlite in-memory.
