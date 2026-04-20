# Executive Report - Management Ready

Tanggal: **04 Maret 2026**  
Objek: **Dagang Creative - Intern Solutions**  
Metode: **Non-intrusive assessment (black-box + limited runtime verification)**

## Ringkasan Eksekutif

Sistem sudah memiliki fondasi yang baik pada pemisahan role (admin, intern, petugas, dosen) dan modul bisnis inti (attendance, mission, finance, logbook, AI). Risiko utama saat ini berada pada area **security hygiene** (secret handling, logout flow), **integritas transaksi** (idempotensi reward, saldo wallet), dan **reliabilitas operasional** (state absensi, baseline testing).

### Top Priority Risks
- **Critical**: API key tersimpan di log plaintext saat update settings.
- **High**: Logout masih menerima metode GET (indikasi CSRF logout).
- **High**: Akun nonaktif masih dapat login.
- **High**: Approval mission berpotensi reward ganda (non-idempotent).
- **High**: Debit wallet tanpa floor check berpotensi saldo negatif.

### Business Impact Snapshot
- **Keamanan**: Potensi kebocoran kredensial layanan pihak ketiga.
- **Keuangan/insentif**: Potensi anomali payout/reward.
- **Trust internal**: Ketidakakuratan attendance/reward menurunkan kepercayaan data.
- **Delivery**: Baseline test tidak stabil menghambat release confidence.

---

## Skor Risiko & Prioritas

| Area | Risiko Saat Ini | Dampak Bisnis | Prioritas |
|---|---|---|---|
| Secret & Credential Handling | Tinggi | Keamanan operasional | P0 |
| Auth & Session Controls | Tinggi | Kepatuhan akses | P0 |
| Reward/Wallet Integrity | Tinggi | Akurasi finansial | P1 |
| Attendance State Consistency | Menengah | Integritas data | P1/P2 |
| Test & Release Reliability | Menengah | Kecepatan delivery | P2 |

---

## 30-60-90 Day Plan

## 0-30 hari (Stabilisasi cepat)
- Matikan logging payload sensitif + redaction secret.
- Nonaktifkan route `GET /logout`, pakai `POST + CSRF` saja.
- Enforce `is_active` di proses login.
- Tambah guard idempotensi pada approval mission.
- Tambah validasi saldo minimum sebelum debit wallet.

**Outcome target:** menurunkan eksposur risiko kritis/tinggi paling besar dengan perubahan kecil.

## 31-60 hari (Penguatan kontrol)
- Implement force logout real (invalidasi sesi per user).
- Refactor attendance menjadi finite-state machine dengan validasi transisi.
- Standarisasi error handling agar tidak menampilkan exception mentah ke user.

**Outcome target:** integritas state dan kontrol keamanan lebih deterministik.

## 61-90 hari (Scale & assurance)
- Hardening secret management (enkripsi at-rest, rotasi, audit akses).
- Terapkan idempotency strategy untuk transaksi kritikal lintas modul.
- Benahi baseline testing (migration/seed test) agar CI stabil.
- Mulai performance profiling terukur pada endpoint dengan potensi N+1.

**Outcome target:** readiness untuk skala data dan release cadence lebih aman.

---

## KPI yang Disarankan

- **Security KPI**
  - 0 secret plaintext di log.
  - 100% endpoint auth-sensitive tanpa method berisiko (contoh: GET logout).

- **Data Integrity KPI**
  - 0 kasus reward ganda dari endpoint approval.
  - 0 transaksi wallet dengan saldo akhir negatif.

- **Reliability KPI**
  - Baseline CI pass rate >= 95%.
  - Penurunan incident attendance-state mismatch.

- **Operational KPI**
  - Mean time to detect (MTTD) issue transaksi menurun.
  - Mean time to recover (MTTR) issue produksi menurun.

---

## Lampiran Temuan Inti (Singkat)

| ID | Temuan | Severity | Status Rekomendasi |
|---|---|---|---|
| BUG-001 | Secret key tercatat plaintext di log settings | Critical | Immediate fix |
| BUG-002 | GET logout masih aktif | High | Immediate fix |
| BUG-003 | User nonaktif tetap bisa login | High | Immediate fix |
| BUG-004 | Approval mission non-idempotent | High | Immediate fix |
| BUG-005 | Debit wallet bisa hasilkan saldo negatif | High | Immediate fix |
| BUG-006 | Exception mentah tampil ke UI | Medium | Short term |
| BUG-007 | Force logout masih placeholder | Medium | Short term |
| BUG-008 | State absensi longgar | Medium | Short term |
| BUG-009 | Potensi N+1 homepage | Medium | Mid term |
| BUG-010 | Baseline feature test gagal default | Medium | Short term |

---

## Keputusan Manajerial yang Direkomendasikan

1. Setujui paket **P0-P1 hardening** sebagai sprint prioritas berikutnya.
2. Tetapkan **owner tunggal** untuk integritas transaksi (mission + wallet).
3. Terapkan **quality gate**: tidak release jika kontrol P0 belum terpenuhi.
4. Jadwalkan review keamanan ringan bulanan untuk endpoint sensitif.
