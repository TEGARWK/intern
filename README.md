# Dagang Creative - Intern Solutions

<p align="center">
  <img src="public/images/logo.webp" width="120" alt="Dagang Creative Logo">
</p>

<p align="center">
  <strong>Internal Intern Management System</strong><br>
  <em>Hunter Guild Interface • Solo Leveling Theme</em>
</p>

---

## 📋 Overview

Sistem manajemen magang internal untuk PT Aplikasi Dagang Teknologi. Mengelola data intern (operatives/hunters), absensi, misi, dan gamifikasi.

**Tech Stack:** Laravel 11 • MySQL • TailwindCSS • Vite

---

## 🔐 Security Standards

> **WAJIB DIIKUTI untuk semua pengembangan**

### Environment Configuration
```env
# PRODUCTION SETTINGS (WAJIB)
APP_ENV=production
APP_DEBUG=false
SESSION_ENCRYPT=true
```

### Checklist Keamanan
- [ ] **JANGAN** commit file `.env` ke git
- [ ] **JANGAN** set `APP_DEBUG=true` di production
- [ ] **SELALU** gunakan Eloquent ORM, hindari raw SQL
- [ ] **SELALU** validasi input dengan `$request->validate()`
- [ ] **SELALU** gunakan CSRF token pada form (`@csrf`)
- [ ] **SELALU** gunakan middleware `auth` dan `role` untuk route terproteksi

### Anti Search Engine Indexing
Sistem ini adalah **internal tool** dan tidak boleh di-index mesin pencari:
- `robots.txt` memblokir semua crawler
- Meta tag `noindex, nofollow` di layout
- Jangan hapus atau ubah konfigurasi ini

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/     # 21 controllers
│   └── Middleware/      # RoleMiddleware
├── Models/              # 21 Eloquent models
├── Mail/                # Email templates
└── Traits/              # RecordsActivity

resources/views/
├── admin/               # Admin dashboard views
├── intern/              # Intern dashboard views
├── layouts/             # app.blade.php (main layout)
└── components/          # Reusable Blade components
```

---

## 🎭 User Roles

| Role | Prefix | Access |
|------|--------|--------|
| `admin` | `/admin/*` | Full system access |
| `petugas` | `/petugas/*` | Scanner only |
| `intern` | `/intern/*` | Personal dashboard |

---

## 🗄️ Database Conventions

### Naming
- Tables: `snake_case` plural (`interns`, `attendance_logs`)
- Columns: `snake_case` (`full_name`, `created_at`)
- Foreign keys: `{table}_id` (`user_id`, `batch_id`)

### Required Practices
```php
// ✅ GOOD: Use Eloquent with eager loading
$interns = Intern::with(['user', 'batch'])
    ->withSum('pointsLogs as total_points', 'points')
    ->paginate(20);

// ❌ BAD: N+1 query problem
$interns = Intern::all();
foreach ($interns as $intern) {
    echo $intern->user->name; // Query di setiap loop
}
```

### Indexing
Tambahkan index untuk kolom yang sering di-filter:
```php
$table->index('status');
$table->index(['intern_id', 'created_at']);
```

---

## 🔄 Development Workflow

### Setup
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
```

### Deployment
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Run migrations
php artisan migrate --force

# Build assets
npm run build
```

---

## 📝 Code Standards

### Controllers
```php
// ✅ Selalu validasi input
$request->validate([
    'email' => 'required|email|unique:users,email',
    'password' => 'required|string|min:6',
]);

// ✅ Gunakan audit logging untuk aksi penting
$this->audit('INTERN_CREATED', $intern, ['code' => $intern->intern_code]);
```

### Models
```php
// ✅ Definisikan fillable
protected $fillable = ['name', 'email', 'status'];

// ✅ Gunakan casts
protected $casts = [
    'joined_at' => 'date',
    'is_active' => 'boolean',
];

// ✅ Definisikan relationships
public function user() {
    return $this->belongsTo(User::class);
}
```

### Views
```blade
{{-- ✅ Escape output (default) --}}
{{ $user->name }}

{{-- ⚠️ Raw HTML (hanya jika diperlukan) --}}
{!! $trustedHtml !!}

{{-- ✅ Gunakan komponen --}}
<x-button type="submit">Save</x-button>
```

---

## 🚀 Module Overview

| Module | Route Prefix | Description |
|--------|--------------|-------------|
| Dashboard | `/admin/dashboard` | System overview |
| Hunters (Interns) | `/admin/interns` | Intern CRUD |
| Sectors (Batches) | `/admin/batches` | Batch management |
| Attendance | `/admin/attendance` | Attendance approval |
| Quests (Missions) | `/admin/missions` | Mission management |
| Honors (Gamification) | `/admin/gamification` | XP & Leaderboard |
| Ledger (Finance) | `/admin/finance` | Wallet & Transactions |
| Veterans (Alumni) | `/admin/alumni` | Alumni & Certificates |
| Nexus (Gallery) | `/admin/gallery` | Media management |
| Firewall (Security) | `/admin/security` | Session management |
| System Logs (Audit) | `/admin/audit` | Audit trail |
| Mainframe (Settings) | `/admin/settings` | System configuration |

---

## 📧 Contact

**PT Aplikasi Dagang Teknologi**  
Email: admin@aplikasidagang.co.id

---

<p align="center">
  <sub>🔒 Internal System - Do Not Share</sub>
</p>
