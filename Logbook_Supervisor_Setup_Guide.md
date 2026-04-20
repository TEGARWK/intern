# Panduan Integrasi Rute & Middleware Role 'Dosen'

Kode untuk Controller, Model, dan Migration telah sukses di-generate ke dalam direktori proyek Anda. Berikut adalah langkah terakhir untuk meregistrasikan rute dan _middleware_ ke dalam `routes/web.php` dan sistem Anda.

## 1. Middleware / Access Control

Aplikasi ini sudah menggunakan middleware `role:nama_role` di `routes/web.php` (misal `role:admin`). Penambahan ENUM `dosen` pada Migration `User` memungkinkan Anda menggunakan middleware yang sama.

Jika _middleware_ `role` Anda dibangun sendiri, pastikan ia membaca `auth()->user()->role === $role`. Anda sudah memiliki `isDosen()` dalam `User.php`.

## 2. Daftarkan Rute di `routes/web.php`

Tambahkan _routing_ berikut di dalam file `routes/web.php` Anda (sesuaikan dengan posisi middleware grupnya):

```php
use App\Http\Controllers\Logbook\InternLogbookController;
use App\Http\Controllers\Logbook\AdminLogbookController;
use App\Http\Controllers\Dosen\DosenStudentController;

// ----------------------------------------------------
// A. Rute untuk Intern (Peserta Magang)
// ----------------------------------------------------
Route::middleware(['auth', 'role:intern'])->prefix('intern')->group(function () {
    // ... Rute intern lainnya

    // Logbook
    Route::get('/logbook', [InternLogbookController::class, 'index'])->name('intern.logbook.index');
    Route::post('/logbook/daily', [InternLogbookController::class, 'saveDailyLog'])->name('intern.logbook.daily.save');
    Route::post('/logbook/weekly/{weeklyReport}/submit', [InternLogbookController::class, 'submitWeeklyReport'])->name('intern.logbook.weekly.submit');
});

// ----------------------------------------------------
// B. Rute untuk Admin
// ----------------------------------------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // ... Rute admin lainnya

    // Review Logbook
    Route::get('/logbooks', [AdminLogbookController::class, 'index'])->name('admin.logbook.index');
    Route::get('/logbooks/{weeklyReport}', [AdminLogbookController::class, 'show'])->name('admin.logbook.show');
    Route::post('/logbooks/{weeklyReport}/review', [AdminLogbookController::class, 'review'])->name('admin.logbook.review');
});

// ----------------------------------------------------
// C. Rute untuk Dosen Pembimbing
// ----------------------------------------------------
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->group(function () {
    // Dashboard Dosen & Daftar Mahasiswa
    Route::get('/students', [DosenStudentController::class, 'myStudents'])->name('dosen.students.index');

    // Laporan Logbook Approved
    Route::get('/reports', [DosenStudentController::class, 'studentReports'])->name('dosen.reports.index');

    // Detail / Recap Mahasiswa
    Route::get('/students/{intern_id}', [DosenStudentController::class, 'showStudentDetail'])->name('dosen.students.show');
});
```

## 3. Langkah Terakhir (Ekseskusi)

Setelah ini, Anda hanya perlu menjalankan:

```bash
php artisan migrate
```

Jika Anda menggunakan _View_ (Livewire/Blade), Anda dapat me-return `view('dosen.reports')` dari dalam Controller yang baru dibuat, menggantikan respons `response()->json()` yang saat ini menjadi _placeholder_ arsitektur (disiapkan agar rapi dan kompatibel jika nanti diubah ke API/Livewire components/Blade murni).

Selamat mengembangkan sistem e-Logbook!
