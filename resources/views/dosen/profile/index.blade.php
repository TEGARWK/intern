@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-system-boot">
    <!-- Header Protocol -->
    <div class="flex justify-between items-center border-b border-white/10 pb-4 relative">
        <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none mix-blend-screen -z-10"></div>
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                DOSEN_PROFILE_NEXUS
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1 text-glow-dim">OVERVIEW & CONFIGURATION</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-mono">{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-panel p-6 rounded-xl relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-animate opacity-10 mix-blend-screen pointer-events-none"></div>

        <form action="{{ route('dosen.profile.update') }}" method="POST" class="space-y-6 relative z-10">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-xs font-heading font-bold text-system-blue tracking-widest uppercase mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $dosen->name) }}" required
                           class="w-full bg-black/30 border border-white/10 rounded px-4 py-2.5 text-white focus:outline-none focus:border-system-blue transition-colors">
                    @error('name') <p class="text-system-danger text-xs mt-1 font-mono">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-heading font-bold text-system-blue tracking-widest uppercase mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $dosen->email) }}" required
                           class="w-full bg-black/30 border border-white/10 rounded px-4 py-2.5 text-white focus:outline-none focus:border-system-blue transition-colors">
                    @error('email') <p class="text-system-danger text-xs mt-1 font-mono">{{ $message }}</p> @enderror
                </div>
            </div>

            <hr class="border-white/10">

            <div>
                <h3 class="text-sm font-heading font-bold text-system-gold uppercase tracking-widest mb-4">SECURITY_PROTOCOL (Change Password)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-heading font-bold text-text-dim tracking-widest uppercase mb-2">New Password <span class="text-[10px] lowercase text-white/30">(Leave blank if unchanged)</span></label>
                        <input type="password" name="password"
                               class="w-full bg-black/30 border border-white/10 rounded px-4 py-2.5 text-white focus:outline-none focus:border-system-gold transition-colors">
                        @error('password') <p class="text-system-danger text-xs mt-1 font-mono">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-heading font-bold text-text-dim tracking-widest uppercase mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full bg-black/30 border border-white/10 rounded px-4 py-2.5 text-white focus:outline-none focus:border-system-gold transition-colors">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-system-blue/10 border border-system-blue text-system-blue hover:bg-system-blue hover:text-white rounded font-heading font-bold uppercase tracking-widest transition-all shadow-[0_0_15px_rgba(0,168,255,0.2)] hover:shadow-[0_0_20px_rgba(0,168,255,0.4)] flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    UPDATE_PROFILE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
