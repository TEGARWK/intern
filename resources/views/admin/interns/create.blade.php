@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.interns.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">ENLIST_OPERATIVE</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Registering new hunter into the system</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
        <form action="{{ route('admin.interns.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Email for Login -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Email_Account</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                <p class="text-[10px] text-text-dim uppercase mt-1 italic">This email will be used for login access.</p>
                @error('email') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password with Toggle -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Password</label>
                <div class="relative flex items-center">
                    <input type="password" name="password" id="password" required placeholder="Minimum 6 characters..."
                        class="w-full bg-bg-deep border border-white/10 rounded-lg pl-4 pr-12 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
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

            <!-- Batch Selection -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Assigned_Batch</label>
                <select name="batch_id" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    <option value="">-- Select Batch --</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }} ({{ $batch->year }})</option>
                    @endforeach
                </select>
                @error('batch_id') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Full_Name_On_Identity</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Legal name for certificate..."
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                @error('full_name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>



            <!-- Origin University -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">School_/_University_Origin</label>
                <select name="university_id" id="university_select_create" required
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    <option value="">-- Select Institution --</option>
                    @foreach($universities as $univ)
                        <option value="{{ $univ->id }}" {{ old('university_id') == $univ->id ? 'selected' : '' }}>
                            {{ $univ->name }}
                        </option>
                    @endforeach
                </select>
                @error('university_id') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Major & Study Program -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Jurusan_(Major)</label>
                    <input type="text" name="major" value="{{ old('major') }}" placeholder="Contoh: Teknik Informatika"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Program_Studi</label>
                    <input type="text" name="study_program" value="{{ old('study_program') }}" placeholder="Contoh: S1 Teknik Informatika"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                </div>
            </div>

            <!-- Send Email Checkbox -->
            <div class="p-4 bg-white/5 rounded-xl border border-white/10 flex items-center gap-4">
                <input type="checkbox" name="send_email" id="send_email" value="1" checked
                    class="w-5 h-5 bg-bg-deep border-2 border-white/30 rounded text-system-gold focus:ring-system-gold focus:ring-offset-0 cursor-pointer">
                <label for="send_email" class="flex-1 cursor-pointer">
                    <span class="block text-xs font-bold text-white uppercase tracking-widest">Kirim Email Selamat Datang</span>
                    <span class="text-[10px] text-text-dim uppercase">Email berisi kredensial login akan dikirim ke operative</span>
                </label>
            </div>

            <div class="p-4 bg-system-gold/5 rounded-xl border border-system-gold/20">
                <p class="text-[10px] text-system-gold font-bold uppercase mb-2">System_Notice:</p>
                <p class="text-xs text-text-dim leading-relaxed italic">
                    Upon confirmation, the system will automatically generate a unique **Operative_Code** and **Verification_QR** for this account. This code cannot be easily changed once finalized.
                </p>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-system-gold text-sm font-heading font-bold text-bg-deep uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#FFD700] transition-all">
                    FINALIZE_ENLISTMENT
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


</script>
@endpush
