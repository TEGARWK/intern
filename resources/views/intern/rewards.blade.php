@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-system-boot pb-20 relative">
    <!-- Simple Animated Background Particles (Original) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute w-2 h-2 bg-system-gold rounded-full animate-float-particle opacity-60" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
        <div class="absolute w-1 h-1 bg-system-blue rounded-full animate-float-particle opacity-80" style="top: 40%; left: 80%; animation-delay: 1s;"></div>
        <div class="absolute w-2 h-2 bg-system-purple rounded-full animate-float-particle opacity-50" style="top: 60%; left: 30%; animation-delay: 2s;"></div>
        <div class="absolute w-1 h-1 bg-system-gold rounded-full animate-float-particle opacity-70" style="top: 80%; left: 70%; animation-delay: 1.5s;"></div>
        <div class="absolute w-2 h-2 bg-system-blue rounded-full animate-float-particle opacity-60" style="top: 15%; left: 60%; animation-delay: 3s;"></div>
    </div>

    <!-- Header -->
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-end gap-4 border-b border-system-gold/30 pb-4 animate-slide-in-right">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold rounded-sm"></span>
                <span data-typewriter>REWARD VAULT</span>
            </h1>
            <p class="text-sm text-text-dim mt-2 font-heading uppercase tracking-widest">
                <span data-typewriter>Hunter {{ auth()->user()->name }}'s Collection</span>
            </p>
        </div>
        
        <!-- Simple Stats -->
        <div class="flex gap-4">
            <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg">
                <span class="text-[10px] text-system-gold uppercase block font-bold tracking-wider">Total Items</span>
                <span class="text-xl font-heading font-bold text-white">{{ $claims->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Overview (Simplified) -->
    <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Rank -->
        <div class="bg-system-gold/10 border border-system-gold/30 p-4 rounded-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-system-gold block mb-1">Hunter Rank</span>
                <span class="text-xl font-heading font-bold text-white">{{ auth()->user()->internProfile->rank ?? 'E' }}-CLASS</span>
            </div>
            <div class="w-10 h-10 bg-system-gold/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
            </div>
        </div>

        <!-- Available -->
        <div class="bg-system-blue/10 border border-system-blue/30 p-4 rounded-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-system-blue block mb-1">Ready to Claim</span>
                <span class="text-xl font-heading font-bold text-white">{{ $claims->where('status', 'available')->count() }}</span>
            </div>
            <div class="w-10 h-10 bg-system-blue/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-system-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>

        <!-- Acquired -->
        <div class="bg-green-500/10 border border-green-500/30 p-4 rounded-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-green-500 block mb-1">Acquired</span>
                <span class="text-xl font-heading font-bold text-white">{{ $claims->where('status', 'approved')->count() }}</span>
            </div>
            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
        </div>
    </div>

    {{-- Inventory Grid (V4: Holographic Vault) --}}
    <div class="relative z-10 pt-4">
        <h2 class="text-2xl font-heading font-black text-white uppercase tracking-widest mb-8 flex items-center gap-3">
            <span class="w-1.5 h-8 bg-gradient-to-b from-system-gold to-transparent rounded-full"></span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-white/50">Inventory Artifacts</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($claims as $claim)
                @php
                    // V4 RANKING COLORS
                    $rankStyle = match($claim->rank_name) {
                        'S' => [
                            'border' => 'border-system-gold',
                            'bg_gradient' => 'from-system-gold/10 to-transparent',
                            'text' => 'text-system-gold',
                            'glow' => 'shadow-[0_0_30px_rgba(255,215,0,0.3)]',
                            'icon_bg' => 'bg-system-gold/20',
                            'particles' => true
                        ],
                        'A' => [
                            'border' => 'border-red-600',
                            'bg_gradient' => 'from-red-600/10 to-transparent',
                            'text' => 'text-red-500',
                            'glow' => 'shadow-[0_0_20px_rgba(220,38,38,0.3)]',
                            'icon_bg' => 'bg-red-600/20',
                            'particles' => false
                        ],
                        'B' => [
                            'border' => 'border-purple-600',
                            'bg_gradient' => 'from-purple-600/10 to-transparent',
                            'text' => 'text-purple-500',
                            'glow' => 'shadow-[0_0_15px_rgba(147,51,234,0.2)]',
                            'icon_bg' => 'bg-purple-600/20',
                            'particles' => false
                        ],
                        'C' => [
                            'border' => 'border-system-blue',
                            'bg_gradient' => 'from-system-blue/10 to-transparent',
                            'text' => 'text-system-blue',
                            'glow' => 'shadow-[0_0_15px_rgba(0,168,255,0.2)]',
                            'icon_bg' => 'bg-system-blue/20',
                            'particles' => false
                        ],
                        default => [
                            'border' => 'border-zinc-600',
                            'bg_gradient' => 'from-zinc-600/10 to-transparent',
                            'text' => 'text-zinc-400',
                            'glow' => 'shadow-none',
                            'icon_bg' => 'bg-zinc-600/20',
                            'particles' => false
                        ]
                    };
                    
                    $statusLabel = match($claim->status) {
                        'available' => ['label' => 'READY', 'class' => 'text-system-gold border-system-gold/50 bg-system-gold/10 animate-pulse'],
                        'pending'   => ['label' => 'PROCESSING', 'class' => 'text-yellow-500 border-yellow-500/50 bg-yellow-500/10'],
                        'approved'  => ['label' => 'ACQUIRED', 'class' => 'text-green-500 border-green-500/50 bg-green-500/10'],
                        'rejected'  => ['label' => 'REJECTED', 'class' => 'text-red-500 border-red-500/50 bg-red-500/10'],
                        default     => ['label' => 'LOCKED', 'class' => 'text-zinc-500 border-zinc-500/50 bg-zinc-500/10'],
                    };
                @endphp

                <!-- 3D ARTIFACT CARD -->
                <div class="relative group scroll-reveal" data-tilt data-tilt-max="5" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                    
                    {{-- S-Rank Particles --}}
                    @if($rankStyle['particles'])
                        <div class="absolute inset-0 overflow-hidden rounded-xl pointer-events-none">
                             <div class="absolute w-1 h-1 bg-yellow-300 rounded-full animate-float-particle opacity-0 group-hover:opacity-100" style="top: 20%; left: 30%;"></div>
                             <div class="absolute w-1 h-1 bg-yellow-100 rounded-full animate-float-particle opacity-0 group-hover:opacity-100" style="top: 60%; left: 70%; animation-delay: 1s;"></div>
                        </div>
                    @endif

                    <div class="relative h-full bg-[#0a0f1e]/90 backdrop-blur-xl border-l-2 {{ $rankStyle['border'] }} border-y border-r border-white/5 rounded-xl p-6 transition-all duration-300 group-hover:translate-y-[-5px] {{ $rankStyle['glow'] }} overflow-hidden">
                        
                        {{-- Background Gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-br {{ $rankStyle['bg_gradient'] }} opacity-20 group-hover:opacity-30 transition-opacity"></div>
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5"></div>

                        {{-- Header: Rank & Status --}}
                        <div class="relative flex justify-between items-start mb-6 z-10">
                            {{-- Rank Badge --}}
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase tracking-widest text-white/40 font-mono mb-1">Rank Class</span>
                                <div class="flex items-center gap-2">
                                     <span class="text-4xl font-heading font-black {{ $rankStyle['text'] }} leading-none">{{ $claim->rank_name }}</span>
                                     <div class="h-px w-8 {{ $rankStyle['text'] }} bg-current opacity-30"></div>
                                </div>
                            </div>

                            {{-- Status Badge --}}
                            <span class="px-2 py-1 rounded text-[9px] font-black uppercase tracking-widest border {{ $statusLabel['class'] }}">
                                {{ $statusLabel['label'] }}
                            </span>
                        </div>

                        {{-- Main Content: Icon & Value --}}
                        <div class="relative z-10 flex items-center gap-5 mb-8">
                            <div class="w-16 h-16 rounded-lg {{ $rankStyle['icon_bg'] }} border {{ $rankStyle['border'] }} border-opacity-30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-[inset_0_0_10px_rgba(0,0,0,0.5)]">
                                @if($claim->reward->reward_type === 'money')
                                    <svg class="w-8 h-8 {{ $rankStyle['text'] }} drop-shadow-[0_0_5px_rgba(255,255,255,0.5)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                @else
                                    <svg class="w-8 h-8 {{ $rankStyle['text'] }} drop-shadow-[0_0_5px_rgba(255,255,255,0.5)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                @endif
                            </div>
                            
                            <div>
                                <h3 class="text-2xl font-heading font-black text-white group-hover:text-primary transition-colors tracking-tight">{{ $claim->reward->reward_value }}</h3>
                                <p class="text-[10px] text-white/40 uppercase tracking-widest font-bold">
                                    {{ $claim->reward->reward_type === 'money' ? 'Credits Amount' : 'Item Object' }}
                                </p>
                            </div>
                        </div>

                        {{-- Footer: Action --}}
                        <div class="relative z-10 pt-4 border-t border-white/5">
                            @if($claim->status === 'available')
                                <form action="{{ route('intern.rewards.claim', $claim->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-3 bg-system-gold hover:bg-white text-black font-heading font-black text-xs uppercase tracking-[0.2em] rounded transition-all duration-300 flex items-center justify-center gap-2 group-hover:shadow-[0_0_20px_rgba(255,215,0,0.6)] animate-pulse hover:animate-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        Claim Artifact
                                    </button>
                                </form>
                            @elseif($claim->status === 'approved')
                                <div class="w-full py-3 bg-white/5 border border-white/10 text-white/30 rounded text-xs font-bold uppercase tracking-widest text-center flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Obtained
                                </div>
                            @elseif($claim->status === 'pending')
                                <div class="w-full py-3 bg-white/5 border border-white/10 text-yellow-500/50 rounded text-xs font-bold uppercase tracking-widest text-center">
                                    Processing Request...
                                </div>
                            @else
                                <div class="w-full py-3 bg-white/5 border border-white/10 text-white/20 rounded text-xs font-bold uppercase tracking-widest text-center flex items-center justify-center gap-2">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Level Locked
                                </div>
                            @endif

                             @if($claim->admin_note)
                                <div class="mt-3 p-2 bg-red-500/10 border border-red-500/20 rounded text-[10px] text-red-400 text-center italic">
                                    "{{ Str::limit($claim->admin_note, 40) }}"
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-white/10 rounded-2xl bg-white/5">
                    <div class="w-20 h-20 mx-auto rounded-full bg-white/5 flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 12H4"></path></svg>
                    </div>
                    <h3 class="text-xl font-heading font-black text-white/50 uppercase tracking-widest">Vault Empty</h3>
                    <p class="text-sm text-white/20 mt-2 font-mono">No artifacts detected in system.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 50);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
    });
</script>
<style>
    .scroll-reveal { opacity: 0; transform: translateY(20px); transition: all 0.5s ease-out; }
    .scroll-reveal.visible { opacity: 1; transform: translateY(0); }
</style>
@endpush
@endsection
