@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.users.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">INITIALIZE_OPERATIVE</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Deploying new access credentials</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Full_Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                    @error('name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Email_Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                    @error('email') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Password -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Initial_Password</label>
                    <div class="relative flex items-center">
                        <input type="password" name="password" id="password" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg pl-4 pr-12 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 px-4 flex items-center text-white/40 hover:text-white transition-colors">
                            <svg id="eyeOpen" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg id="eyeClosed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Role -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Access_Level</label>
                    <select name="role" id="role_select" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                        <option value="intern" {{ old('role', 'intern') == 'intern' ? 'selected' : '' }}>Intern (Standard)</option>
                        <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen (Supervisor)</option>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas (Officer)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                    </select>
                </div>
            </div>

            <div id="batch_container" class="grid grid-cols-1 gap-6 {{ in_array(old('role', 'intern'), ['intern', 'dosen']) ? '' : 'hidden' }}">
                <!-- Batch -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Batch_Assignment</label>
                    <select name="batch_id" id="batch_select" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                        <option value="">-- Pilih Batch --</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }} ({{ $batch->year }})</option>
                        @endforeach
                    </select>
                    @error('batch_id') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Status Toggle -->
            <div class="p-4 bg-white/5 rounded-xl border border-white/10 flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-white uppercase tracking-widest">Activation_Status</span>
                    <span class="text-[10px] text-text-dim uppercase">Enable or disable this account immediately</span>
                </div>
                <select name="is_active" class="bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none">
                    <option value="1">ENABLED</option>
                    <option value="0">DISABLED</option>
                </select>
            </div>

            <!-- Send Email Checkbox -->
            <div class="p-4 bg-white/5 rounded-xl border border-white/10 flex items-center gap-4">
                <input type="checkbox" name="send_email" id="send_email" value="1" checked
                    class="w-5 h-5 bg-bg-deep border-2 border-white/30 rounded text-system-blue focus:ring-system-blue focus:ring-offset-0 cursor-pointer">
                <label for="send_email" class="flex-1 cursor-pointer">
                    <span class="block text-xs font-bold text-white uppercase tracking-widest">Kirim Email Selamat Datang</span>
                    <span class="text-[10px] text-text-dim uppercase">Email berisi kredensial login akan dikirim ke user</span>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-primary text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#e61e25] transition-all">
                    CONFIRM_DEPLOYMENT
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword() {
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    
    if (password.type === 'password') {
        password.type = 'text';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    } else {
        password.type = 'password';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    }
}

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
