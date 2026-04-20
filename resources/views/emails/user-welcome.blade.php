@component('mail::message')
# Akun Anda Telah Dibuat

Halo **{{ $user->name }}**,

Akun Anda telah berhasil dibuat di sistem **{{ config('app.name') }}**.

---

## Informasi Akun

| | |
|:---|:---|
| **Nama** | {{ $user->name }} |
| **Role** | {{ ucfirst($user->role) }} |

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

Jika ada pertanyaan, hubungi administrator.

Salam,<br>
**{{ config('app.name') }}** Team
@endcomponent
