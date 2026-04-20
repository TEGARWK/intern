@component('mail::message')
# Selamat Bergabung, {{ $intern->full_name }}! 🎉

Akun operative Anda telah berhasil didaftarkan di **Dagang Creative Intern Program**.

---

## Informasi Akun Anda

**Kode Operative:** `{{ $intern->intern_code }}`

**Batch:** {{ $intern->batch->name }} ({{ $intern->batch->year }})

---

## Kredensial Login

| | |
|:---|:---|
| **Email** | {{ $user->email }} |
| **Password** | {{ $password }} |

> ⚠️ **Penting:** Segera ganti password Anda setelah login pertama untuk keamanan akun.

---

@component('mail::button', ['url' => $loginUrl, 'color' => 'primary'])
Login Sekarang
@endcomponent

---

## Langkah Selanjutnya

1. Login ke sistem menggunakan kredensial di atas
2. Lengkapi profil Anda (foto, kontak, dll)
3. Mulai ikuti misi dan kumpulkan XP!

---

Jika ada pertanyaan, hubungi admin program.

Salam,<br>
**{{ config('app.name') }}** Team
@endcomponent
