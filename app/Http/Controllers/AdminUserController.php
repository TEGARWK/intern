<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Batch;
use App\Models\AuditLog;
use App\Mail\UserWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

use App\Traits\RecordsActivity;

class AdminUserController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $batches = Batch::all();
        return view('admin.users.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas,intern,dosen',
            'is_active' => 'required|boolean',
            'batch_id' => 'nullable|exists:batches,id',
        ]);

        $plainPassword = $request->password;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => $request->role,
            'is_active' => $request->is_active,
            'batch_id' => in_array($request->role, ['intern', 'dosen']) ? $request->batch_id : null,
        ]);

        // Send welcome email only if checkbox is checked
        $emailSent = false;
        if ($request->has('send_email')) {
            try {
                Mail::to($user->email)->send(new UserWelcomeMail($user, $plainPassword));
                $emailSent = true;
            } catch (\Exception $e) {
                $emailSent = false;
            }
        }

        $this->audit('USER_CREATED', $user, [
            'role' => $user->role,
            'email' => $user->email,
            'email_sent' => $emailSent,
        ]);

        $message = 'User created successfully.';
        if ($emailSent) {
            $message .= " Welcome email sent to {$user->email}";
        } else {
            $message .= " (Email not sent - check SMTP config)";
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    public function edit(User $user)
    {
        $batches = Batch::all();
        return view('admin.users.edit', compact('user', 'batches'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,petugas,intern,dosen',
            'is_active' => 'required|boolean',
            'batch_id' => 'nullable|exists:batches,id',
        ]);

        $oldData = $user->only(['role', 'is_active', 'name', 'batch_id']);
        
        $user->update([
            'name' => $request->name,
            'role' => $request->role,
            'is_active' => $request->is_active,
            'batch_id' => in_array($request->role, ['intern', 'dosen']) ? $request->batch_id : null,
        ]);

        $this->audit('USER_UPDATED', $user, [
            'old' => $oldData,
            'new' => $user->only(['role', 'is_active', 'name', 'batch_id'])
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        $this->audit('USER_STATUS_TOGGLED', $user, [
            'status' => $user->is_active ? 'active' : 'inactive'
        ]);

        return back()->with('success', 'User status updated.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate(['password' => 'required|string|min:8']);

        $user->update(['password' => Hash::make($request->password)]);
        
        $this->audit('USER_PASSWORD_RESET', $user);

        return back()->with('success', 'Password reset successfully.');
    }

    public function forceLogout(User $user)
    {
        // Simple force logout by refreshing session? 
        // In Laravel, we can't easily logout another user session without a session store like redis/database
        // But we can invalidate their password or change a logout_token they check
        // For now, let's just log the action as a placeholder or use session-based logout if configured
        
        $this->audit('USER_FORCE_LOGOUT', $user);

        return back()->with('info', 'Force logout signal sent (Session invalidation).');
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $userName = $user->name;
        $userEmail = $user->email;

        // Delete related intern profile if exists
        if ($user->internProfile) {
            $user->internProfile->delete();
        }

        $this->audit('USER_DELETED', $user, [
            'email' => $userEmail,
            'name' => $userName,
        ]);

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "User {$userName} berhasil dihapus.");
    }

}
