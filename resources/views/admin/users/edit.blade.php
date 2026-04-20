@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.users.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">MODIFY_OPERATIVE</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Editing access credentials for {{ $user->name }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Main Info Form -->
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
            <h3 class="text-sm font-heading font-bold text-white uppercase tracking-widest mb-6 border-b border-white/5 pb-2">Account_Profile</h3>
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Full_Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Email_Address (Read-Only)</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-sm text-white/50 cursor-not-allowed">
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Access_Level</label>
                    <select name="role" id="role_select" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                        <option value="intern" {{ old('role', $user->role) == 'intern' ? 'selected' : '' }}>Intern (Standard)</option>
                        <option value="dosen" {{ old('role', $user->role) == 'dosen' ? 'selected' : '' }}>Dosen (Supervisor)</option>
                        <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas (Officer)</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                    </select>
                </div>

                <div id="batch_container" class="space-y-2 {{ in_array(old('role', $user->role), ['intern', 'dosen']) ? '' : 'hidden' }}">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Batch_Assignment</label>
                    <select name="batch_id" id="batch_select" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                        <option value="">-- Tidak Ada Batch --</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ old('batch_id', $user->batch_id) == $batch->id ? 'selected' : '' }}>{{ $batch->name }} ({{ $batch->year }})</option>
                        @endforeach
                    </select>
                    @error('batch_id') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Status</label>
                    <select name="is_active" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        <option value="1" {{ $user->is_active ? 'selected' : '' }}>ENABLED</option>
                        <option value="0" {{ !$user->is_active ? 'selected' : '' }}>DISABLED</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-4 bg-primary text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#e61e25] transition-all">
                    SAVE_CHANGES
                </button>
            </form>
        </div>

        <!-- Security & Security Form -->
        <div class="space-y-6">
            <!-- Password Reset -->
            <div class="glass-panel p-8 rounded-2xl relative overflow-hidden border-t-4 border-t-system-gold">
                <h3 class="text-sm font-heading font-bold text-white uppercase tracking-widest mb-6 border-b border-white/5 pb-2 text-system-gold">Credentials_Override</h3>
                <form action="{{ route('admin.users.reset_password', $user->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">New_Secure_Password</label>
                        <input type="password" name="password" required placeholder="Minimum 8 characters..."
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                    <button type="submit" class="w-full py-3 bg-white/5 border border-system-gold/30 text-xs font-heading font-bold text-system-gold uppercase tracking-widest rounded-xl hover:bg-system-gold hover:text-bg-deep transition-all">
                        RESET_PASSWORD_NOW
                    </button>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden border border-system-danger/20 bg-system-danger/5">
                <h3 class="text-xs font-heading font-bold text-system-danger uppercase tracking-widest mb-4">Security_Protocols</h3>
                <div class="space-y-3">
                    <form action="{{ route('admin.users.logout', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-system-danger text-white text-[10px] font-bold uppercase tracking-widest rounded-lg hover:shadow-[0_0_15px_#FF3333] transition-all">
                            FORCE_ACCOUNT_LOGOUT
                        </button>
                        <p class="text-[9px] text-system-danger/60 mt-2 uppercase text-center italic">Forces immediate session termination</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role_select');
    const batchContainer = document.getElementById('batch_container');

    if (roleSelect && batchContainer) {
        roleSelect.addEventListener('change', function() {
            if (this.value === 'intern' || this.value === 'dosen') {
                batchContainer.classList.remove('hidden');
            } else {
                batchContainer.classList.add('hidden');
            }
        });
    }
});
</script>
@endpush
