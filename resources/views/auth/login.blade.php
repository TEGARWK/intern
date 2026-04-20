@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden bg-bg-deep">
    <!-- Dark Aura Background -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[80vw] h-[80vw] bg-system-blue/5 blur-[120px] rounded-full mix-blend-screen opacity-20"></div>
    </div>
    
    <!-- Return to Public Server -->
    <a href="/" class="absolute top-8 left-8 flex items-center gap-2 text-text-dim hover:text-system-blue transition-colors group z-50">
        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        <span class="text-[10px] font-heading uppercase tracking-widest">Return to Server</span>
    </a>

    <!-- The System Window -->
    <div class="w-full max-w-[400px] system-window rounded-none md:rounded-lg animate-system-boot overflow-hidden relative">
        <div class="holographic-overlay absolute inset-0 z-0"></div>
        
        <!-- Window Header -->
        <div class="system-header justify-between relative z-10">
            <span class="flex items-center gap-2">
                <img src="{{ asset('images/logo.webp') }}" class="w-4 h-4 object-contain animate-spin-slow">
                <span class="tracking-widest">SYSTEM MESSAGE</span>
            </span>
            <span class="text-[10px] bg-system-blue text-bg-deep px-1.5 py-0.5 font-bold rounded-sm animate-pulse">REQ_AUTH</span>
        </div>

        <div class="p-8 relative z-10">
            <!-- Quest Title -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-heading font-bold text-white text-glow-blue mb-2 animate-glitch cursor-default">ACCESS REQUIRED</h2>
                <div class="h-px w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                <p class="text-xs text-text-dim mt-3 font-body">Identify yourself to access the <span class="text-system-blue font-bold">Player System</span>.</p>
            </div>

            <!-- Error Banner (System Alert) -->
            @if($errors->any())
                <div class="system-alert p-3 mb-6 flex gap-3 items-start">
                    <svg class="w-5 h-5 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide">Error</p>
                        <p class="text-[10px] leading-snug">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="space-y-1 group">
                    <label for="email" class="text-[10px] font-heading uppercase tracking-widest text-system-blue/80">Player ID</label>
                    <input type="email" name="email" id="email" required 
                        class="w-full bg-black/40 border border-system-blue/30 px-4 py-3 text-sm text-white focus:border-system-blue focus:bg-system-blue/10 focus:outline-none focus:shadow-[0_0_10px_rgba(0,168,255,0.3)] transition-all placeholder:text-white/10 font-body"
                        placeholder="HUNTER_EMAIL">
                </div>

                <div class="space-y-1 group">
                    <label for="password" class="text-[10px] font-heading uppercase tracking-widest text-system-blue/80">Access Key</label>
                    <input type="password" name="password" id="password" required 
                        class="w-full bg-black/40 border border-system-blue/30 px-4 py-3 text-sm text-white focus:border-system-blue focus:bg-system-blue/10 focus:outline-none focus:shadow-[0_0_10px_rgba(0,168,255,0.3)] transition-all placeholder:text-white/10 font-body"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="remember" id="remember" class="accent-system-blue bg-black/40 border-system-blue/50 w-4 h-4">
                    <label for="remember" class="text-[10px] text-text-dim uppercase tracking-wide cursor-pointer select-none">Maintain Connection</label>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-system-blue/10 border border-system-blue text-system-blue font-heading font-bold py-3 uppercase tracking-[0.2em] hover:bg-system-blue hover:text-bg-deep hover:shadow-[0_0_20px_rgba(0,168,255,0.6)] transition-all duration-300 group relative overflow-hidden">
                        <span class="relative z-10">Initialize</span>
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-200"></div>
                    </button>
                    <p class="text-[9px] text-center text-text-dim mt-4">By logging in, you accept the <span class="text-system-blue cursor-pointer hover:underline">System Guild Regulations</span>.</p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
