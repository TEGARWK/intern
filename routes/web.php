<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\Logbook\InternLogbookController;
use App\Http\Controllers\Logbook\AdminLogbookController;
use App\Http\Controllers\Dosen\DosenStudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/protocol', [HomeController::class, 'protocol'])->name('protocol');
Route::get('/batch/{batch}', [HomeController::class, 'showBatch'])->name('batch.show');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

Route::middleware('auth')->post('/notifications/read-all', function() {
    Auth::user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.readAll');

Route::middleware('auth')->post('/notifications/{id}/read', function($id) {
    Auth::user()->unreadNotifications->where('id', $id)->markAsRead();
    return response()->json(['success' => true]);
})->name('notifications.read');

// Role-Gated Sectors
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Redirect old settings route to unified mainframe page
    Route::get('/settings', function() {
        return redirect()->route('admin.settings.mainframe');
    })->name('admin.settings');
    
    // Keep holiday routes for backward compatibility (handled in mainframe now)
    Route::post('/settings/holidays', [App\Http\Controllers\AdminRuleController::class, 'storeHoliday'])->name('admin.settings.holidays');
    Route::delete('/settings/holidays/{holiday}', [App\Http\Controllers\AdminRuleController::class, 'destroyHoliday'])->name('admin.settings.holidays.destroy');

    // Mission Review
    Route::get('/missions/review/{missionMember}', [App\Http\Controllers\AdminMissionController::class, 'review'])->name('admin.missions.review');
    Route::post('/missions/review/{missionMember}/{action}', [App\Http\Controllers\AdminMissionController::class, 'process'])->name('admin.missions.process');

    // Intern Management (Module 3)
    Route::get('/interns', [App\Http\Controllers\AdminInternController::class, 'index'])->name('admin.interns.index');
    Route::get('/interns/create', [App\Http\Controllers\AdminInternController::class, 'create'])->name('admin.interns.create');
    Route::post('/interns', [App\Http\Controllers\AdminInternController::class, 'store'])->name('admin.interns.store');
    Route::get('/interns/{intern}', [App\Http\Controllers\AdminInternController::class, 'show'])->name('admin.interns.show');
    Route::get('/interns/{intern}/edit', [App\Http\Controllers\AdminInternController::class, 'edit'])->name('admin.interns.edit');
    Route::put('/interns/{intern}', [App\Http\Controllers\AdminInternController::class, 'update'])->name('admin.interns.update');
    Route::post('/interns/{intern}/migrate', [App\Http\Controllers\AdminInternController::class, 'migrateToAlumni'])->name('admin.interns.migrate');
    Route::post('/interns/{intern}/reset-qr', [App\Http\Controllers\AdminInternController::class, 'resetQr'])->name('admin.interns.reset_qr');
    Route::get('/interns/{intern}/id-card', [App\Http\Controllers\AdminInternController::class, 'downloadIdCard'])->name('admin.interns.id_card');
    Route::delete('/interns/{intern}', [App\Http\Controllers\AdminInternController::class, 'destroy'])->name('admin.interns.destroy');

    // University Management
    Route::get('/universities', [App\Http\Controllers\AdminUniversityController::class, 'index'])->name('admin.universities.index');
    Route::get('/universities/create', [App\Http\Controllers\AdminUniversityController::class, 'create'])->name('admin.universities.create');
    Route::post('/universities', [App\Http\Controllers\AdminUniversityController::class, 'store'])->name('admin.universities.store');
    Route::get('/universities/{university}/edit', [App\Http\Controllers\AdminUniversityController::class, 'edit'])->name('admin.universities.edit');
    Route::put('/universities/{university}', [App\Http\Controllers\AdminUniversityController::class, 'update'])->name('admin.universities.update');
    Route::delete('/universities/{university}', [App\Http\Controllers\AdminUniversityController::class, 'destroy'])->name('admin.universities.destroy');

    // Batch Management (Module 4)
    Route::resource('batches', App\Http\Controllers\AdminBatchController::class)->names([
        'index' => 'admin.batches.index',
        'create' => 'admin.batches.create',
        'store' => 'admin.batches.store',
        'edit' => 'admin.batches.edit',
        'update' => 'admin.batches.update',
        'destroy' => 'admin.batches.destroy',
    ])->except(['show']);
    Route::post('/batches/{batch}/toggle', [App\Http\Controllers\AdminBatchController::class, 'toggleStatus'])->name('admin.batches.toggle');

    // Attendance Management (Module 5)
    Route::get('/attendance', [App\Http\Controllers\AdminAttendanceController::class, 'index'])->name('admin.attendance.index');
    Route::post('/attendance/permission', [App\Http\Controllers\AdminAttendanceController::class, 'logPermission'])->name('admin.attendance.permission');
    Route::post('/attendance/{log}/approve', [App\Http\Controllers\AdminAttendanceController::class, 'approve'])->name('admin.attendance.approve');
    Route::post('/attendance/{log}/reject', [App\Http\Controllers\AdminAttendanceController::class, 'reject'])->name('admin.attendance.reject');

    // User Management (Module 2)
    Route::get('/users', [App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [App\Http\Controllers\AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [App\Http\Controllers\AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\AdminUserController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{user}/toggle', [App\Http\Controllers\AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');
    Route::post('/users/{user}/reset-password', [App\Http\Controllers\AdminUserController::class, 'resetPassword'])->name('admin.users.reset_password');
    Route::post('/users/{user}/logout', [App\Http\Controllers\AdminUserController::class, 'forceLogout'])->name('admin.users.logout');
    Route::delete('/users/{user}', [App\Http\Controllers\AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Mission Management (Module 7)
    Route::resource('missions', App\Http\Controllers\AdminMissionController::class)->names([
        'index' => 'admin.missions.index',
        'create' => 'admin.missions.create',
        'store' => 'admin.missions.store',
        'edit' => 'admin.missions.edit',
        'update' => 'admin.missions.update',
        'show' => 'admin.missions.show',
        'destroy' => 'admin.missions.destroy',
    ]);
    Route::post('missions/{mission}/distribute', [App\Http\Controllers\AdminMissionController::class, 'distributeRewards'])->name('admin.missions.distribute');
    Route::post('missions/{mission}/assign', [App\Http\Controllers\AdminMissionController::class, 'assign'])->name('admin.missions.assign');

    // Finance & Gamification (Module 8)
    Route::get('/finance/ledger', [App\Http\Controllers\AdminFinanceController::class, 'ledger'])->name('admin.finance.ledger');
    Route::get('/finance/savings', [App\Http\Controllers\AdminFinanceController::class, 'savings'])->name('admin.finance.savings');
    Route::post('/finance/adjust', [App\Http\Controllers\AdminFinanceController::class, 'adjust'])->name('admin.finance.adjust');

    // Achievement & Rank (Module 9)
    Route::get('/gamification/leaderboard', [App\Http\Controllers\AdminGamificationController::class, 'index'])->name('admin.gamification.index');
    Route::post('/gamification/adjust', [App\Http\Controllers\AdminGamificationController::class, 'adjustXp'])->name('admin.gamification.adjust');
    Route::post('/gamification/interns/{intern}/toggle-special-rank', [App\Http\Controllers\AdminGamificationController::class, 'toggleSpecialRank'])->name('admin.gamification.toggle_special');
    
    // Rank Rewards (Extension of Module 9)
    Route::get('/rank-rewards', [App\Http\Controllers\AdminRankRewardController::class, 'index'])->name('admin.rank_rewards.index');
    Route::post('/rank-rewards', [App\Http\Controllers\AdminRankRewardController::class, 'store'])->name('admin.rank_rewards.store');
    Route::delete('/rank-rewards/{rankReward}', [App\Http\Controllers\AdminRankRewardController::class, 'destroy'])->name('admin.rank_rewards.destroy');
    Route::get('/rank-rewards/claims', [App\Http\Controllers\AdminRankRewardController::class, 'claims'])->name('admin.rank_rewards.claims');
    Route::post('/rank-rewards/claims/{claim}/process', [App\Http\Controllers\AdminRankRewardController::class, 'processClaim'])->name('admin.rank_rewards.claims.process');

    // Leave Management (Module 15)
    Route::get('/leave', [App\Http\Controllers\AdminLeaveController::class, 'index'])->name('admin.leave.index');
    Route::post('/leave', [App\Http\Controllers\AdminLeaveController::class, 'store'])->name('admin.leave.store');
    Route::post('/leave/{leaveRequest}/approve', [App\Http\Controllers\AdminLeaveController::class, 'approve'])->name('admin.leave.approve');
    Route::post('/leave/{leaveRequest}/reject', [App\Http\Controllers\AdminLeaveController::class, 'reject'])->name('admin.leave.reject');

    // Misi & Laporan Magang (Logbook Review)
    Route::get('/logbooks', [AdminLogbookController::class, 'index'])->name('admin.logbook.index');
    // Detail & Validasi Logbook
    Route::get('/logbooks/{weeklyReport}', [AdminLogbookController::class, 'show'])->name('admin.logbook.show');
    Route::post('/logbooks/{weeklyReport}/review', [AdminLogbookController::class, 'review'])->name('admin.logbook.review');
    Route::get('/logbooks/{weeklyReport}/pdf', [AdminLogbookController::class, 'exportPdf'])->name('admin.logbook.pdf');

    // Alumni & Certificate (Module 10)
    Route::get('/alumni', [App\Http\Controllers\AdminAlumniController::class, 'index'])->name('admin.alumni.index');
    Route::get('/alumni/{intern}/certificate', [App\Http\Controllers\AdminAlumniController::class, 'certificate'])->name('admin.alumni.certificate');

    // Media & Nexus (Module 11)
    Route::get('/gallery', [App\Http\Controllers\AdminGalleryController::class, 'index'])->name('admin.gallery.index');
    Route::post('/gallery', [App\Http\Controllers\AdminGalleryController::class, 'store'])->name('admin.gallery.store');
    Route::delete('/gallery/{gallery}', [App\Http\Controllers\AdminGalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    // Security & Firewall (Module 12)
    Route::get('/security', [App\Http\Controllers\AdminSecurityController::class, 'index'])->name('admin.security.index');
    Route::post('/security/purge', [App\Http\Controllers\AdminSecurityController::class, 'purgeSessions'])->name('admin.security.purge');

    // Audit & Records (Module 13)
    Route::get('/audit', [App\Http\Controllers\AdminAuditController::class, 'index'])->name('admin.audit.index');

    // Mainframe & System Overrides (Module 14)
    Route::get('/settings/mainframe', [App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin.settings.mainframe');
    Route::post('/settings/mainframe', [App\Http\Controllers\AdminSettingsController::class, 'update'])->name('admin.settings.mainframe.update');
});

Route::middleware(['auth', 'role:petugas,admin'])->prefix('petugas')->group(function () {
    Route::get('/scan', function () {
        return view('petugas.scan');
    })->name('petugas.scan');
    
    Route::post('/scan/process', [App\Http\Controllers\PetugasScanController::class, 'processScan'])->name('petugas.scan.process');
});

Route::middleware(['auth', 'role:intern'])->prefix('intern')->group(function () {
    Route::get('/dashboard', [InternController::class, 'dashboard'])->name('intern.dashboard');
    Route::get('/missions', [InternController::class, 'missions'])->name('intern.missions');
    Route::get('/history', [InternController::class, 'history'])->name('intern.history');

    // Attendance Controls
    Route::post('/attendance/check-in', [App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('intern.attendance.checkin');
    Route::post('/attendance/work-start', [App\Http\Controllers\AttendanceController::class, 'startWork'])->name('intern.attendance.work_start');
    Route::post('/attendance/work-stop', [App\Http\Controllers\AttendanceController::class, 'stopWork'])->name('intern.attendance.work_stop');
    Route::post('/attendance/break-start', [App\Http\Controllers\AttendanceController::class, 'startBreak'])->name('intern.attendance.break_start');
    Route::post('/attendance/break-end', [App\Http\Controllers\AttendanceController::class, 'endBreak'])->name('intern.attendance.break_end');
    Route::post('/attendance/overtime-start', [App\Http\Controllers\AttendanceController::class, 'startOvertime'])->name('intern.attendance.overtime_start');
    Route::post('/attendance/overtime-auto-stop', [App\Http\Controllers\AttendanceController::class, 'autoStopWork'])->name('intern.attendance.auto_stop');
    Route::post('/attendance/check-out', [App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('intern.attendance.checkout');

    // Leave Management (Izin/Cuti)
    Route::get('/leave', [App\Http\Controllers\LeaveController::class, 'index'])->name('intern.leave.index');
    Route::get('/leave/create', [App\Http\Controllers\LeaveController::class, 'create'])->name('intern.leave.create');
    Route::post('/leave', [App\Http\Controllers\LeaveController::class, 'store'])->name('intern.leave.store');
    Route::delete('/leave/{leaveRequest}', [App\Http\Controllers\LeaveController::class, 'destroy'])->name('intern.leave.destroy');

    // Logbook (Laporan Mingguan & Harian)
    Route::get('/logbook', [InternLogbookController::class, 'index'])->name('intern.logbook.index');
    Route::post('/logbook', [InternLogbookController::class, 'storeWeeklyReport'])->name('intern.logbook.weekly.store');
    Route::post('/logbook/daily', [InternLogbookController::class, 'saveDailyLog'])->name('intern.logbook.daily.save');
    Route::delete('/logbook/daily/{dailyLog}', [InternLogbookController::class, 'deleteDailyLog'])->name('intern.logbook.daily.delete');
    Route::get('/logbook/{weeklyReport}', [InternLogbookController::class, 'show'])->name('intern.logbook.show');
    Route::post('/logbook/{weeklyReport}/submit', [InternLogbookController::class, 'submitWeeklyReport'])->name('intern.logbook.weekly.submit');
    Route::get('/logbook/{weeklyReport}/pdf', [InternLogbookController::class, 'exportPdf'])->name('intern.logbook.weekly.pdf');

    // Profile Management
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('intern.profile');
    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('intern.profile.update');
    Route::post('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('intern.profile.password');
    
    // Regional AJAX
    Route::get('/regions/regencies/{province_id}', [App\Http\Controllers\ProfileController::class, 'getRegencies'])->name('intern.regions.regencies');
    Route::get('/regions/districts/{regency_id}', [App\Http\Controllers\ProfileController::class, 'getDistricts'])->name('intern.regions.districts');
    Route::get('/regions/villages/{district_id}', [App\Http\Controllers\ProfileController::class, 'getVillages'])->name('intern.regions.villages');

    // Rewards
    Route::get('/rewards', [App\Http\Controllers\InternController::class, 'rewards'])->name('intern.rewards');
    Route::post('/rewards/{claim}/claim', [App\Http\Controllers\InternController::class, 'submitClaim'])->name('intern.rewards.claim');

    // Missions
    Route::post('/missions/{mission}/accept', [App\Http\Controllers\MissionController::class, 'accept'])->name('intern.missions.accept');
    Route::post('/mission-members/{missionMember}/submit', [App\Http\Controllers\MissionController::class, 'submit'])->name('intern.mission_members.submit');
    Route::post('/mission-members/{missionMember}/daily-report', [App\Http\Controllers\MissionController::class, 'submitDailyReport'])->name('intern.mission_members.daily_report');
    Route::post('/mission-members/{missionMember}/contribution', [App\Http\Controllers\MissionController::class, 'updateContribution'])->name('intern.mission_members.contribution');

    // AI Chat - System AI
    Route::get('/ai-chat', [AiChatController::class, 'index'])->name('intern.ai_chat');
    Route::post('/ai-chat/send', [AiChatController::class, 'send'])->name('intern.ai_chat.send');
    Route::post('/ai-chat/new', [AiChatController::class, 'newChat'])->name('intern.ai_chat.new');
    Route::get('/ai-chat/{conversation}/messages', [AiChatController::class, 'getMessages'])->name('intern.ai_chat.messages');
    Route::delete('/ai-chat/{conversation}', [AiChatController::class, 'deleteConversation'])->name('intern.ai_chat.destroy');
});

// ----------------------------------------------------
// Dosen Pembimbing (Supervisor) Role-Gated Sectors
// ----------------------------------------------------
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->group(function () {
    // Profil Dosen
    Route::get('/profile', [\App\Http\Controllers\Dosen\DosenProfileController::class, 'edit'])->name('dosen.profile.edit');
    Route::post('/profile', [\App\Http\Controllers\Dosen\DosenProfileController::class, 'update'])->name('dosen.profile.update');

    // Dashboard Dosen & Daftar Mahasiswa
    Route::get('/students', [DosenStudentController::class, 'myStudents'])->name('dosen.students.index');
    
    // Laporan Logbook Approved
    Route::get('/reports', [DosenStudentController::class, 'studentReports'])->name('dosen.reports.index');
    
    // Detail / Recap Mahasiswa
    Route::get('/students/{intern_id}', [DosenStudentController::class, 'showStudentDetail'])->name('dosen.students.show');

    // Inspect Logbook Mahasiswa (Detail Mingguan)
    Route::get('/logbook/{weeklyReport}', [DosenStudentController::class, 'showLogbookDetail'])->name('dosen.logbook.show');
    Route::get('/logbook/{weeklyReport}/pdf', [DosenStudentController::class, 'exportPdf'])->name('dosen.logbook.pdf');
});

// Explicit Fallback for 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
